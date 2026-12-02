<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up(): void
	{
		Schema::create('articles', function (Blueprint $table) {
			$table->id('id_article');
			$table->string('title');
			$table->string('title_en')->nullable();
			$table->string('slug')->unique();
			$table->string('excerpt', 300);
			$table->string('excerpt_en', 300)->nullable();
			$table->longText('content');
			$table->longText('content_en')->nullable();
			$table->string('image')->nullable();
			$table->string('category', 50)->default('general');
			$table->boolean('is_published')->default(true);
			$table->timestamp('published_at')->nullable();
			$table->timestamps();

			$table->index(['is_published', 'published_at']);
			$table->index('category');
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('articles');
	}
};
