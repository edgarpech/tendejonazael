<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/**
	 * Contador diario de visitas: una fila por día y página (no una por visita),
	 * así la tabla crece muy poco aunque el sitio tenga mucho tráfico.
	 */
	public function up(): void
	{
		Schema::create('page_views', function (Blueprint $table) {
			$table->id();
			$table->date('visited_on');
			$table->string('page', 120);              // 'home', 'products', 'blog', 'article:12'...
			$table->unsignedBigInteger('article_id')->nullable();
			$table->unsignedBigInteger('views')->default(0);

			$table->unique(['visited_on', 'page']);
			$table->index('article_id');
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('page_views');
	}
};
