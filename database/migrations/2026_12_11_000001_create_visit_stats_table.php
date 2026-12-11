<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/**
	 * Contadores diarios por dimensión (origen, dispositivo, hora, país, búsquedas, eventos...).
	 * Una fila por día + dimensión + valor, igual que page_views: no guarda datos personales.
	 */
	public function up(): void
	{
		Schema::create('visit_stats', function (Blueprint $table) {
			$table->id();
			$table->date('visited_on');
			$table->string('dimension', 30);   // source, device, hour, country, visitors, search, event, product
			$table->string('value', 120);
			$table->unsignedBigInteger('total')->default(0);

			$table->unique(['visited_on', 'dimension', 'value']);
			$table->index(['dimension', 'visited_on']);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('visit_stats');
	}
};
