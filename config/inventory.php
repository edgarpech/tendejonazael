<?php

return [
	// "Pocas piezas" cuando la existencia es menor o igual a este número
	// o al mínimo que tiene el producto en Eleventa (el que sea mayor).
	'low_stock_threshold' => (float) env('LOW_STOCK_THRESHOLD', 1),

	// Minutos sin recibir nada del punto de venta para marcar la sincronización como atrasada.
	'sync_stale_minutes' => (int) env('SYNC_STALE_MINUTES', 20),
];
