<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FileMetaData extends Model
{
    protected $table = 'file_metadata';

    protected $fillable = ['disk', 'path', 'original_name', 'mime_type', 'size'];

    public function metadata()
    {
        return $this->morphOne(MetaData::class, 'valueable');
    }

    /**
     * The value exposed to the domain layer is the public URL of the file.
     */
    public function getValueAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    protected static function booted(): void
    {
        static::deleting(function (FileMetaData $model) {
            Storage::disk($model->disk)->delete($model->path);
        });
    }
}
