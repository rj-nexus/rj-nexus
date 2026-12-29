<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class NormalizeSlashes
{
    public function handle(Request $request, Closure $next)
    {
        $path = preg_replace('#/+#', '/', $request->getPathInfo());
        $qs = $request->getQueryString();
        $cleanUri = $path . ($qs !== null && $qs !== '' ? '?' . $qs : '');

        if ($request->getRequestUri() !== $cleanUri) {
            return redirect()->to($cleanUri, 301);
        }

        return $next($request);
    }
}