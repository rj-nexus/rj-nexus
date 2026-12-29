<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RedirectMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        if ($request->attributes->has('_rj_redirect_processed')) {
            return $next($request);
        }
        $request->attributes->set('_rj_redirect_processed', true);

        $path = '/' . ltrim($request->path(), '/');

        $locale = null;
        $pathNoLocale = $path;

        if (preg_match('#^/([a-z]{2}(?:[_-][A-Z]{2})?)(/.*)?$#', $path, $m)) {
            $candidate = $m[1];

            $locales = function_exists('rj_frontend_locales') ? rj_frontend_locales() : [];
            $isKnownLocale = in_array($candidate, $locales, true)
                || $candidate === config('app.locale');

            if ($isKnownLocale) {
                $locale = $candidate;
                $pathNoLocale = $m[2] ?? '/';
                if ($pathNoLocale === '') {
                    $pathNoLocale = '/';
                }
            }
        }

        $redirect = Redirect::active()
            ->where(function ($q) use ($path, $pathNoLocale) {
                $q->where('from_url', $path);
                if ($pathNoLocale !== $path) {
                    $q->orWhere('from_url', $pathNoLocale);
                }
            })
            ->first();

        if (!$redirect) {
            return $next($request);
        }

        if ($redirect->to_url === $path || $redirect->to_url === $pathNoLocale) {
            return $next($request);
        }

        $target = $redirect->to_url;

        if ($locale && str_starts_with($target, '/')) {
            $targetHasLocale = preg_match('#^/([a-z]{2}(?:[_-][A-Z]{2})?)(/|$)#', $target, $tm)
                && (
                    in_array($tm[1], function_exists('rj_frontend_locales') ? rj_frontend_locales() : [], true)
                    || $tm[1] === config('app.locale')
                );

            if (!$targetHasLocale) {
                $target = '/' . $locale . ($target === '/' ? '' : $target);
            }
        }

        $redirectId = $redirect->id;

        app()->terminating(function () use ($redirectId) {
            try {
                Redirect::where('id', $redirectId)->update([
                    'hits' => DB::raw('hits + 1'),
                    'last_hit_at' => now(),
                ]);
            } catch (\Throwable $e) {
            }
        });

        $status = in_array($redirect->status_code, [301, 302, 307, 308], true)
            ? $redirect->status_code
            : 301;

        return redirect($target, $status);
    }
}