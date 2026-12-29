<?php

namespace LeBistro\Models;

use Illuminate\Database\Eloquent\Model;

class LeBistroGuestMedia extends Model
{
    protected $table = 'lb_guest_media';

    protected $fillable = [
        'guest_id',
        'type',
        'url',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function guest()
    {
        return $this->belongsTo(LeBistroGuest::class, 'guest_id');
    }
}