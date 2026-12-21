<?php

namespace LeBistro\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LeBistroMenuTag extends Model
{
    protected $table = 'lb_menu_tags';

    protected $fillable = ['slug', 'icon', 'icon_type', 'color', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function translations()
    {
        return $this->hasMany(LeBistroMenuTagTranslation::class, 'tag_id');
    }

    public function items()
    {
        return $this->belongsToMany(LeBistroMenuItem::class, 'lb_menu_item_tag', 'tag_id', 'item_id');
    }

    public function name(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $t = $this->translations->firstWhere('locale', $locale);
        return $t ? $t->name : ($this->translations->first()?->name ?? '');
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