<?php

use App\Models\Article;
use App\Models\ArticleRedirect;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Dirección antigua que Search Console reporta como 404.
     */
    private const OLD_SLUG = 'por-que-elegir-tienda-local-chabihau';

    private const CURRENT_SLUG = 'por-que-elegir-una-tienda-local-en-chabihau';

    public function up(): void
    {
        $article = Article::where('slug', self::CURRENT_SLUG)->first();

        if ($article) {
            ArticleRedirect::updateOrCreate(['old_slug' => self::OLD_SLUG], ['article_id' => $article->id_article]);
        }
    }

    public function down(): void
    {
        ArticleRedirect::where('old_slug', self::OLD_SLUG)->delete();
    }
};
