<?php

namespace LeBistro\Models;

use Illuminate\Database\Eloquent\Model;

class LeBistroGuestTranslation extends Model
{
    protected $table = 'lb_guests_translations';

    protected $fillable = [
        'guest_id',
        'locale',
        'name',
        'role',
        'quote',
        'meta',
    ];

    public function guest()
    {
        return $this->belongsTo(LeBistroGuest::class, 'guest_id');
    }
}