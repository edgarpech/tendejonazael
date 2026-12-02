<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/**
	 * Versión en inglés de productos, categorías y reseñas. La llena `php artisan content:translate`.
	 */
	public function up(): void
	{
		Schema::table('products', function (Blueprint $table) {
			$table->string('name_en')->nullable()->after('name');
			$table->text('description_en')->nullable()->after('description');
		});
		Schema::table('categories', function (Blueprint $table) {
			$table->string('name_en')->nullable()->after('name');
		});
		Schema::table('reviews', function (Blueprint $table) {
			$table->text('comment_en')->nullable()->after('comment');
		});
	}

	public function down(): void
	{
		Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['name_en', 'description_en']));
		Schema::table('categories', fn (Blueprint $t) => $t->dropColumn('name_en'));
		Schema::table('reviews', fn (Blueprint $t) => $t->dropColumn('comment_en'));
	}
};
