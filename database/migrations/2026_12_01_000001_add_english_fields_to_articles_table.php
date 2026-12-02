<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/**
	 * Versión en inglés opcional de cada artículo. Si un campo está vacío, el sitio muestra el español.
	 */
	public function up(): void
	{
		Schema::table('articles', function (Blueprint $table) {
			$table->string('title_en')->nullable()->after('title');
			$table->string('excerpt_en', 300)->nullable()->after('excerpt');
			$table->longText('content_en')->nullable()->after('content');
		});
	}

	public function down(): void
	{
		Schema::table('articles', function (Blueprint $table) {
			$table->dropColumn(['title_en', 'excerpt_en', 'content_en']);
		});
	}
};
