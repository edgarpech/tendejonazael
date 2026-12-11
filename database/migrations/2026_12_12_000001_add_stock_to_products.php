<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/**
	 * Existencias que manda el punto de venta (Eleventa) y bitácora de sincronizaciones.
	 * Columnas nuevas nulas/por defecto: el código anterior sigue funcionando sin cambios.
	 */
	public function up(): void
	{
		Schema::table('products', function (Blueprint $table) {
			$table->decimal('stock', 12, 3)->nullable()->after('price');
			$table->decimal('stock_min', 12, 3)->nullable()->after('stock');
			$table->smallInteger('tracks_stock')->default(0)->after('stock_min');
			$table->timestamp('stock_synced_at')->nullable()->after('tracks_stock');
		});

		Schema::create('eleventa_sync_runs', function (Blueprint $table) {
			$table->id();
			$table->string('mode', 12);               // heartbeat, delta, sweep
			$table->timestamp('received_at')->useCurrent();
			$table->string('agent', 80)->nullable();
			$table->string('ip', 45)->nullable();
			$table->unsignedInteger('products_in')->default(0);
			$table->unsignedInteger('created_n')->default(0);
			$table->unsignedInteger('updated_n')->default(0);
			$table->unsignedInteger('removed_n')->default(0);
			$table->unsignedInteger('duration_ms')->default(0);
			$table->boolean('ok')->default(true);
			$table->text('error')->nullable();

			$table->index('received_at');
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('eleventa_sync_runs');
		Schema::table('products', function (Blueprint $table) {
			$table->dropColumn(['stock', 'stock_min', 'tracks_stock', 'stock_synced_at']);
		});
	}
};
