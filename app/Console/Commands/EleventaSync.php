<?php

namespace App\Console\Commands;

use App\Services\EleventaImporter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;
use Throwable;

/**
 * Comando de sincronización con Eleventa POS.
 *
 * Lee la base Firebird del punto de venta (una copia de pdvdata.fdb) y aplica categorías, marcas,
 * productos y existencias con EleventaImporter, la misma lógica que usa la API que recibe los
 * cambios desde la PC del punto de venta. Soporta modo dry-run para previsualizar cambios.
 */
class EleventaSync extends Command
{
    protected $signature = 'eleventa:sync
                            {--dry-run : Show what would be synced without making changes}';

    protected $description = 'Sync products, stock, categories and brands from Eleventa POS (Firebird DB)';

    private PDO $firebird;

    /**
     * Ejecuta la sincronización completa: conecta a Firebird, importa y limpia lo que ya no existe.
     *
     * @return int Código de salida (SUCCESS o FAILURE).
     */
    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $path = env('ELEVENTA_DB_PATH', base_path('eleventa/pdvdata.fdb'));
        $user = env('ELEVENTA_DB_USER', 'SYSDBA');
        $password = env('ELEVENTA_DB_PASSWORD', '');

        if ($dryRun) {
            $this->warn('--- DRY RUN: no changes will be saved ---');
        }

        if (! file_exists($path)) {
            $this->error("Firebird DB not found: {$path}");
            $this->error('Place the pdvdata.fdb file there and try again.');
            return self::FAILURE;
        }

        $this->info('Connecting to Eleventa Firebird DB...');

        try {
            $this->firebird = new PDO("firebird:dbname=localhost/3050:{$path};charset=WIN1252", $user, $password);
            $this->firebird->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->info('Connected.');
        } catch (Throwable $e) {
            $this->error('Connection failed: ' . $e->getMessage());
            return self::FAILURE;
        }

        DB::beginTransaction();
        try {
            $payload = $this->readEleventa();
            $importer = new EleventaImporter($dryRun, fn (string $line) => $this->line($line));

            $this->info('Syncing categories, brands and products...');
            $stats = $importer->apply($payload);

            $this->info('Cleaning up orphaned records...');
            $removed = $importer->sweep(array_column($payload['products'], 'codigo'));

            $this->info("  {$stats['categories']} categories, {$stats['brands']} brands, "
                . $stats['synced'] . " products synced ({$stats['created']} new), "
                . "{$stats['skipped']} skipped, {$removed} orphans removed.");

            $dryRun ? DB::rollBack() : DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();
            $this->error('Sync failed: ' . $e->getMessage());
            return self::FAILURE;
        }

        $this->newLine();
        $this->info('Sync completed.');
        return self::SUCCESS;
    }

    /**
     * Lee departamentos, proveedores, productos y existencias de Firebird en el formato del importador.
     */
    private function readEleventa(): array
    {
        $q = fn (string $sql) => $this->firebird->query($sql)->fetchAll(PDO::FETCH_OBJ);

        $departments = array_map(fn ($d) => [
            'id' => (int) $d->ID,
            'nombre' => $this->utf8($d->NOMBRE),
            'activo' => trim($d->ACTIVO ?? '') === '1',
        ], $q('SELECT ID, TRIM(NOMBRE) AS NOMBRE, ACTIVO FROM DEPARTAMENTOS ORDER BY ID'));

        $providers = array_map(fn ($p) => [
            'id' => (int) $p->ID,
            'nombre' => $this->utf8($p->NOMBRE),
        ], $q('SELECT ID, TRIM(NOMBRE) AS NOMBRE FROM PROVEEDORES WHERE BORRADO_EN IS NULL ORDER BY ID'));

        // Existencia real: INVENTARIO_BALANCES (PRODUCTOS.DINVENTARIO es una columna vieja y viene vacía).
        $stock = [];
        foreach ($q('SELECT PRODUCTO_ID, SUM(CANTIDAD_ACTUAL) AS CANT FROM INVENTARIO_BALANCES GROUP BY PRODUCTO_ID') as $b) {
            $stock[(int) $b->PRODUCTO_ID] = (float) $b->CANT;
        }

        $products = array_map(fn ($p) => [
            'id' => (int) $p->ID,
            'codigo' => $this->utf8($p->CODIGO),
            'descripcion' => $this->utf8($p->DESCRIPCION),
            'pventa' => (float) ($p->PVENTA ?? 0),
            'pcosto' => (float) ($p->PCOSTO ?? 0),
            'dept' => (int) ($p->DEPT ?? 0),
            'provid' => (int) ($p->PROVID ?? 0),
            'eliminado' => ! empty(trim($p->ELIMINADO_EN ?? '')),
            'usa_inventario' => in_array(strtolower(trim((string) ($p->USA_INVENTARIO ?? ''))), ['t', '1', 'true'], true),
            'existencia' => $stock[(int) $p->ID] ?? null,
            'minimo' => $p->DINVMINIMO !== null ? (float) $p->DINVMINIMO : null,
        ], $q('SELECT ID, TRIM(CODIGO) AS CODIGO, TRIM(DESCRIPCION) AS DESCRIPCION, PVENTA, PCOSTO,
                      DEPT, PROVID, ELIMINADO_EN, USA_INVENTARIO, DINVMINIMO
               FROM PRODUCTOS ORDER BY ID'));

        return compact('departments', 'providers', 'products');
    }

    /**
     * Convierte una cadena de Windows-1252 a UTF-8.
     */
    private function utf8(?string $str): string
    {
        return $str === null ? '' : mb_convert_encoding(trim($str), 'UTF-8', 'Windows-1252');
    }
}
