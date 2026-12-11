<?php
/**
 * Agente del punto de venta -> sitio web.
 *
 * Corre en la PC del punto de venta (tarea programada cada pocos minutos). Copia la base de Eleventa
 * SOLO cuando cambió, la lee con un motor Firebird propio (nunca abre la base real), compara con lo
 * último que mandó y envía únicamente los cambios (altas, bajas, precios, existencias) por HTTPS.
 *
 * Uso:  php.exe agente.php [ruta\config.json]
 */

const AGENT_VERSION = '1.0';
date_default_timezone_set('America/Mexico_City');

$base = __DIR__;
$cfgFile = $argv[1] ?? $base . DIRECTORY_SEPARATOR . 'config.json';
$cfg = json_decode((string) @file_get_contents($cfgFile), true);
if (! is_array($cfg) || empty($cfg['url']) || empty($cfg['token'])) {
	fwrite(STDERR, "config.json no encontrado o incompleto: {$cfgFile}\n");
	exit(2);
}

$cfg += [
	'source_db' => 'C:\\Program Files (x86)\\AbarrotesPDV\\db\\PDVDATA.FDB',
	'work_dir' => $base . '\\work',
	'state_file' => $base . '\\state.json',
	'log_dir' => $base . '\\logs',
	'db_user' => 'SYSDBA',
	'db_password' => 'masterkey',
	'db_dsn' => null,          // por defecto motor embebido sobre la copia
	'cacert' => null,
	'recheck_minutes' => 60,   // copia y compara aunque el archivo no parezca haber cambiado
	'full_resync_hours' => 24, // reenvía todo una vez al día para autocorregirse
	'batch_size' => 400,
];

@mkdir($cfg['work_dir'], 0777, true);
@mkdir($cfg['log_dir'], 0777, true);
@mkdir($base . '\\lock', 0777, true);
putenv('FIREBIRD=' . $base . '\\php');
putenv('FIREBIRD_LOCK=' . $base . '\\lock');

function logLine(string $msg): void
{
	global $cfg;
	$file = $cfg['log_dir'] . '\\agente-' . date('Y-m') . '.log';
	@file_put_contents($file, '[' . date('Y-m-d H:i:s') . '] ' . $msg . PHP_EOL, FILE_APPEND);
	echo $msg . PHP_EOL;
}

function fail(string $msg, int $code = 1): never
{
	logLine('ERROR: ' . $msg);
	exit($code);
}

// Una sola instancia a la vez.
$lock = fopen($base . '\\agente.lock', 'c');
if (! $lock || ! flock($lock, LOCK_EX | LOCK_NB)) {
	echo "Ya hay otra ejecución en curso.\n";
	exit(0);
}

/** POST JSON con token. Devuelve [httpCode, respuestaDecodificada, errorDeRed]. */
function post(array $body): array
{
	global $cfg;
	$ch = curl_init($cfg['url']);
	$opts = [
		CURLOPT_POST => true,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_CONNECTTIMEOUT => 20,
		CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $cfg['token'], 'Content-Type: application/json', 'Accept: application/json'],
		CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PRESERVE_ZERO_FRACTION),
	];
	if ($cfg['cacert']) {
		$opts[CURLOPT_CAINFO] = $cfg['cacert'];
	}
	curl_setopt_array($ch, $opts);
	$raw = curl_exec($ch);
	$code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
	$err = $raw === false ? curl_error($ch) : null;
	curl_close($ch);

	return [$code, is_string($raw) ? json_decode($raw, true) : null, $err];
}

/** Envía y exige respuesta ok; si no, aborta sin guardar estado (el siguiente intento reenvía). */
function send(array $body): array
{
	[$code, $json, $err] = post($body + ['agent' => gethostname() . ' v' . AGENT_VERSION]);
	if ($err !== null) {
		fail("sin conexión con el sitio: {$err}");
	}
	if ($code !== 200 || empty($json['ok'])) {
		fail("el sitio respondió {$code}: " . substr(json_encode($json, JSON_UNESCAPED_UNICODE), 0, 300));
	}

	return $json;
}

$state = json_decode((string) @file_get_contents($cfg['state_file']), true) ?: [];
$now = time();
clearstatcache();
$src = $cfg['source_db'];
if (! is_file($src)) {
	fail("no existe la base de Eleventa: {$src}");
}
$mtime = filemtime($src);
$size = filesize($src);

$needFull = empty($state['hashes']) || ($now - ($state['last_full'] ?? 0)) > $cfg['full_resync_hours'] * 3600;
$changed = ($state['mtime'] ?? null) !== $mtime || ($state['size'] ?? null) !== $size;
$stale = ($now - ($state['last_check'] ?? 0)) > $cfg['recheck_minutes'] * 60;

// Sin cambios en el archivo: solo avisa que el agente está vivo.
if (! $needFull && ! $changed && ! $stale) {
	send(['mode' => 'heartbeat']);
	logLine('sin cambios (latido enviado)');
	exit(0);
}

// ── 1. Copia y lectura ────────────────────────────────────────────────────
$copy = $cfg['work_dir'] . '\\copia.fdb';
$rows = null;
for ($try = 1; $try <= 3 && $rows === null; $try++) {
	if (! @copy($src, $copy) || filesize($copy) < 1024) {
		sleep(2);
		continue;
	}
	try {
		$dsn = $cfg['db_dsn'] ? str_replace('{db}', $copy, $cfg['db_dsn']) : "firebird:dbname={$copy};charset=WIN1252";
		$pdo = new PDO($dsn, $cfg['db_user'], $cfg['db_password']);
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$rows = readEleventa($pdo);
		$pdo = null;
	} catch (Throwable $e) {
		logLine("intento {$try}: lectura fallida ({$e->getMessage()})");
		$pdo = null;
		sleep(3);
	}
}
if ($rows === null) {
	fail('no se pudo copiar/leer la base de Eleventa tras 3 intentos');
}

function utf8(?string $s): string
{
	return $s === null ? '' : mb_convert_encoding(trim($s), 'UTF-8', 'Windows-1252');
}

/** Misma normalización que el comando eleventa:sync del sitio. */
function readEleventa(PDO $pdo): array
{
	$q = fn (string $sql) => $pdo->query($sql)->fetchAll(PDO::FETCH_OBJ);

	$departments = array_map(fn ($d) => [
		'id' => (int) $d->ID, 'nombre' => utf8($d->NOMBRE), 'activo' => trim($d->ACTIVO ?? '') === '1',
	], $q('SELECT ID, TRIM(NOMBRE) AS NOMBRE, ACTIVO FROM DEPARTAMENTOS ORDER BY ID'));

	$providers = array_map(fn ($p) => [
		'id' => (int) $p->ID, 'nombre' => utf8($p->NOMBRE),
	], $q('SELECT ID, TRIM(NOMBRE) AS NOMBRE FROM PROVEEDORES WHERE BORRADO_EN IS NULL ORDER BY ID'));

	$stock = [];
	foreach ($q('SELECT PRODUCTO_ID, SUM(CANTIDAD_ACTUAL) AS CANT FROM INVENTARIO_BALANCES GROUP BY PRODUCTO_ID') as $b) {
		$stock[(int) $b->PRODUCTO_ID] = (float) $b->CANT;
	}

	$products = array_map(fn ($p) => [
		'id' => (int) $p->ID,
		'codigo' => utf8($p->CODIGO),
		'descripcion' => utf8($p->DESCRIPCION),
		'pventa' => (float) ($p->PVENTA ?? 0),
		'pcosto' => (float) ($p->PCOSTO ?? 0),
		'dept' => (int) ($p->DEPT ?? 0),
		'provid' => (int) ($p->PROVID ?? 0),
		'eliminado' => ! empty(trim($p->ELIMINADO_EN ?? '')),
		'usa_inventario' => in_array(strtolower(trim((string) ($p->USA_INVENTARIO ?? ''))), ['t', '1', 'true'], true),
		'existencia' => $stock[(int) $p->ID] ?? null,
		'minimo' => $p->DINVMINIMO !== null ? (float) $p->DINVMINIMO : null,
	], $q('SELECT ID, TRIM(CODIGO) AS CODIGO, TRIM(DESCRIPCION) AS DESCRIPCION, PVENTA, PCOSTO,
	              DEPT, PROVID, ELIMINADO_EN, USA_INVENTARIO, DINVMINIMO FROM PRODUCTOS ORDER BY ID'));

	return compact('departments', 'providers', 'products');
}

function h($v): string
{
	return md5(json_encode($v, JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION));
}

// ── 2. Comparación con lo último enviado ─────────────────────────────────
['departments' => $departments, 'providers' => $providers, 'products' => $products] = $rows;

if (! $departments || ! $products) {
	fail('lectura vacía (sin departamentos o sin productos); no se envía nada');
}
$prev = $state['hashes'] ?? [];
if (count($prev) > 100 && count($products) < count($prev) * 0.5) {
	fail('lectura sospechosa: ' . count($products) . ' productos contra ' . count($prev) . ' enviados antes; no se envía nada');
}

$hashes = [];
$changedProducts = [];
foreach ($products as $p) {
	$hash = h($p);
	$hashes[$p['id']] = [$hash, $p['codigo']];
	if ($needFull || ! isset($prev[$p['id']]) || $prev[$p['id']][0] !== $hash) {
		$changedProducts[] = $p;
	}
}

// Códigos que ya no existen en Eleventa (borrados o cuyo código cambió).
$removed = [];
foreach ($prev as $id => [$hash, $code]) {
	if (! isset($hashes[$id]) || $hashes[$id][1] !== $code) {
		$removed[] = $code;
	}
}
$removed = array_values(array_unique(array_filter($removed)));

$deptHash = h($departments);
$provHash = h($providers);
$sendLists = $needFull || ($state['dept_hash'] ?? '') !== $deptHash || ($state['prov_hash'] ?? '') !== $provHash;

// ── 3. Envío por lotes ────────────────────────────────────────────────────
$batches = array_chunk($changedProducts, (int) $cfg['batch_size']) ?: [[]];
$sentProducts = 0;
foreach ($batches as $i => $batch) {
	$body = ['mode' => 'delta', 'products' => $batch];
	if ($i === 0) {
		if ($sendLists) {
			$body += ['departments' => $departments, 'providers' => $providers];
		}
		if ($removed) {
			$body['removed'] = $removed;
		}
	}
	if (! $batch && ! $sendLists && ! $removed) {
		send(['mode' => 'heartbeat']);
		continue;
	}
	send($body);
	$sentProducts += count($batch);
}

// Reenvío completo: limpia del sitio lo que ya no existe en Eleventa.
if ($needFull) {
	$sweep = send(['mode' => 'sweep', 'codes' => array_column($products, 'codigo')]);
	logLine('barrido: ' . ($sweep['stats']['removed'] ?? 0) . ' dados de baja');
}

// ── 4. Todo salió bien: se guarda el estado ───────────────────────────────
$new = [
	'mtime' => $mtime, 'size' => $size, 'last_check' => $now,
	'last_full' => $needFull ? $now : ($state['last_full'] ?? $now),
	'dept_hash' => $deptHash, 'prov_hash' => $provHash, 'hashes' => $hashes,
];
$tmp = $cfg['state_file'] . '.tmp';
file_put_contents($tmp, json_encode($new));
rename($tmp, $cfg['state_file']);

logLine(sprintf('%s: %d filas leídas, %d productos enviados, %d bajas%s', $needFull ? 'RESINCRONIZACIÓN COMPLETA' : 'cambios', count($products), $sentProducts, count($removed), $sendLists ? ', listas de categorías/marcas' : ''));
