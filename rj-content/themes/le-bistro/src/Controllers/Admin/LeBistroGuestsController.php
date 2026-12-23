<?php

namespace LeBistro\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use LeBistro\Models\LeBistroCountry;
use LeBistro\Models\LeBistroGuest;
use LeBistro\Models\LeBistroGuestTranslation;

class LeBistroGuestsController extends Controller
{
    public function index()
    {
        $guests = LeBistroGuest::with(['translations', 'country'])
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        $countries = LeBistroCountry::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('le-bistro::admin.guests.index', compact('guests', 'countries'));
    }

    public function indexCountries()
    {
        $countries = LeBistroCountry::with('guests')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('le-bistro::admin.countries.index', compact('countries'));
    }

    public function storeGuest(Request $request)
    {
        $rules = [
            'translations' => 'required|array|min:1',
            'translations.*.locale' => 'required|string|max:10',
            'translations.*.name' => 'nullable|string|max:255',
            'translations.*.role' => 'nullable|string|max:255',
            'translations.*.quote' => 'nullable|string',
            'translations.*.meta' => 'nullable|string|max:255',
            'country_id' => 'nullable|exists:lb_countries,id',
            'media_type' => 'nullable|in:image,video',
            'media_source' => 'nullable|in:upload,youtube,vimeo,direct',
            'media_url' => 'nullable|url',
            'media_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:10240',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];

        $validated = $request->validate($rules);

        $baseTrans = null;
        foreach ($validated['translations'] as $trans) {
            if (!empty(trim($trans['name']))) {
                $baseTrans = $trans;
                break;
            }
        }

        if (!$baseTrans) {
            return back()->withErrors(['translations' => __('At least one language must have a name.')])->withInput();
        }

        $processedTranslations = [];
        foreach ($validated['translations'] as $trans) {
            $processedTranslations[] = [
                'locale' => $trans['locale'],
                'name' => !empty(trim($trans['name'])) ? $trans['name'] : $baseTrans['name'],
                'role' => !empty(trim($trans['role'])) ? $trans['role'] : ($baseTrans['role'] ?? null),
                'quote' => !empty(trim($trans['quote'])) ? $trans['quote'] : ($baseTrans['quote'] ?? null),
                'meta' => !empty(trim($trans['meta'])) ? $trans['meta'] : ($baseTrans['meta'] ?? null),
            ];
        }

        $slug = LeBistroGuest::uniqueSlug($baseTrans['name']);
        $mediaPath = $this->handleMediaUpload($request);

        $guest = LeBistroGuest::create([
            'slug' => $slug,
            'photo' => $mediaPath,
            'country_id' => $validated['country_id'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        foreach ($processedTranslations as $trans) {
            $guest->translations()->create($trans);
        }

        return redirect()->route('admin.le-bistro.guests.index')->with('success', __('Guest added.'));
    }

    public function updateGuest(Request $request, LeBistroGuest $guest)
    {
        $rules = [
            'translations' => 'required|array|min:1',
            'translations.*.locale' => 'required|string|max:10',
            'translations.*.name' => 'nullable|string|max:255',
            'translations.*.role' => 'nullable|string|max:255',
            'translations.*.quote' => 'nullable|string',
            'translations.*.meta' => 'nullable|string|max:255',
            'country_id' => 'nullable|exists:lb_countries,id',
            'media_type' => 'nullable|in:image,video',
            'media_source' => 'nullable|in:upload,youtube,vimeo,direct',
            'media_url' => 'nullable|url',
            'media_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:10240',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];

        $validated = $request->validate($rules);

        $baseTrans = null;
        foreach ($validated['translations'] as $trans) {
            if (!empty(trim($trans['name']))) {
                $baseTrans = $trans;
                break;
            }
        }

        if (!$baseTrans) {
            return back()->withErrors(['translations' => __('At least one language must have a name.')])->withInput();
        }

        $processedTranslations = [];
        foreach ($validated['translations'] as $trans) {
            $processedTranslations[] = [
                'locale' => $trans['locale'],
                'name' => !empty(trim($trans['name'])) ? $trans['name'] : $baseTrans['name'],
                'role' => !empty(trim($trans['role'])) ? $trans['role'] : ($baseTrans['role'] ?? null),
                'quote' => !empty(trim($trans['quote'])) ? $trans['quote'] : ($baseTrans['quote'] ?? null),
                'meta' => !empty(trim($trans['meta'])) ? $trans['meta'] : ($baseTrans['meta'] ?? null),
            ];
        }

        $slug = LeBistroGuest::uniqueSlug($baseTrans['name'], $guest->id);
        $mediaPath = $this->handleMediaUpload($request, $guest->photo);

        $guest->update([
            'slug' => $slug,
            'photo' => $mediaPath,
            'country_id' => $validated['country_id'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $guest->translations()->delete();

        foreach ($processedTranslations as $trans) {
            $guest->translations()->create($trans);
        }

        return redirect()->route('admin.le-bistro.guests.index')->with('success', __('Guest updated.'));
    }

    public function destroyGuest(LeBistroGuest $guest)
    {
        if ($guest->photo && !$this->isExternalUrl($guest->photo) && File::exists(public_path($guest->photo))) {
            File::delete(public_path($guest->photo));
        }
        $guest->delete();

        return redirect()->route('admin.le-bistro.guests.index')->with('success', __('Guest deleted.'));
    }

    public function storeCountry(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'flag_emoji' => 'nullable|string|max:20',
            'flag_image' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:512',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];

        $validated = $request->validate($rules);

        $flag = $validated['flag_emoji'] ?? null;
        if ($request->hasFile('flag_image')) {
            $flag = $this->handleFlagUpload($request);
        }

        LeBistroCountry::create([
            'name' => $validated['name'],
            'flag' => $flag,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.le-bistro.countries.index')->with('success', __('Country added.'));
    }

    public function updateCountry(Request $request, LeBistroCountry $country)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'flag_emoji' => 'nullable|string|max:20',
            'flag_image' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:512',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];

        $validated = $request->validate($rules);

        $flag = $validated['flag_emoji'] ?? $country->flag;
        if ($request->hasFile('flag_image')) {
            $flag = $this->handleFlagUpload($request, $country->flag);
        }

        $country->update([
            'name' => $validated['name'],
            'flag' => $flag,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.le-bistro.countries.index')->with('success', __('Country updated.'));
    }

    public function destroyCountry(LeBistroCountry $country)
    {
        if ($country->flag && !$this->isEmoji($country->flag) && File::exists(public_path($country->flag))) {
            File::delete(public_path($country->flag));
        }
        $country->delete();

        return redirect()->route('admin.le-bistro.countries.index')->with('success', __('Country deleted.'));
    }

    protected function handleMediaUpload(Request $request, $currentMedia = null): ?string
    {
        $source = $request->input('media_source', 'upload');
        
        if ($source === 'upload' && $request->hasFile('media_file')) {
            if ($currentMedia && !$this->isExternalUrl($currentMedia) && File::exists(public_path($currentMedia))) {
                File::delete(public_path($currentMedia));
            }

            $file = $request->file('media_file');
            $ext = $file->getClientOriginalExtension();
            $name = 'guest_' . time() . '.' . $ext;
            $path = public_path('images/le-bistro/guests');

            if (!File::isDirectory($path)) {
                File::makeDirectory($path, 0755, true);
            }

            $file->move($path, $name);
            return 'images/le-bistro/guests/' . $name;
        } elseif (in_array($source, ['youtube', 'vimeo', 'direct']) && !empty($request->input('media_url'))) {
            if ($currentMedia && !$this->isExternalUrl($currentMedia) && File::exists(public_path($currentMedia))) {
                File::delete(public_path($currentMedia));
            }
            return $request->input('media_url');
        }

        return $currentMedia;
    }

    protected function handleFlagUpload(Request $request, $currentFlag = null): ?string
    {
        if (!$request->hasFile('flag_image')) {
            return $currentFlag;
        }

        if ($currentFlag && !$this->isEmoji($currentFlag) && File::exists(public_path($currentFlag))) {
            File::delete(public_path($currentFlag));
        }

        $file = $request->file('flag_image');
        $ext = $file->getClientOriginalExtension();
        $name = 'flag_' . Str::slug($request->input('name', 'country')) . '_' . time() . '.' . $ext;
        $path = public_path('images/le-bistro/flags');

        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $file->move($path, $name);
        return 'images/le-bistro/flags/' . $name;
    }

    protected function isExternalUrl($path): bool
    {
        return filter_var($path, FILTER_VALIDATE_URL) !== false;
    }

    protected function isEmoji($text): bool
    {
        return preg_match('/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{1F1E0}-\x{1F1FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]/u', $text) > 0;
    }
}