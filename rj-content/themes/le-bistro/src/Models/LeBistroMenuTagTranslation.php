<?php

namespace LeBistro\Models;

use Illuminate\Database\Eloquent\Model;

class LeBistroMenuTagTranslation extends Model
{
    protected $table = 'lb_menu_tag_translations';

    protected $fillable = ['tag_id', 'locale', 'name'];

    public $timestamps = false;

    public function tag()
    {
        return $this->belongsTo(LeBistroMenuTag::class, 'tag_id');
    }
}