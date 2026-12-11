<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protege la API con un token Bearer. Cada integración tiene su propio token (guard):
 *   api.token:n8n      -> N8N_API_TOKEN       (automatizaciones n8n)
 *   api.token:eleventa -> ELEVENTA_SYNC_TOKEN (PC del punto de venta)
 * Si el token del guard no está configurado, la ruta queda cerrada (503).
 */
class ApiToken
{
	public function handle(Request $request, Closure $next, string $guard = 'n8n'): Response
	{
		$expected = (string) config("services.{$guard}.token");

		if ($expected === '') {
			return response()->json(['message' => 'API no configurada.'], 503);
		}

		if (! hash_equals($expected, (string) $request->bearerToken())) {
			return response()->json(['message' => 'No autorizado.'], 401);
		}

		return $next($request);
	}
}
