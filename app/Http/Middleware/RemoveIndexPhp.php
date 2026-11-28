<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Evita contenido duplicado en buscadores.
 *
 * Redirige con 301 las direcciones que incluyen "index.php"
 * (por ejemplo /index.php/productos) a su versión limpia.
 */
class RemoveIndexPhp
{
    /**
     * Redirige a la URL sin "index.php" en peticiones GET y HEAD.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $base = $request->getBaseUrl();

        if ($request->isMethodSafe() && str_ends_with($base, '/index.php')) {
            $url = $request->getSchemeAndHttpHost()
                . substr($base, 0, -strlen('/index.php'))
                . $request->getPathInfo();

            if ($query = $request->getQueryString()) {
                $url .= '?' . $query;
            }

            return redirect()->away($url, 301);
        }

        return $next($request);
    }
}
