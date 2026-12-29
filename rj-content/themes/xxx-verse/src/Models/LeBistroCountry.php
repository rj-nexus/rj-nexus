<?php

namespace LeBistro\Models;

use Illuminate\Database\Eloquent\Model;

class LeBistroCountry extends Model
{
    protected $table = 'lb_countries';

    protected $fillable = [
        'name',
        'flag',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function guests()
    {
        return $this->hasMany(LeBistroGuest::class, 'country_id');
    }
}