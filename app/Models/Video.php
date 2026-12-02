<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $guarded = [];

    public function category() { return $this->belongsTo(Category::class); }
    public function album() { return $this->belongsTo(Album::class); }

    public function getYoutubeIdAttribute(): ?string
    {
        preg_match('~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', $this->youtube_url, $m);
        return $m[1] ?? null;
    }
}
