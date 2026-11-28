<?php

use App\Models\Article;
use App\Models\ArticleRedirect;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Direcciones antiguas de artículos que Google todavía visita y respondían 404.
     * Clave: dirección antigua. Valor: dirección actual.
     */
    private const SLUGS = [
        'chabihau-historia-encanto-puerto-yucateco' => 'chabihau-historia-y-encanto-de-un-puerto-yucateco',
        'historia-tendejon-azael' => 'la-historia-de-tendejon-azael-dos-decadas-sirviendo-a-chabihau',
    ];

    public function up(): void
    {
        foreach (self::SLUGS as $old => $current) {
            $article = Article::where('slug', $current)->first();

            if ($article) {
                ArticleRedirect::updateOrCreate(['old_slug' => $old], ['article_id' => $article->id_article]);
            }
        }
    }

    public function down(): void
    {
        ArticleRedirect::whereIn('old_slug', array_keys(self::SLUGS))->delete();
    }
};
