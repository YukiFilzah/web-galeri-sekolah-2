<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoComment extends Model
{
    protected $guarded = [];
    protected $casts = ['is_approved' => 'boolean'];

    public function photo() { return $this->belongsTo(Photo::class); }
}
