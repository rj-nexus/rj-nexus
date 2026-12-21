<?php

namespace LeBistro\Models;

use Illuminate\Database\Eloquent\Model;

class LeBistroMenuCategoryTranslation extends Model
{
    protected $table = 'lb_menu_category_translations';

    protected $fillable = ['category_id', 'locale', 'name', 'description'];

    public $timestamps = false;

    public function category()
    {
        return $this->belongsTo(LeBistroMenuCategory::class, 'category_id');
    }
}