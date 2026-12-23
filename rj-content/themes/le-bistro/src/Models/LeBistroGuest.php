<?php

namespace LeBistro\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LeBistroGuest extends Model
{
    protected $table = 'lb_guests';

    protected $fillable = [
        'slug',
        'photo',
        'country_id',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'country_id' => 'integer',
    ];

    protected $displayLocale = null;

    public function setDisplayLocale(string $locale): void
    {
        $this->displayLocale = $locale;
    }

    public function translations()
    {
        return $this->hasMany(LeBistroGuestTranslation::class, 'guest_id');
    }

    public function country()
    {
        return $this->belongsTo(LeBistroCountry::class, 'country_id');
    }

    public function media()
    {
        return $this->hasMany(LeBistroGuestMedia::class, 'guest_id')->orderBy('sort_order');
    }

    public function name(string $locale = null)
    {
        $locale = $locale ?? $this->displayLocale ?? app()->getLocale();
        return $this->translations->firstWhere('locale', $locale)?->name ?? $this->translations->first()?->name ?? '';
    }

    public function role(string $locale = null)
    {
        $locale = $locale ?? $this->displayLocale ?? app()->getLocale();
        return $this->translations->firstWhere('locale', $locale)?->role ?? $this->translations->first()?->role ?? '';
    }

    public function quote(string $locale = null)
    {
        $locale = $locale ?? $this->displayLocale ?? app()->getLocale();
        return $this->translations->firstWhere('locale', $locale)?->quote ?? $this->translations->first()?->quote ?? '';
    }

    public function meta(string $locale = null)
    {
        $locale = $locale ?? $this->displayLocale ?? app()->getLocale();
        return $this->translations->firstWhere('locale', $locale)?->meta ?? $this->translations->first()?->meta ?? '';
    }

    public static function uniqueSlug(string $name, ?int $excludeId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))->exists()) {
            $slug = $original . '-' . $counter++;
        }

        return $slug;
    }
}