<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protege la API para automatizaciones (n8n) con un token Bearer.
 * Si N8N_API_TOKEN no está configurado, la API queda cerrada (503).
 */
class ApiToken
{
	public function handle(Request $request, Closure $next): Response
	{
		$expected = (string) config('services.n8n.token');

		if ($expected === '') {
			return response()->json(['message' => 'API no configurada.'], 503);
		}

		if (! hash_equals($expected, (string) $request->bearerToken())) {
			return response()->json(['message' => 'No autorizado.'], 401);
		}

		return $next($request);
	}
}
