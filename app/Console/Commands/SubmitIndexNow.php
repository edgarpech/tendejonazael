<?php

namespace App\Console\Commands;

use App\Models\Article;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Avisa a los buscadores compatibles con IndexNow (Bing, Yandex, entre otros)
 * que las páginas públicas cambiaron. Google no usa este protocolo.
 */
class SubmitIndexNow extends Command
{
    /**
     * La clave es pública: debe coincidir con el archivo public/{clave}.txt.
     */
    private const KEY = '2dfd40728b81dc83191a0ea897c61247';

    protected $signature = 'seo:indexnow {--dry-run : Muestra las direcciones sin enviarlas}';

    protected $description = 'Envía las páginas públicas del sitio a IndexNow';

    public function handle(): int
    {
        $base = rtrim(config('app.url'), '/');
        $host = parse_url($base, PHP_URL_HOST);

        $paths = ['/', '/productos', '/blog', '/sobre-nosotros', '/preguntas-frecuentes', '/aviso-de-privacidad'];
        foreach (Article::published()->pluck('slug') as $slug) {
            $paths[] = '/blog/' . $slug;
        }
        $urls = array_map(fn (string $path) => $base . $path, $paths);

        if ($this->option('dry-run')) {
            foreach ($urls as $url) {
                $this->line($url);
            }

            return self::SUCCESS;
        }

        if (! str_starts_with($base, 'https://') || $host === 'localhost') {
            $this->error("APP_URL debe ser la dirección pública con https (valor actual: {$base}).");

            return self::FAILURE;
        }

        $response = Http::timeout(30)->asJson()->post('https://api.indexnow.org/indexnow', [
            'host' => $host,
            'key' => self::KEY,
            'keyLocation' => $base . '/' . self::KEY . '.txt',
            'urlList' => $urls,
        ]);

        if (! $response->successful()) {
            $this->error('IndexNow respondió con el código ' . $response->status() . '.');

            return self::FAILURE;
        }

        $this->info(count($urls) . ' direcciones enviadas a IndexNow.');

        return self::SUCCESS;
    }
}
