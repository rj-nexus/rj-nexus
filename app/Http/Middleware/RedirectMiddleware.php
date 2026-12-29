<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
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

        $candidates = [$path];

        if (preg_match('#^/([a-z]{2}(?:[_-][A-Z]{2})?)(/.*)?$#', $path, $m)) {
            $withoutLocale = $m[2] ?? '/';
            if ($withoutLocale !== $path) {
                $candidates[] = $withoutLocale;
            }
        }

        $map = Cache::rememberForever('rj_redirects_map', function () {
            $rows = Redirect::active()->get(['id', 'from_url', 'to_url', 'status_code']);
            $result = [];

            foreach ($rows as $row) {
                $result[$row->from_url] = [
                    'id' => $row->id,
                    'to' => $row->to_url,
                    'status' => $row->status_code,
                ];
            }

            return $result;
        });

        $matched = null;
        $matchedFrom = null;

        foreach ($candidates as $candidate) {
            if (isset($map[$candidate])) {
                $matched = $map[$candidate];
                $matchedFrom = $candidate;
                break;
            }
        }

        if (!$matched) {
            return $next($request);
        }

        if ($matched['to'] === $matchedFrom) {
            return $next($request);
        }

        $redirectId = $matched['id'];
        $target = $matched['to'] ?: '/';

        app()->terminating(function () use ($redirectId) {
            try {
                Redirect::where('id', $redirectId)->update([
                    'hits' => DB::raw('hits + 1'),
                    'last_hit_at' => now(),
                ]);
            } catch (\Throwable $e) {
            }
        });

        $status = in_array($matched['status'], [301, 302, 307, 308], true) ? $matched['status'] : 301;

        return redirect($target, $status);
    }
}