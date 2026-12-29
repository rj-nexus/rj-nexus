<?php

namespace LeBistro\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LeBistroMenuCategory extends Model
{
    protected $table = 'lb_menu_categories';

    protected $fillable = ['slug', 'icon', 'icon_type', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function translations()
    {
        return $this->hasMany(LeBistroMenuCategoryTranslation::class, 'category_id');
    }

    public function items()
    {
        return $this->hasMany(LeBistroMenuItem::class, 'category_id');
    }

    public function name(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $t = $this->translations->firstWhere('locale', $locale);
        return $t ? $t->name : ($this->translations->first()?->name ?? '');
    }

    public function description(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $t = $this->translations->firstWhere('locale', $locale);
        return $t?->description ?? '';
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;
        while (static::where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}