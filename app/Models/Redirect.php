<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    protected $table = 'rj_redirects';

    protected $fillable = [
        'from_url',
        'to_url',
        'status_code',
        'is_active',
        'hits',
        'last_hit_at',
    ];

    protected $casts = [
        'status_code' => 'integer',
        'is_active' => 'boolean',
        'hits' => 'integer',
        'last_hit_at' => 'datetime',
    ];

    public static function normalizePath(string $url): string
    {
        $url = trim($url);

        if ($url === '') {
            return '/';
        }

        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = '/' . ltrim($url, '/');
        }

        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = preg_replace('#/+#', '/', $url);

            if ($url !== '/') {
                $url = rtrim($url, '/');
            }
        }

        return $url;
    }

    public function isInternal(): bool
    {
        return !preg_match('/^https?:\/\//i', $this->to_url);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function registerHit(): void
    {
        static::where('id', $this->id)->update([
            'hits' => $this->hits + 1,
            'last_hit_at' => now(),
        ]);
    }
}