<?php

namespace LeBistro\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use LeBistro\Models\LeBistroCountry;
use LeBistro\Models\LeBistroGuest;
use LeBistro\Models\LeBistroGuestTranslation;
use LeBistro\Models\LeBistroGuestMedia;

class LeBistroGuestsController extends Controller
{
    // ==========================================
    // INDEX
    // ==========================================

    public function index()
    {
        $guests = LeBistroGuest::with(['translations', 'country', 'media'])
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

    // ==========================================
    // GUESTS CRUD
    // ==========================================

    public function storeGuest(Request $request)
    {
        $rules = [
            'translations' => 'required|array|min:1',
            'translations.*.locale' => 'required|string|max:10',
            'translations.*.name' => 'required|string|max:255',
            'translations.*.role' => 'nullable|string|max:255',
            'translations.*.quote' => 'nullable|string',
            'translations.*.meta' => 'nullable|string|max:255',
            'country_id' => 'nullable|exists:lb_countries,id',
            'media_type' => 'in:image,video',
            'media_source' => 'in:upload,youtube,vimeo,direct',
            'media_url' => 'nullable|url',
            'media_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:10240',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];

        $validated = $request->validate($rules);

        $firstName = $validated['translations'][0]['name'] ?? '';
        $slug = LeBistroGuest::uniqueSlug($firstName);

        $mediaPath = $this->handleMediaUpload($request);

        $guest = LeBistroGuest::create([
            'slug' => $slug,
            'photo' => $mediaPath,
            'country_id' => $validated['country_id'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        foreach ($validated['translations'] as $trans) {
            $guest->translations()->create([
                'locale' => $trans['locale'],
                'name' => $trans['name'],
                'role' => $trans['role'] ?? null,
                'quote' => $trans['quote'] ?? null,
                'meta' => $trans['meta'] ?? null,
            ]);
        }

        $mediaJson = $request->input('media_json', '[]');
        $mediaItems = json_decode($mediaJson, true) ?? [];

        foreach ($mediaItems as $index => $item) {
            if (isset($item['type']) && isset($item['url'])) {
                LeBistroGuestMedia::create([
                    'guest_id' => $guest->id,
                    'type' => $item['type'],
                    'url' => $item['url'],
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.le-bistro.guests.index')->with('success', __('Guest added.'));
    }

    public function updateGuest(Request $request, LeBistroGuest $guest)
    {
        $rules = [
            'translations' => 'required|array|min:1',
            'translations.*.locale' => 'required|string|max:10',
            'translations.*.name' => 'required|string|max:255',
            'translations.*.role' => 'nullable|string|max:255',
            'translations.*.quote' => 'nullable|string',
            'translations.*.meta' => 'nullable|string|max:255',
            'country_id' => 'nullable|exists:lb_countries,id',
            'media_type' => 'in:image,video',
            'media_source' => 'in:upload,youtube,vimeo,direct',
            'media_url' => 'nullable|url',
            'media_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:10240',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];

        $validated = $request->validate($rules);

        $firstName = $validated['translations'][0]['name'] ?? '';
        $slug = LeBistroGuest::uniqueSlug($firstName, $guest->id);

        $mediaPath = $this->handleMediaUpload($request, $guest->photo);

        $guest->update([
            'slug' => $slug,
            'photo' => $mediaPath,
            'country_id' => $validated['country_id'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $guest->translations()->delete();

        foreach ($validated['translations'] as $trans) {
            $guest->translations()->create([
                'locale' => $trans['locale'],
                'name' => $trans['name'],
                'role' => $trans['role'] ?? null,
                'quote' => $trans['quote'] ?? null,
                'meta' => $trans['meta'] ?? null,
            ]);
        }

        $guest->media()->delete();

        $mediaJson = $request->input('media_json', '[]');
        $mediaItems = json_decode($mediaJson, true) ?? [];

        foreach ($mediaItems as $index => $item) {
            if (isset($item['type']) && isset($item['url'])) {
                LeBistroGuestMedia::create([
                    'guest_id' => $guest->id,
                    'type' => $item['type'],
                    'url' => $item['url'],
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.le-bistro.guests.index')->with('success', __('Guest updated.'));
    }

    public function destroyGuest(LeBistroGuest $guest)
    {
        if ($guest->photo && !$this->isExternalUrl($guest->photo) && File::exists(public_path($guest->photo))) {
            File::delete(public_path($guest->photo));
        }
        $guest->media()->delete();
        $guest->delete();

        return redirect()->route('admin.le-bistro.guests.index')->with('success', __('Guest deleted.'));
    }

    // ==========================================
    // GUEST MEDIA CRUD
    // ==========================================

    public function storeMedia(Request $request)
    {
        $rules = [
            'guest_id' => 'required|exists:lb_guests,id',
            'type' => 'required|in:image,video,youtube,vimeo',
            'url' => 'required|string',
            'sort_order' => 'integer',
        ];

        $validated = $request->validate($rules);

        $currentCount = LeBistroGuestMedia::where('guest_id', $validated['guest_id'])->count();
        if ($currentCount >= 5) {
            return redirect()->back()->with('error', __('Maximum 5 media items allowed per guest.'));
        }

        LeBistroGuestMedia::create($validated);

        return redirect()->back()->with('success', __('Media added.'));
    }

    public function updateMedia(Request $request, LeBistroGuestMedia $media)
    {
        $rules = [
            'type' => 'required|in:image,video,youtube,vimeo',
            'url' => 'required|string',
            'sort_order' => 'integer',
        ];

        $validated = $request->validate($rules);
        $media->update($validated);

        return redirect()->back()->with('success', __('Media updated.'));
    }

    public function destroyMedia(LeBistroGuestMedia $media)
    {
        if (in_array($media->type, ['image', 'video'])) {
            if (!filter_var($media->url, FILTER_VALIDATE_URL) && File::exists(public_path($media->url))) {
                File::delete(public_path($media->url));
            }
        }

        $media->delete();

        return redirect()->back()->with('success', __('Media deleted.'));
    }

    public function reorderMedia(Request $request)
    {
        $validated = $request->validate([
            'media_ids' => 'required|array',
            'media_ids.*' => 'exists:lb_guest_media,id',
        ]);

        foreach ($validated['media_ids'] as $index => $id) {
            LeBistroGuestMedia::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    // ==========================================
    // COUNTRIES CRUD
    // ==========================================

    public function storeCountry(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'flag_emoji' => 'nullable|string|max:20',
            'flag_image' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:512',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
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
            'sort_order' => 'integer',
            'is_active' => 'boolean',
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

    // ==========================================
    // HELPERS
    // ==========================================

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