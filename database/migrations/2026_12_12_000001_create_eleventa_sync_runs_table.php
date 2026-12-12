<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/** Bitácora de lo que manda la PC del punto de venta. */
	public function up(): void
	{
		// En instalaciones anteriores ya la creó la migración "add_stock_to_products".
		if (Schema::hasTable('eleventa_sync_runs')) {
			return;
		}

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
	}
};
