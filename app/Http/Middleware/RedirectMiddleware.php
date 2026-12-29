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
        if ($path !== '/') {
            $path = rtrim($path, '/') ?: '/';
        }

        [$incomingLocale, $incomingPathNoLocale] = $this->splitLocale($path);

        $redirects = Redirect::active()->get(['id', 'from_url', 'to_url', 'status_code']);

        $matched = null;
        foreach ($redirects as $r) {
            $fromPath = $this->toPath($r->from_url);

            if ($fromPath === $path) {
                $matched = $r;
                break;
            }

            [, $fromPathNoLocale] = $this->splitLocale($fromPath);
            if ($fromPathNoLocale === $incomingPathNoLocale) {
                $matched = $r;
                break;
            }
        }

        if (!$matched) {
            return $next($request);
        }

        $target = $this->toTarget($matched->to_url, $request);

        if ($incomingLocale && str_starts_with($target, '/')) {
            [$targetLocale] = $this->splitLocale($target);
            if (!$targetLocale) {
                $target = '/' . $incomingLocale . ($target === '/' ? '' : $target);
            }
        }

        if ($target === $path) {
            return $next($request);
        }

        $redirectId = $matched->id;

        app()->terminating(function () use ($redirectId) {
            try {
                Redirect::where('id', $redirectId)->update([
                    'hits' => DB::raw('hits + 1'),
                    'last_hit_at' => now(),
                ]);
            } catch (\Throwable $e) {
            }
        });

        $status = in_array($matched->status_code, [301, 302, 307, 308], true)
            ? $matched->status_code
            : 301;

        return redirect($target, $status);
    }

    protected function toPath(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '/';
        }

        if (preg_match('#^https?://#i', $url)) {
            $path = parse_url($url, PHP_URL_PATH) ?? '/';
        } else {
            $path = $url;
        }

        $path = '/' . ltrim($path, '/');
        $path = preg_replace('#/+#', '/', $path);

        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        return $path;
    }

    protected function toTarget(string $url, Request $request): string
    {
        $url = trim($url);
        if ($url === '') {
            return '/';
        }

        if (preg_match('#^https?://#i', $url)) {
            $thisHost = parse_url($url, PHP_URL_HOST);
            $requestHost = $request->getHost();
            $configHost = parse_url((string) config('app.url', ''), PHP_URL_HOST);

            $sameHost = ($thisHost && $requestHost && strcasecmp($thisHost, $requestHost) === 0)
                || ($thisHost && $configHost && strcasecmp($thisHost, $configHost) === 0);

            if ($sameHost) {
                $path = parse_url($url, PHP_URL_PATH) ?? '/';
                $query = parse_url($url, PHP_URL_QUERY);
                return $path . ($query ? '?' . $query : '');
            }

            return $url;
        }

        $path = '/' . ltrim($url, '/');
        $path = preg_replace('#/+#', '/', $path);

        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        return $path;
    }

    protected function splitLocale(string $path): array
    {
        if (preg_match('#^/([a-z]{2}(?:[_-][A-Z]{2})?)(/.*)?$#', $path, $m)) {
            $candidate = $m[1];
            $locales = function_exists('rj_frontend_locales') ? rj_frontend_locales() : [];

            if (in_array($candidate, $locales, true) || $candidate === config('app.locale')) {
                $rest = $m[2] ?? '/';
                if ($rest === '') {
                    $rest = '/';
                }
                return [$candidate, $rest];
            }
        }

        return [null, $path];
    }
}