<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetaTerm extends Model
{
    public $timestamps = false;
    protected $fillable = ['meta_name', 'value', 'icon_id'];

    public function icon()
    {
        return $this->belongsTo(Icon::class);
    }
}
