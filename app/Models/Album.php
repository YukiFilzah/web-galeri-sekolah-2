<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $guarded = [];
    protected $casts = ['event_date' => 'date'];

    public function photos() { return $this->hasMany(Photo::class); }
    public function videos() { return $this->hasMany(Video::class); }

    public function getCoverUrlAttribute(): string
    {
        if ($this->cover) return asset('storage/' . $this->cover);
        $first = $this->photos()->first();
        return $first ? $first->url : 'https://placehold.co/600x450?text=Album';
    }
}
