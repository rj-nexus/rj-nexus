<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class RedirectController extends Controller
{
    public function index(Request $request)
    {
        $query = Redirect::query();

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('from_url', 'like', '%' . $search . '%')
                    ->orWhere('to_url', 'like', '%' . $search . '%');
            });
        }

        $redirects = $query->orderByDesc('is_active')
            ->orderByDesc('hits')
            ->orderBy('from_url')
            ->paginate(50)
            ->withQueryString();

        $totalHits = (int) Redirect::sum('hits');

        return view('admin.settings.redirects.index', compact('redirects', 'totalHits'));
    }

    public function create()
    {
        return view('admin.settings.redirects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'from_url' => ['required', 'string', 'max:500'],
            'to_url' => ['required', 'string', 'max:500'],
            'status_code' => ['required', 'in:301,302'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $from = Redirect::normalizePath($data['from_url']);
        $to = $this->normalizeTarget($data['to_url']);

        if ($from === '/') {
            return back()->withErrors(['from_url' => __('Root URL cannot be redirected.')])->withInput();
        }

        if ($from === $to) {
            return back()->withErrors(['to_url' => __('Source and target cannot be the same.')])->withInput();
        }

        $exists = Redirect::where('from_url', $from)->exists();
        if ($exists) {
            return back()->withErrors(['from_url' => __('A redirect from this URL already exists.')])->withInput();
        }

        Redirect::create([
            'from_url' => $from,
            'to_url' => $to,
            'status_code' => (int) $data['status_code'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        Cache::forget('rj_redirects_map');

        return redirect()
            ->route('admin.settings.redirects.index')
            ->with('success', __('Redirect created.'));
    }

    public function edit(Redirect $redirect)
    {
        return view('admin.settings.redirects.edit', compact('redirect'));
    }

    public function update(Request $request, Redirect $redirect)
    {
        $data = $request->validate([
            'from_url' => ['required', 'string', 'max:500'],
            'to_url' => ['required', 'string', 'max:500'],
            'status_code' => ['required', 'in:301,302'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $from = Redirect::normalizePath($data['from_url']);
        $to = $this->normalizeTarget($data['to_url']);

        if ($from === '/') {
            return back()->withErrors(['from_url' => __('Root URL cannot be redirected.')])->withInput();
        }

        if ($from === $to) {
            return back()->withErrors(['to_url' => __('Source and target cannot be the same.')])->withInput();
        }

        $exists = Redirect::where('from_url', $from)
            ->where('id', '!=', $redirect->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['from_url' => __('A redirect from this URL already exists.')])->withInput();
        }

        $redirect->update([
            'from_url' => $from,
            'to_url' => $to,
            'status_code' => (int) $data['status_code'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        Cache::forget('rj_redirects_map');

        return redirect()
            ->route('admin.settings.redirects.index')
            ->with('success', __('Redirect updated.'));
    }

    public function destroy(Redirect $redirect)
    {
        $redirect->delete();

        Cache::forget('rj_redirects_map');

        return redirect()
            ->route('admin.settings.redirects.index')
            ->with('success', __('Redirect deleted.'));
    }

    public function toggle(Redirect $redirect)
    {
        $redirect->update(['is_active' => !$redirect->is_active]);

        Cache::forget('rj_redirects_map');

        return back()->with('success', $redirect->is_active
            ? __('Redirect activated.')
            : __('Redirect deactivated.'));
    }

    public function clearHits()
    {
        Redirect::query()->update([
            'hits' => 0,
            'last_hit_at' => null,
        ]);

        Cache::forget('rj_redirects_map');

        return back()->with('success', __('Hit statistics cleared.'));
    }

    protected function normalizeTarget(string $url): string
    {
        $url = trim($url);

        if ($url === '') {
            return '/';
        }

        if (preg_match('/^https?:\/\//i', $url)) {
            return $url;
        }

        $url = '/' . ltrim($url, '/');
        $url = preg_replace('#/+#', '/', $url);

        if ($url !== '/') {
            $url = rtrim($url, '/');
        }

        return $url;
    }
}