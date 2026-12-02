<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Traduce español -> inglés el contenido de la tienda (productos, reseñas, artículos) con MiniMax
 * (API compatible con OpenAI, config/services.php -> minimax).
 *
 * Se usa solo desde `php artisan content:translate`; el sitio público nunca llama a la API:
 * lee las columnas "*_en" ya guardadas.
 */
class ContentTranslator
{
	private const SYSTEM = <<<'TXT'
You translate content for "Tendejón Azael", a family grocery store in Chabihau, a small fishing port on the north coast of Yucatán, Mexico. Translate from Spanish to natural, friendly American English for tourists and locals.

Rules:
- Keep brand names, product line names, people's names, place names, sizes, quantities and units exactly as written (e.g. "Aceite Nutrioli 500ml" -> "Nutrioli Oil 500ml"; "Coca Cola 600ml" stays "Coca Cola 600ml").
- Translate only the generic words (product type, flavor, description). Do not invent details, do not add or remove information.
- If the text contains HTML tags, keep every tag and attribute exactly and translate only the text between them.
- If a text is already in English or has nothing to translate, return it unchanged.
- Return every item with the same id it came with.

Input is a JSON object {"items":[{"id":"...","text":"..."}]}.
Output ONLY a JSON object of the same shape, {"items":[{"id":"...","text":"<English>"}]}, with no explanations, no markdown and no code fences.
TXT;

	public static function fromConfig(): self
	{
		return new self(config('services.minimax.model'));
	}

	public function __construct(private readonly string $model)
	{
	}

	public function label(): string
	{
		return 'MiniMax / ' . $this->model;
	}

	/**
	 * @param  array<string,string>  $items  id => texto en español
	 * @return array<string,string>          id => texto en inglés (solo los que la API devolvió bien)
	 */
	public function translate(array $items): array
	{
		if ($items === []) {
			return [];
		}

		$key = config('services.minimax.key');
		if (! $key) {
			throw new RuntimeException('Falta MINIMAX_API_KEY en el .env');
		}

		$payload = [];
		foreach ($items as $id => $text) {
			$payload[] = ['id' => (string) $id, 'text' => $text];
		}

		$response = Http::withToken($key)
			->timeout(180)
			->retry(2, 1500, throw: false)
			->acceptJson()
			->post(rtrim(config('services.minimax.base_url'), '/') . '/chat/completions', [
				'model' => $this->model,
				'temperature' => 0.2,
				'max_tokens' => 16000,
				'messages' => [
					['role' => 'system', 'content' => self::SYSTEM],
					['role' => 'user', 'content' => json_encode(['items' => $payload], JSON_UNESCAPED_UNICODE)],
				],
			]);

		$body = $response->json();

		// MiniMax a veces responde 200 con el error dentro de base_resp.
		$code = $body['base_resp']['status_code'] ?? 0;
		if ($response->failed() || $code !== 0) {
			$detail = $body['base_resp']['status_msg'] ?? $body['error']['message'] ?? $response->body();
			throw new RuntimeException('MiniMax respondió ' . $response->status() . ($code ? " (código $code)" : '') . ': ' . mb_substr((string) $detail, 0, 300));
		}

		$content = $body['choices'][0]['message']['content'] ?? null;
		if (! is_string($content) || $content === '') {
			throw new RuntimeException('MiniMax no devolvió texto (finish_reason: ' . ($body['choices'][0]['finish_reason'] ?? '?') . ')');
		}

		$json = $this->parseJson($content);

		$result = [];
		foreach (($json['items'] ?? []) as $row) {
			if (isset($row['id'], $row['text']) && array_key_exists((string) $row['id'], $items) && trim((string) $row['text']) !== '') {
				$result[(string) $row['id']] = (string) $row['text'];
			}
		}

		return $result;
	}

	/**
	 * Extrae el JSON de la respuesta aunque venga con <think>, cercas de código o texto extra.
	 */
	private function parseJson(string $text): array
	{
		$text = preg_replace('/<think>.*?<\/think>/s', '', $text);
		$text = trim(preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $text));

		$start = strpos($text, '{');
		$end = strrpos($text, '}');
		if ($start === false || $end === false || $end < $start) {
			throw new RuntimeException('La respuesta no contiene JSON');
		}

		$json = json_decode(substr($text, $start, $end - $start + 1), true);
		if (! is_array($json)) {
			throw new RuntimeException('JSON inválido en la respuesta: ' . json_last_error_msg());
		}

		return $json;
	}
}
