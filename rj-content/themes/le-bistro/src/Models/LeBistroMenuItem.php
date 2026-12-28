<?php

namespace LeBistro\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LeBistroMenuItem extends Model
{
    protected $table = 'lb_menu_items';

    protected $fillable = [
        'category_id', 'slug', 'image', 'price', 'old_price',
        'calories', 'weight', 'ingredients', 'allergens', 'preparation',
        'is_available', 'is_featured', 'is_recommended', 'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'calories' => 'integer',
        'weight' => 'integer',
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
        'is_recommended' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(LeBistroMenuCategory::class, 'category_id');
    }

    public function translations()
    {
        return $this->hasMany(LeBistroMenuItemTranslation::class, 'item_id');
    }

    public function tags()
    {
        return $this->belongsToMany(LeBistroMenuTag::class, 'lb_menu_item_tag', 'item_id', 'tag_id');
    }

    public function scopeRecommended($query)
    {
        return $query->where('is_recommended', true);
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

    public function ingredients(?string $locale = null): string
    {
        return $this->translatedField('ingredients', $locale);
    }

    public function allergens(?string $locale = null): string
    {
        return $this->translatedField('allergens', $locale);
    }

    public function preparation(?string $locale = null): string
    {
        return $this->translatedField('preparation', $locale);
    }

    protected function translatedField(string $field, ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $base = config('app.base_locale', config('app.locale', 'en'));

        $t = $this->translations->firstWhere('locale', $locale);
        if ($t && !empty($t->{$field})) {
            return (string) $t->{$field};
        }

        if ($locale !== $base) {
            $baseT = $this->translations->firstWhere('locale', $base);
            if ($baseT && !empty($baseT->{$field})) {
                return (string) $baseT->{$field};
            }
        }

        return (string) ($this->attributes[$field] ?? '');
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