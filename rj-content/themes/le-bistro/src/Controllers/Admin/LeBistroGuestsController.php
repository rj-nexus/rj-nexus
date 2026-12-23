<?php

namespace LeBistro\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use LeBistro\Models\LeBistroGuest;
use LeBistro\Models\LeBistroGuestTranslation;

class LeBistroGuestsController extends Controller
{
    protected $countries = [
        ['code' => 'AZ', 'name' => 'Azerbaijan', 'flag' => '🇦🇿'],
        ['code' => 'FR', 'name' => 'France', 'flag' => '🇫🇷'],
        ['code' => 'US', 'name' => 'United States', 'flag' => '🇺🇸'],
        ['code' => 'GB', 'name' => 'United Kingdom', 'flag' => '🇬🇧'],
        ['code' => 'DE', 'name' => 'Germany', 'flag' => '🇩🇪'],
        ['code' => 'IT', 'name' => 'Italy', 'flag' => '🇮🇹'],
        ['code' => 'ES', 'name' => 'Spain', 'flag' => '🇪🇸'],
        ['code' => 'TR', 'name' => 'Turkey', 'flag' => '🇹🇷'],
        ['code' => 'RU', 'name' => 'Russia', 'flag' => '🇷🇺'],
        ['code' => 'JP', 'name' => 'Japan', 'flag' => '🇯🇵'],
        ['code' => 'CN', 'name' => 'China', 'flag' => '🇨🇳'],
        ['code' => 'KR', 'name' => 'South Korea', 'flag' => '🇰🇷'],
        ['code' => 'IN', 'name' => 'India', 'flag' => '🇮🇳'],
        ['code' => 'BR', 'name' => 'Brazil', 'flag' => '🇧🇷'],
        ['code' => 'MX', 'name' => 'Mexico', 'flag' => '🇲🇽'],
        ['code' => 'CA', 'name' => 'Canada', 'flag' => '🇨🇦'],
        ['code' => 'AU', 'name' => 'Australia', 'flag' => '🇦🇺'],
        ['code' => 'NL', 'name' => 'Netherlands', 'flag' => '🇳🇱'],
        ['code' => 'BE', 'name' => 'Belgium', 'flag' => '🇧🇪'],
        ['code' => 'CH', 'name' => 'Switzerland', 'flag' => '🇨🇭'],
        ['code' => 'AT', 'name' => 'Austria', 'flag' => '🇦🇹'],
        ['code' => 'SE', 'name' => 'Sweden', 'flag' => '🇸🇪'],
        ['code' => 'NO', 'name' => 'Norway', 'flag' => '🇳🇴'],
        ['code' => 'DK', 'name' => 'Denmark', 'flag' => '🇩🇰'],
        ['code' => 'FI', 'name' => 'Finland', 'flag' => '🇫🇮'],
        ['code' => 'PL', 'name' => 'Poland', 'flag' => '🇵🇱'],
        ['code' => 'CZ', 'name' => 'Czech Republic', 'flag' => '🇨🇿'],
        ['code' => 'PT', 'name' => 'Portugal', 'flag' => '🇵🇹'],
        ['code' => 'GR', 'name' => 'Greece', 'flag' => '🇬🇷'],
        ['code' => 'IE', 'name' => 'Ireland', 'flag' => '🇮🇪'],
        ['code' => 'IL', 'name' => 'Israel', 'flag' => '🇮🇱'],
        ['code' => 'AE', 'name' => 'United Arab Emirates', 'flag' => '🇦🇪'],
        ['code' => 'SA', 'name' => 'Saudi Arabia', 'flag' => '🇸🇦'],
        ['code' => 'EG', 'name' => 'Egypt', 'flag' => '🇪🇬'],
        ['code' => 'ZA', 'name' => 'South Africa', 'flag' => '🇿🇦'],
        ['code' => 'NG', 'name' => 'Nigeria', 'flag' => '🇳🇬'],
        ['code' => 'KE', 'name' => 'Kenya', 'flag' => '🇰🇪'],
        ['code' => 'AR', 'name' => 'Argentina', 'flag' => '🇦🇷'],
        ['code' => 'CL', 'name' => 'Chile', 'flag' => '🇨🇱'],
        ['code' => 'CO', 'name' => 'Colombia', 'flag' => '🇨🇴'],
        ['code' => 'PE', 'name' => 'Peru', 'flag' => '🇵🇪'],
        ['code' => 'TH', 'name' => 'Thailand', 'flag' => '🇹🇭'],
        ['code' => 'VN', 'name' => 'Vietnam', 'flag' => '🇻🇳'],
        ['code' => 'SG', 'name' => 'Singapore', 'flag' => '🇸🇬'],
        ['code' => 'MY', 'name' => 'Malaysia', 'flag' => '🇲🇾'],
        ['code' => 'ID', 'name' => 'Indonesia', 'flag' => '🇮🇩'],
        ['code' => 'PH', 'name' => 'Philippines', 'flag' => '🇵🇭'],
        ['code' => 'NZ', 'name' => 'New Zealand', 'flag' => '🇳🇿'],
        ['code' => 'UA', 'name' => 'Ukraine', 'flag' => '🇺🇦'],
        ['code' => 'KZ', 'name' => 'Kazakhstan', 'flag' => '🇰🇿'],
    ];

    public function index()
    {
        $guests = LeBistroGuest::with('translations')
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        return view('le-bistro::admin.guests.index', compact('guests'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'quote' => 'nullable|string',
            'meta' => 'nullable|string|max:255',
            'country_code' => 'required|string|size:2',
            'media_type' => 'in:image,video',
            'media_source' => 'in:upload,cloudinary,youtube,vimeo,direct',
            'media_url' => 'nullable|url',
            'media_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:10240',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];

        $validated = $request->validate($rules);

        $slug = LeBistroGuest::uniqueSlug($validated['name']);

        $mediaPath = null;
        if ($request->hasFile('media_file')) {
            $file = $request->file('media_file');
            $ext = $file->getClientOriginalExtension();
            $name = 'guest_' . time() . '.' . $ext;
            $path = public_path('images/le-bistro/guests');

            if (!File::isDirectory($path)) {
                File::makeDirectory($path, 0755, true);
            }

            $file->move($path, $name);
            $mediaPath = 'images/le-bistro/guests/' . $name;
        } elseif (!empty($validated['media_url'])) {
            $mediaPath = $validated['media_url'];
        }

        $guest = LeBistroGuest::create([
            'slug' => $slug,
            'photo' => $mediaPath,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $guest->translations()->create([
            'locale' => app()->getLocale(),
            'name' => $validated['name'],
            'role' => $validated['role'] ?? null,
            'quote' => $validated['quote'] ?? null,
            'meta' => $validated['meta'] ?? null,
        ]);

        return redirect()->route('admin.le-bistro.guests.index')->with('success', __('Guest added.'));
    }

    public function update(Request $request, LeBistroGuest $guest)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'quote' => 'nullable|string',
            'meta' => 'nullable|string|max:255',
            'country_code' => 'required|string|size:2',
            'media_type' => 'in:image,video',
            'media_source' => 'in:upload,cloudinary,youtube,vimeo,direct',
            'media_url' => 'nullable|url',
            'media_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:10240',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];

        $validated = $request->validate($rules);

        $slug = LeBistroGuest::uniqueSlug($validated['name'], $guest->id);

        $mediaPath = $guest->photo;
        if ($request->hasFile('media_file')) {
            if ($mediaPath && filter_var($mediaPath, FILTER_VALIDATE_URL) === false && File::exists(public_path($mediaPath))) {
                File::delete(public_path($mediaPath));
            }

            $file = $request->file('media_file');
            $ext = $file->getClientOriginalExtension();
            $name = 'guest_' . time() . '.' . $ext;
            $path = public_path('images/le-bistro/guests');

            if (!File::isDirectory($path)) {
                File::makeDirectory($path, 0755, true);
            }

            $file->move($path, $name);
            $mediaPath = 'images/le-bistro/guests/' . $name;
        } elseif (!empty($validated['media_url'])) {
            if ($mediaPath && filter_var($mediaPath, FILTER_VALIDATE_URL) === false && File::exists(public_path($mediaPath))) {
                File::delete(public_path($mediaPath));
            }
            $mediaPath = $validated['media_url'];
        }

        $guest->update([
            'slug' => $slug,
            'photo' => $mediaPath,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $locale = app()->getLocale();
        $guest->translations()->updateOrCreate(
            ['locale' => $locale],
            [
                'name' => $validated['name'],
                'role' => $validated['role'] ?? null,
                'quote' => $validated['quote'] ?? null,
                'meta' => $validated['meta'] ?? null,
            ]
        );

        return redirect()->route('admin.le-bistro.guests.index')->with('success', __('Guest updated.'));
    }

    public function destroy(LeBistroGuest $guest)
    {
        if ($guest->photo && filter_var($guest->photo, FILTER_VALIDATE_URL) === false && File::exists(public_path($guest->photo))) {
            File::delete(public_path($guest->photo));
        }
        $guest->delete();

        return redirect()->route('admin.le-bistro.guests.index')->with('success', __('Guest deleted.'));
    }

    protected function getCountry(string $code): ?array
    {
        return collect($this->countries)->firstWhere('code', $code);
    }
}