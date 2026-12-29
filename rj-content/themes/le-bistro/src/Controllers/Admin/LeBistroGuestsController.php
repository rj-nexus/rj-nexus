<?php

namespace LeBistro\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use LeBistro\Models\LeBistroCountry;
use LeBistro\Models\LeBistroGuest;
use LeBistro\Models\LeBistroGuestMedia;

class LeBistroGuestsController extends Controller
{
    protected const PER_PAGE = 20;

    public function index(Request $request)
    {
        $tab = (string) $request->query('tab', 'guests');
        if (!in_array($tab, ['guests', 'countries'], true)) {
            $tab = 'guests';
        }

        $q = trim((string) $request->query('q', ''));

        $status = (string) $request->query('status', 'all');
        if (!in_array($status, ['all', 'active', 'inactive'], true)) {
            $status = 'all';
        }

        $guestsQuery = LeBistroGuest::with(['translations', 'country', 'media']);
        $this->applyGuestSearch($guestsQuery, $q);
        if ($status === 'active') {
            $guestsQuery->where('is_active', true);
        } elseif ($status === 'inactive') {
            $guestsQuery->where('is_active', false);
        }
        $guestsQuery->orderBy('sort_order')->orderByDesc('created_at');
        $guests = $this->paginateList($guestsQuery, 'guests_page');

        $countriesTabQuery = LeBistroCountry::with('guests');
        $this->applyCountrySearch($countriesTabQuery, $q);
        if ($status === 'active') {
            $countriesTabQuery->where('is_active', true);
        } elseif ($status === 'inactive') {
            $countriesTabQuery->where('is_active', false);
        }
        $countriesTabQuery->orderBy('sort_order')->orderBy('name');
        $countriesTab = $this->paginateList($countriesTabQuery, 'countries_page');

        $countries = LeBistroCountry::with('guests')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $guestsTotal = LeBistroGuest::count();
        $guestsActive = LeBistroGuest::where('is_active', true)->count();
        $guestsCounts = [
            'all' => $guestsTotal,
            'active' => $guestsActive,
            'inactive' => $guestsTotal - $guestsActive,
        ];

        $countriesTotal = LeBistroCountry::count();
        $countriesActive = LeBistroCountry::where('is_active', true)->count();
        $countriesCounts = [
            'all' => $countriesTotal,
            'active' => $countriesActive,
            'inactive' => $countriesTotal - $countriesActive,
        ];

        $locales = rj_frontend_locales();
        $mediaMaxMb = round($this->effectiveMediaMaxKb() / 1024, 1);

        return view('le-bistro::admin.guests.index', compact(
            'guests', 'countriesTab', 'countries', 'locales', 'mediaMaxMb',
            'q', 'status', 'tab', 'guestsCounts', 'countriesCounts'
        ));
    }

    protected function applyGuestSearch($query, string $q): void
    {
        if ($q === '') {
            return;
        }

        $words = preg_split('/\s+/u', $q, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        foreach ($words as $word) {
            $like = '%' . addcslashes($word, '%_\\') . '%';

            $query->where(function ($w) use ($like) {
                $w->where('slug', 'like', $like)
                    ->orWhereHas('translations', function ($t) use ($like) {
                        $t->where(function ($x) use ($like) {
                            $x->where('name', 'like', $like)
                              ->orWhere('role', 'like', $like)
                              ->orWhere('quote', 'like', $like)
                              ->orWhere('meta', 'like', $like);
                        });
                    })
                    ->orWhereHas('country', function ($c) use ($like) {
                        $c->where('name', 'like', $like);
                    });
            });
        }
    }

    protected function applyCountrySearch($query, string $q): void
    {
        if ($q === '') {
            return;
        }

        $words = preg_split('/\s+/u', $q, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        foreach ($words as $word) {
            $like = '%' . addcslashes($word, '%_\\') . '%';
            $query->where('name', 'like', $like);
        }
    }

    protected function paginateList($query, string $pageName)
    {
        $result = (clone $query)->paginate(self::PER_PAGE, ['*'], $pageName);

        if ($result->isEmpty() && $result->currentPage() > 1) {
            $result = (clone $query)->paginate(self::PER_PAGE, ['*'], $pageName, $result->lastPage());
        }

        return $result->withQueryString();
    }

    public function storeGuest(Request $request)
    {
        if ($err = $this->detectUploadLimitError($request)) {
            return back()->withInput()->with('error', $err);
        }

        $maxKb = $this->effectiveMediaMaxKb();

        $rules = [
            'translations' => 'required|array|min:1',
            'translations.*.name' => 'nullable|string|max:255',
            'translations.*.role' => 'nullable|string|max:255',
            'translations.*.quote' => 'nullable|string',
            'translations.*.meta' => 'nullable|string|max:255',
            'country_id' => 'nullable|exists:lb_countries,id',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'media_json' => 'nullable|string',
            'media_files' => 'nullable|array',
            'media_files.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:' . $maxKb,
        ];

        $validated = $request->validate($rules, $this->validationMessages());

        $translations = $this->fillTranslations($validated['translations']);

        $hasName = false;
        foreach ($translations as $t) {
            if (!empty($t['name'])) {
                $hasName = true;
                break;
            }
        }

        if (!$hasName) {
            return back()->withInput()->withErrors(['translations' => __('At least one language must have a name.')]);
        }

        $slug = LeBistroGuest::uniqueSlug($translations[0]['name']);

        $guest = LeBistroGuest::create([
            'slug' => $slug,
            'country_id' => $validated['country_id'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        foreach ($translations as $trans) {
            if (empty($trans['name'])) {
                continue;
            }
            $guest->translations()->create([
                'locale' => $trans['locale'],
                'name' => $trans['name'],
                'role' => $trans['role'] ?? null,
                'quote' => $trans['quote'] ?? null,
                'meta' => $trans['meta'] ?? null,
            ]);
        }

        $this->saveGallery($request, $guest);

        return redirect()->route('admin.le-bistro.guests.index')->with('success', __('Guest added.'));
    }

    public function updateGuest(Request $request, LeBistroGuest $guest)
    {
        if ($err = $this->detectUploadLimitError($request)) {
            return back()->withInput()->with('error', $err);
        }

        $maxKb = $this->effectiveMediaMaxKb();

        $rules = [
            'translations' => 'required|array|min:1',
            'translations.*.name' => 'nullable|string|max:255',
            'translations.*.role' => 'nullable|string|max:255',
            'translations.*.quote' => 'nullable|string',
            'translations.*.meta' => 'nullable|string|max:255',
            'country_id' => 'nullable|exists:lb_countries,id',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'media_json' => 'nullable|string',
            'media_files' => 'nullable|array',
            'media_files.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:' . $maxKb,
        ];

        $validated = $request->validate($rules, $this->validationMessages());

        $translations = $this->fillTranslations($validated['translations']);

        $hasName = false;
        foreach ($translations as $t) {
            if (!empty($t['name'])) {
                $hasName = true;
                break;
            }
        }

        if (!$hasName) {
            return back()->withInput()->withErrors(['translations' => __('At least one language must have a name.')]);
        }

        $slug = LeBistroGuest::uniqueSlug($translations[0]['name'], $guest->id);

        $guest->update([
            'slug' => $slug,
            'country_id' => $validated['country_id'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $guest->translations()->delete();

        foreach ($translations as $trans) {
            if (empty($trans['name'])) {
                continue;
            }
            $guest->translations()->create([
                'locale' => $trans['locale'],
                'name' => $trans['name'],
                'role' => $trans['role'] ?? null,
                'quote' => $trans['quote'] ?? null,
                'meta' => $trans['meta'] ?? null,
            ]);
        }

        $guest->media()->delete();
        $this->saveGallery($request, $guest);

        return redirect()->route('admin.le-bistro.guests.index')->with('success', __('Guest updated.'));
    }

    public function destroyGuest(LeBistroGuest $guest)
    {
        if ($guest->photo && !$this->isExternalUrl($guest->photo) && File::exists(public_path($guest->photo))) {
            File::delete(public_path($guest->photo));
        }

        foreach ($guest->media as $media) {
            if (in_array($media->type, ['image', 'video']) && !$this->isExternalUrl($media->url) && File::exists(public_path($media->url))) {
                File::delete(public_path($media->url));
            }
        }

        $guest->media()->delete();
        $guest->delete();

        return redirect()->route('admin.le-bistro.guests.index')->with('success', __('Guest deleted.'));
    }

    public function storeCountry(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'flag_image' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:512',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];

        $validated = $request->validate($rules);

        $flag = $request->hasFile('flag_image') ? $this->handleFlagUpload($request) : null;

        LeBistroCountry::create([
            'name' => $validated['name'],
            'flag' => $flag,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.le-bistro.guests.index', ['tab' => 'countries'])->with('success', __('Country added.'));
    }

    public function updateCountry(Request $request, LeBistroCountry $country)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'flag_image' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:512',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];

        $validated = $request->validate($rules);

        $flag = $country->flag;
        if ($request->hasFile('flag_image')) {
            $flag = $this->handleFlagUpload($request, $country->flag);
        }

        $country->update([
            'name' => $validated['name'],
            'flag' => $flag,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.le-bistro.guests.index', ['tab' => 'countries'])->with('success', __('Country updated.'));
    }

    public function destroyCountry(LeBistroCountry $country)
    {
        if ($country->flag && !$this->isEmoji($country->flag) && File::exists(public_path($country->flag))) {
            File::delete(public_path($country->flag));
        }
        $country->delete();

        return redirect()->route('admin.le-bistro.guests.index', ['tab' => 'countries'])->with('success', __('Country deleted.'));
    }

    protected function detectUploadLimitError(Request $request): ?string
    {
        $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
        $postMax = $this->iniToBytes(ini_get('post_max_size'));

        if ($postMax > 0 && $contentLength > $postMax) {
            return __('Upload size (:size) exceeds server limit (:limit). Please reduce the files and try again.', [
                'size' => $this->formatBytes($contentLength),
                'limit' => ini_get('post_max_size'),
            ]);
        }

        if ($request->hasFile('media_files')) {
            $files = $request->file('media_files');
            $files = is_array($files) ? $files : [$files];

            foreach ($files as $file) {
                if ($file instanceof UploadedFile) {
                    $err = $file->getError();
                    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
                        return __('File ":name" is too large. Maximum allowed: :limit.', [
                            'name' => $file->getClientOriginalName(),
                            'limit' => ini_get('upload_max_filesize'),
                        ]);
                    }
                    if ($err === UPLOAD_ERR_PARTIAL) {
                        return __('File ":name" was not fully uploaded. Please try again.', [
                            'name' => $file->getClientOriginalName(),
                        ]);
                    }
                }
            }
        }

        return null;
    }

    protected function validationMessages(): array
    {
        return [
            'media_files.*.max' => __('A file is too large. Maximum allowed: :max KB.'),
            'media_files.*.mimes' => __('A file has an unsupported type. Allowed: JPG, PNG, WEBP, MP4, WEBM.'),
            'media_files.*.file' => __('A file could not be uploaded. Please try again.'),
            'media_files.*.uploaded' => __('A file could not be uploaded. Please try again.'),
        ];
    }

    protected function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return round($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }

    protected function fillTranslations(array $translations): array
    {
        $byLocale = [];

        foreach ($translations as $locale => $t) {
            if (!is_array($t)) {
                continue;
            }

            if (is_int($locale) && isset($t['locale'])) {
                $locale = $t['locale'];
            }

            if (!is_string($locale)) {
                continue;
            }

            $byLocale[$locale] = [
                'locale' => $locale,
                'name' => $t['name'] ?? '',
                'role' => $t['role'] ?? '',
                'quote' => $t['quote'] ?? '',
                'meta' => $t['meta'] ?? '',
            ];
        }

        $baseLocale = config('app.base_locale', 'en');
        $base = $byLocale[$baseLocale] ?? null;

        if (!$base || empty($base['name'])) {
            foreach ($byLocale as $t) {
                if (!empty($t['name'])) {
                    $base = $t;
                    break;
                }
            }
        }

        if (!$base || empty($base['name'])) {
            return array_values($byLocale);
        }

        foreach ($byLocale as $locale => &$t) {
            if (empty($t['name'])) {
                $t['name'] = $base['name'];
            }
            if (empty($t['role'])) {
                $t['role'] = $base['role'];
            }
            if (empty($t['quote'])) {
                $t['quote'] = $base['quote'];
            }
            if (empty($t['meta'])) {
                $t['meta'] = $base['meta'];
            }
        }
        unset($t);

        return array_values($byLocale);
    }

    protected function effectiveMediaMaxKb(): int
    {
        $appCapBytes = 100 * 1024 * 1024;

        $uploadMax = $this->iniToBytes(ini_get('upload_max_filesize'));
        $postMax = $this->iniToBytes(ini_get('post_max_size'));

        $phpLimits = array_filter([$uploadMax, $postMax], fn ($v) => $v > 0);
        $phpCapBytes = $phpLimits ? min($phpLimits) : $appCapBytes;

        $effectiveBytes = min($phpCapBytes, $appCapBytes);

        return max(1, (int) floor($effectiveBytes / 1024));
    }

    protected function iniToBytes(string|false $val): int
    {
        if ($val === false) {
            return 0;
        }
        $val = trim((string) $val);
        if ($val === '') {
            return 0;
        }

        $unit = strtolower(substr($val, -1));
        $num = (int) $val;

        return match ($unit) {
            'g' => $num * 1024 * 1024 * 1024,
            'm' => $num * 1024 * 1024,
            'k' => $num * 1024,
            default => (int) $val,
        };
    }

    protected function saveGallery(Request $request, LeBistroGuest $guest): void
    {
        $mediaItems = json_decode($request->input('media_json', '[]'), true) ?? [];

        foreach ($mediaItems as $index => $item) {
            if (!isset($item['type'])) {
                continue;
            }

            $source = $item['source'] ?? 'url';
            $url = $item['url'] ?? '';

            if ($source === 'file' && $request->hasFile("media_files.{$index}")) {
                $url = $this->storeMediaFile($request->file("media_files.{$index}"));
            }

            if (empty($url)) {
                continue;
            }

            LeBistroGuestMedia::create([
                'guest_id' => $guest->id,
                'type' => $item['type'],
                'url' => $url,
                'sort_order' => $index,
            ]);
        }
    }

    protected function storeMediaFile($file): string
    {
        $ext = $file->getClientOriginalExtension();
        $name = 'guest_' . time() . '_' . Str::random(6) . '.' . $ext;
        $path = public_path('images/le-bistro/guests');

        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $file->move($path, $name);

        return 'images/le-bistro/guests/' . $name;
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