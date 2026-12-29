<?php

namespace LeBistro\Models;

use Illuminate\Database\Eloquent\Model;

class LeBistroMenuItemTranslation extends Model
{
    protected $table = 'lb_menu_item_translations';

    protected $fillable = ['item_id', 'locale', 'name', 'description', 'ingredients', 'allergens', 'preparation'];

    public $timestamps = false;

    public function item()
    {
        return $this->belongsTo(LeBistroMenuItem::class, 'item_id');
    }
}