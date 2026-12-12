<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RemoveIndexPhp
{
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
