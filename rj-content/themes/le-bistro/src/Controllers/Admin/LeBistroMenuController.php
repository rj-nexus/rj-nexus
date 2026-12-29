<?php

namespace LeBistro\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use LeBistro\Models\LeBistroMenuCategory;
use LeBistro\Models\LeBistroMenuItem;
use LeBistro\Models\LeBistroMenuTag;

class LeBistroMenuController extends Controller
{
    protected const PER_PAGE = 20;

    protected function getLocales(): array
    {
        return function_exists('rj_frontend_locales') ? rj_frontend_locales() : [app()->getLocale()];
    }

    protected function handleIconUpload(Request $request, $currentIcon = null): ?string
    {
        if (!$request->hasFile('icon')) {
            return $currentIcon;
        }

        $file = $request->file('icon');
        $ext = $file->getClientOriginalExtension();
        $name = 'icon_' . time() . '.' . $ext;
        $path = public_path('images/le-bistro/icons');

        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $file->move($path, $name);

        if ($currentIcon && File::exists(public_path($currentIcon))) {
            File::delete(public_path($currentIcon));
        }

        return 'images/le-bistro/icons/' . $name;
    }

    protected function handleImageUpload(Request $request, $currentImage = null): ?string
    {
        if (!$request->hasFile('image')) {
            return $currentImage;
        }

        $file = $request->file('image');
        $ext = $file->getClientOriginalExtension();
        $name = 'item_' . time() . '.' . $ext;
        $path = public_path('images/le-bistro/items');

        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $file->move($path, $name);

        if ($currentImage && File::exists(public_path($currentImage))) {
            File::delete(public_path($currentImage));
        }

        return 'images/le-bistro/items/' . $name;
    }

    protected function applySearch($query, string $q, array $columns, bool $withCategory = false)
    {
        $words = preg_split('/\s+/u', $q, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        foreach ($words as $word) {
            $like = '%' . addcslashes($word, '%_\\') . '%';

            $query->where(function ($w) use ($like, $columns, $withCategory) {
                $w->where('slug', 'like', $like)
                    ->orWhereHas('translations', function ($t) use ($like, $columns) {
                        $t->where(function ($x) use ($like, $columns) {
                            foreach ($columns as $column) {
                                $x->orWhere($column, 'like', $like);
                            }
                        });
                    });

                if ($withCategory) {
                    $w->orWhereHas('category.translations', function ($t) use ($like) {
                        $t->where('name', 'like', $like);
                    });
                }
            });
        }

        return $query;
    }

    protected function paginateList($query, string $pageName)
    {
        $result = (clone $query)->paginate(self::PER_PAGE, ['*'], $pageName);

        if ($result->isEmpty() && $result->currentPage() > 1) {
            $result = (clone $query)->paginate(self::PER_PAGE, ['*'], $pageName, $result->lastPage());
        }

        return $result->withQueryString();
    }

    public function menu(Request $request)
    {
        $stats = [
            'items' => LeBistroMenuItem::count(),
            'categories' => LeBistroMenuCategory::count(),
            'tags' => LeBistroMenuTag::count(),
            'available' => LeBistroMenuItem::where('is_available', true)->count(),
            'featured' => LeBistroMenuItem::where('is_featured', true)->count(),
        ];

        $tab = (string) $request->query('tab', 'items');
        if (!in_array($tab, ['items', 'categories', 'tags'], true)) {
            $tab = 'items';
        }

        $q = trim((string) $request->query('q', ''));

        $itemsQuery = $this->applySearch(
            LeBistroMenuItem::with(['category', 'translations']),
            $q,
            ['name', 'description', 'ingredients', 'allergens'],
            true
        )->orderByDesc('created_at')->orderByDesc('id');

        $catQuery = $this->applySearch(
            LeBistroMenuCategory::with(['translations', 'items']),
            $q,
            ['name', 'description']
        )->orderBy('sort_order')->orderBy('id');

        $tagQuery = $this->applySearch(
            LeBistroMenuTag::with(['translations', 'items']),
            $q,
            ['name']
        )->orderByDesc('created_at')->orderByDesc('id');

        $items = $this->paginateList($itemsQuery, 'items_page');
        $categories = $this->paginateList($catQuery, 'cat_page');
        $tags = $this->paginateList($tagQuery, 'tag_page');

        return view('le-bistro::admin.menu.dashboard', compact('stats', 'items', 'categories', 'tags', 'q', 'tab'));
    }

    public function createItem()
    {
        $categories = LeBistroMenuCategory::where('is_active', true)->orderBy('sort_order')->get();
        $tags = LeBistroMenuTag::where('is_active', true)->orderBy('created_at')->get();
        $locales = $this->getLocales();

        return view('le-bistro::admin.menu.items.create', compact('categories', 'tags', 'locales'));
    }

    public function storeItem(Request $request)
    {
        $locales = $this->getLocales();

        $rules = [
            'category_id' => 'nullable|exists:lb_menu_categories,id',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'calories' => 'nullable|integer|min:0',
            'weight' => 'nullable|integer|min:0',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'is_recommended' => 'boolean',
            'sort_order' => 'integer',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:lb_menu_tags,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];

        foreach ($locales as $locale) {
            $rules["translations.{$locale}.name"] = 'nullable|string|max:255';
            $rules["translations.{$locale}.description"] = 'nullable|string';
            $rules["translations.{$locale}.ingredients"] = 'nullable|string';
            $rules["translations.{$locale}.allergens"] = 'nullable|string';
            $rules["translations.{$locale}.preparation"] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        $baseName = null;
        $baseData = ['description' => null, 'ingredients' => null, 'allergens' => null, 'preparation' => null];
        foreach ($locales as $locale) {
            if (!empty($validated['translations'][$locale]['name'])) {
                $baseName = $validated['translations'][$locale]['name'];
                $baseData['description'] = $validated['translations'][$locale]['description'] ?? null;
                $baseData['ingredients'] = $validated['translations'][$locale]['ingredients'] ?? null;
                $baseData['allergens'] = $validated['translations'][$locale]['allergens'] ?? null;
                $baseData['preparation'] = $validated['translations'][$locale]['preparation'] ?? null;
                break;
            }
        }

        if (!$baseName) {
            return back()->withErrors(['translations' => 'At least one language name is required.'])->withInput();
        }

        $slug = LeBistroMenuItem::uniqueSlug($baseName);

        $item = LeBistroMenuItem::create([
            'category_id' => $validated['category_id'] ?? null,
            'slug' => $slug,
            'price' => $validated['price'],
            'old_price' => $validated['old_price'] ?? null,
            'calories' => $validated['calories'] ?? null,
            'weight' => $validated['weight'] ?? null,
            'is_available' => $request->boolean('is_available', true),
            'is_featured' => $request->boolean('is_featured', false),
            'is_recommended' => $request->boolean('is_recommended', false),
            'sort_order' => $validated['sort_order'] ?? 0,
            'image' => $this->handleImageUpload($request),
        ]);

        foreach ($locales as $locale) {
            $data = $validated['translations'][$locale] ?? [];

            $item->translations()->create([
                'locale' => $locale,
                'name' => !empty($data['name']) ? $data['name'] : $baseName,
                'description' => !empty($data['description']) ? $data['description'] : $baseData['description'],
                'ingredients' => !empty($data['ingredients']) ? $data['ingredients'] : $baseData['ingredients'],
                'allergens' => !empty($data['allergens']) ? $data['allergens'] : $baseData['allergens'],
                'preparation' => !empty($data['preparation']) ? $data['preparation'] : $baseData['preparation'],
            ]);
        }

        if (!empty($validated['tags'])) {
            $item->tags()->sync($validated['tags']);
        }

        return redirect()->route('admin.le-bistro.menu')->with('success', __('Menu item created.'));
    }

    public function editItem(LeBistroMenuItem $item)
    {
        $item->load(['category', 'tags', 'translations']);
        $categories = LeBistroMenuCategory::where('is_active', true)->orderBy('sort_order')->get();
        $tags = LeBistroMenuTag::where('is_active', true)->orderBy('created_at')->get();
        $locales = $this->getLocales();

        return view('le-bistro::admin.menu.items.edit', compact('item', 'categories', 'tags', 'locales'));
    }

    public function updateItem(Request $request, LeBistroMenuItem $item)
    {
        $locales = $this->getLocales();

        $rules = [
            'category_id' => 'nullable|exists:lb_menu_categories,id',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'calories' => 'nullable|integer|min:0',
            'weight' => 'nullable|integer|min:0',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'is_recommended' => 'boolean',
            'sort_order' => 'integer',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:lb_menu_tags,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];

        foreach ($locales as $locale) {
            $rules["translations.{$locale}.name"] = 'nullable|string|max:255';
            $rules["translations.{$locale}.description"] = 'nullable|string';
            $rules["translations.{$locale}.ingredients"] = 'nullable|string';
            $rules["translations.{$locale}.allergens"] = 'nullable|string';
            $rules["translations.{$locale}.preparation"] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        $baseName = null;
        $baseData = ['description' => null, 'ingredients' => null, 'allergens' => null, 'preparation' => null];
        foreach ($locales as $locale) {
            if (!empty($validated['translations'][$locale]['name'])) {
                $baseName = $validated['translations'][$locale]['name'];
                $baseData['description'] = $validated['translations'][$locale]['description'] ?? null;
                $baseData['ingredients'] = $validated['translations'][$locale]['ingredients'] ?? null;
                $baseData['allergens'] = $validated['translations'][$locale]['allergens'] ?? null;
                $baseData['preparation'] = $validated['translations'][$locale]['preparation'] ?? null;
                break;
            }
        }

        if (!$baseName) {
            $baseName = $item->name();
            $baseData['description'] = $item->description() ?: null;
            $baseData['ingredients'] = $item->ingredients() ?: null;
            $baseData['allergens'] = $item->allergens() ?: null;
            $baseData['preparation'] = $item->preparation() ?: null;
        }

        $slug = LeBistroMenuItem::uniqueSlug($baseName, $item->id);

        $item->update([
            'category_id' => $validated['category_id'] ?? null,
            'slug' => $slug,
            'price' => $validated['price'],
            'old_price' => $validated['old_price'] ?? null,
            'calories' => $validated['calories'] ?? null,
            'weight' => $validated['weight'] ?? null,
            'is_available' => $request->boolean('is_available', true),
            'is_featured' => $request->boolean('is_featured', false),
            'is_recommended' => $request->boolean('is_recommended', false),
            'sort_order' => $validated['sort_order'] ?? 0,
            'image' => $this->handleImageUpload($request, $item->image),
        ]);

        foreach ($locales as $locale) {
            $data = $validated['translations'][$locale] ?? [];

            $item->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'name' => !empty($data['name']) ? $data['name'] : $baseName,
                    'description' => !empty($data['description']) ? $data['description'] : $baseData['description'],
                    'ingredients' => !empty($data['ingredients']) ? $data['ingredients'] : $baseData['ingredients'],
                    'allergens' => !empty($data['allergens']) ? $data['allergens'] : $baseData['allergens'],
                    'preparation' => !empty($data['preparation']) ? $data['preparation'] : $baseData['preparation'],
                ]
            );
        }

        $item->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('admin.le-bistro.menu')->with('success', __('Menu item updated.'));
    }

    public function destroyItem(LeBistroMenuItem $item)
    {
        if ($item->image && File::exists(public_path($item->image))) {
            File::delete(public_path($item->image));
        }
        $item->delete();

        return back()->with('success', __('Menu item deleted.'));
    }

    public function createCategory()
    {
        $locales = $this->getLocales();

        return view('le-bistro::admin.menu.categories.create', compact('locales'));
    }

    public function storeCategory(Request $request)
    {
        $locales = $this->getLocales();

        $rules = [
            'icon' => 'nullable|image|mimes:svg,png,jpg,jpeg,webp|max:1024',
            'icon_type' => 'in:svg,png,webp',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];

        foreach ($locales as $locale) {
            $rules["translations.{$locale}.name"] = 'nullable|string|max:255';
            $rules["translations.{$locale}.description"] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        $baseName = null;
        $baseDesc = null;
        foreach ($locales as $locale) {
            if (!empty($validated['translations'][$locale]['name'])) {
                $baseName = $validated['translations'][$locale]['name'];
                $baseDesc = $validated['translations'][$locale]['description'] ?? null;
                break;
            }
        }

        if (!$baseName) {
            return back()->withErrors(['translations' => 'At least one language name is required.'])->withInput();
        }

        $slug = LeBistroMenuCategory::uniqueSlug($baseName);

        $category = LeBistroMenuCategory::create([
            'slug' => $slug,
            'icon' => $this->handleIconUpload($request),
            'icon_type' => $validated['icon_type'] ?? 'svg',
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        foreach ($locales as $locale) {
            $name = $validated['translations'][$locale]['name'] ?? null;
            $desc = $validated['translations'][$locale]['description'] ?? null;

            $category->translations()->create([
                'locale' => $locale,
                'name' => $name ?: $baseName,
                'description' => $desc ?: $baseDesc,
            ]);
        }

        return redirect()->route('admin.le-bistro.menu', ['tab' => 'categories'])->with('success', __('Category created.'));
    }

    public function editCategory(LeBistroMenuCategory $category)
    {
        $category->load('translations');
        $locales = $this->getLocales();

        return view('le-bistro::admin.menu.categories.edit', compact('category', 'locales'));
    }

    public function updateCategory(Request $request, LeBistroMenuCategory $category)
    {
        $locales = $this->getLocales();

        $rules = [
            'icon' => 'nullable|image|mimes:svg,png,jpg,jpeg,webp|max:1024',
            'icon_type' => 'in:svg,png,webp',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];

        foreach ($locales as $locale) {
            $rules["translations.{$locale}.name"] = 'nullable|string|max:255';
            $rules["translations.{$locale}.description"] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        $baseName = null;
        $baseDesc = null;
        foreach ($locales as $locale) {
            if (!empty($validated['translations'][$locale]['name'])) {
                $baseName = $validated['translations'][$locale]['name'];
                $baseDesc = $validated['translations'][$locale]['description'] ?? null;
                break;
            }
        }

        if (!$baseName) {
            $baseName = $category->name();
            $baseDesc = $category->description();
        }

        $slug = LeBistroMenuCategory::uniqueSlug($baseName, $category->id);

        $category->update([
            'slug' => $slug,
            'icon' => $this->handleIconUpload($request, $category->icon),
            'icon_type' => $validated['icon_type'] ?? 'svg',
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        foreach ($locales as $locale) {
            $name = $validated['translations'][$locale]['name'] ?? null;
            $desc = $validated['translations'][$locale]['description'] ?? null;

            $category->translations()->updateOrCreate(
                ['locale' => $locale],
                ['name' => $name ?: $baseName, 'description' => $desc ?: $baseDesc]
            );
        }

        return redirect()->route('admin.le-bistro.menu', ['tab' => 'categories'])->with('success', __('Category updated.'));
    }

    public function destroyCategory(LeBistroMenuCategory $category)
    {
        if ($category->icon && File::exists(public_path($category->icon))) {
            File::delete(public_path($category->icon));
        }
        $category->delete();

        return back()->with('success', __('Category deleted.'));
    }

    public function indexTags(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $status = (string) $request->query('status', 'all');
        if (!in_array($status, ['all', 'active', 'inactive'], true)) {
            $status = 'all';
        }

        $query = LeBistroMenuTag::with(['translations', 'items']);

        if ($q !== '') {
            $this->applySearch($query, $q, ['name']);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $query->orderByDesc('created_at')->orderByDesc('id');

        $tags = $this->paginateList($query, 'page');

        $total = LeBistroMenuTag::count();
        $active = LeBistroMenuTag::where('is_active', true)->count();
        $counts = ['all' => $total, 'active' => $active, 'inactive' => $total - $active];

        $editTag = $request->filled('edit')
            ? LeBistroMenuTag::with('translations')->find((int) $request->query('edit'))
            : null;

        $openCreate = $request->boolean('create');
        $locales = $this->getLocales();

        return view('le-bistro::admin.menu.tags.index', compact('tags', 'locales', 'q', 'status', 'counts', 'editTag', 'openCreate'));
    }

    public function storeTag(Request $request)
    {
        $locales = $this->getLocales();

        $rules = [
            'icon' => 'nullable|image|mimes:svg,png,jpg,jpeg,webp|max:1024',
            'icon_type' => 'in:svg,png,webp',
            'color' => 'required|string|max:7|regex:/^#[0-9a-fA-F]{6}$/',
            'is_active' => 'boolean',
        ];

        foreach ($locales as $locale) {
            $rules["translations.{$locale}.name"] = 'nullable|string|max:255';
        }

        $validated = $request->validate($rules);

        $baseName = null;
        foreach ($locales as $locale) {
            if (!empty($validated['translations'][$locale]['name'])) {
                $baseName = $validated['translations'][$locale]['name'];
                break;
            }
        }

        if (!$baseName) {
            return back()->withErrors(['translations' => 'At least one language name is required.'])->withInput();
        }

        $slug = LeBistroMenuTag::uniqueSlug($baseName);

        $tag = LeBistroMenuTag::create([
            'slug' => $slug,
            'icon' => $this->handleIconUpload($request),
            'icon_type' => $validated['icon_type'] ?? 'svg',
            'color' => $validated['color'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        foreach ($locales as $locale) {
            $name = $validated['translations'][$locale]['name'] ?? null;

            $tag->translations()->create([
                'locale' => $locale,
                'name' => $name ?: $baseName,
            ]);
        }

        return redirect()->route('admin.le-bistro.tags.index')->with('success', __('Tag created.'));
    }

    public function updateTag(Request $request, LeBistroMenuTag $tag)
    {
        $locales = $this->getLocales();

        $rules = [
            'icon' => 'nullable|image|mimes:svg,png,jpg,jpeg,webp|max:1024',
            'icon_type' => 'in:svg,png,webp',
            'color' => 'required|string|max:7|regex:/^#[0-9a-fA-F]{6}$/',
            'is_active' => 'boolean',
        ];

        foreach ($locales as $locale) {
            $rules["translations.{$locale}.name"] = 'nullable|string|max:255';
        }

        $validated = $request->validate($rules);

        $baseName = null;
        foreach ($locales as $locale) {
            if (!empty($validated['translations'][$locale]['name'])) {
                $baseName = $validated['translations'][$locale]['name'];
                break;
            }
        }

        if (!$baseName) {
            $baseName = $tag->name();
        }

        $slug = LeBistroMenuTag::uniqueSlug($baseName, $tag->id);

        $tag->update([
            'slug' => $slug,
            'icon' => $this->handleIconUpload($request, $tag->icon),
            'icon_type' => $validated['icon_type'] ?? 'svg',
            'color' => $validated['color'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        foreach ($locales as $locale) {
            $name = $validated['translations'][$locale]['name'] ?? null;

            $tag->translations()->updateOrCreate(
                ['locale' => $locale],
                ['name' => $name ?: $baseName]
            );
        }

        return redirect()->route('admin.le-bistro.tags.index')->with('success', __('Tag updated.'));
    }

    public function destroyTag(LeBistroMenuTag $tag)
    {
        if ($tag->icon && File::exists(public_path($tag->icon))) {
            File::delete(public_path($tag->icon));
        }
        $tag->delete();

        return back()->with('success', __('Tag deleted.'));
    }

    public function publicMenu($locale = null)
    {
        if ($locale) {
            app()->setLocale($locale);
        }

        $categories = LeBistroMenuCategory::with([
                'translations',
                'items' => function ($q) {
                    $q->where('is_available', true)
                      ->orderBy('sort_order')
                      ->orderByDesc('created_at')
                      ->with(['translations', 'tags.translations']);
                },
            ])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('le-bistro::templates.menu', compact('categories'));
    }

    public function publicMenuDetail(LeBistroMenuItem $item, $locale = null)
    {
        if ($locale) {
            app()->setLocale($locale);
        }

        abort_unless($item->is_available, 404);

        $item->load(['category.translations', 'tags.translations', 'translations']);

        $relatedItems = LeBistroMenuItem::where('category_id', $item->category_id)
            ->where('id', '!=', $item->id)
            ->where('is_available', true)
            ->with(['translations', 'tags.translations'])
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        return view('le-bistro::public.menu-detail', compact('item', 'relatedItems'));
    }
}