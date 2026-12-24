<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetaSetting extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'meta_name';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['meta_name', 'render_icon', 'is_relation'];
}
