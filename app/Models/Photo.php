<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $guarded = [];
    protected $casts = ['taken_at' => 'date', 'allow_download' => 'boolean'];

    public function category() { return $this->belongsTo(Category::class); }
    public function album() { return $this->belongsTo(Album::class); }
    public function likes() { return $this->hasMany(PhotoLike::class); }
    public function comments() { return $this->hasMany(PhotoComment::class); }
    public function approvedComments() { return $this->hasMany(PhotoComment::class)->where('is_approved', true); }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->image);
    }
}
