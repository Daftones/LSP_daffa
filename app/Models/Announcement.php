<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

/**
 * @property string|null $poster_path
 * @property-read string|null $poster_url
 */
class Announcement extends Model
{
    protected $fillable = ['title', 'body', 'poster_path'];

    protected $appends = ['poster_url'];

    public function getPosterUrlAttribute(): ?string
    {
        if (!$this->poster_path) {
            return null;
        }

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk->url($this->poster_path);
    }
}
