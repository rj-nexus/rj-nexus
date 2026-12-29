<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class NormalizeSlashes
{
    public function handle(Request $request, Closure $next)
    {
        $originalUri = $request->getRequestUri();
        $cleanUri = preg_replace('#/+#', '/', $originalUri);

        if ($originalUri !== $cleanUri) {
            return redirect()->to($cleanUri, 301);
        }

        return $next($request);
    }
}