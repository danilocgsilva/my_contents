<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetaIcon extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'meta_name';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['meta_name', 'icon_id'];

    public function icon()
    {
        return $this->belongsTo(Icon::class);
    }
}
