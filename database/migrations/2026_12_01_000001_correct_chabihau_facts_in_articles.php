<?php

use App\Models\Article;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Correcciones de datos en artículos ya publicados.
     * Solo cambia el fragmento exacto; si el texto se editó desde el panel, no lo toca.
     *
     * Formato: [slug, texto anterior, texto corregido].
     */
    private const FIXES = [
        [
            'guia-semana-santa-chabihau',
            '<strong>Motul</strong>, <strong>Telchac Puerto</strong>, <strong>Dzilam de Bravo</strong> y <strong>Dzidzantún</strong>',
            '<strong>Telchac Puerto</strong>, <strong>Telchac Pueblo</strong>, <strong>Dzidzantún</strong> y a las afueras de <strong>Cansahcab</strong>, sobre el periférico',
        ],
        [
            'costa-norte-yucatan-pueblos-cercanos-chabihau',
            '<strong>Motul, Telchac Puerto, Dzilam de Bravo y Dzidzantún</strong>',
            '<strong>Telchac Puerto, Telchac Pueblo, Dzidzantún y las afueras de Cansahcab</strong>',
        ],
        [
            'chabihau-historia-y-encanto-de-un-puerto-yucateco',
            'Con su playa de aguas tranquilas, su cercanía con manglares',
            'Con su playa, su cercanía con manglares',
        ],
        [
            'que-llevar-vacaciones-chabihau',
            'en el centro de Chabihau, abiertos',
            'a dos calles del centro rumbo a Santa Clara, abiertos',
        ],
        [
            'playa-y-puerto-de-chabihau-guia',
            '<strong>Calle 21 #88E entre 14 y 16</strong>, abiertos',
            '<strong>Calle 21 #88E entre 14 y 16</strong>, a dos calles del centro rumbo a Santa Clara, abiertos',
        ],
    ];

    public function up(): void
    {
        $this->apply(1, 2);
    }

    public function down(): void
    {
        $this->apply(2, 1);
    }

    private function apply(int $from, int $to): void
    {
        foreach (self::FIXES as $fix) {
            $article = Article::where('slug', $fix[0])->first();

            if ($article && str_contains($article->content, $fix[$from])) {
                $article->update(['content' => str_replace($fix[$from], $fix[$to], $article->content)]);
            }
        }
    }
};
