<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $primaryKey = 'key';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public static function map(): array
    {
        try {
            return Cache::rememberForever('settings', fn () => static::query()->pluck('value', 'key')->all());
        } catch (\Throwable $e) {
            return [];
        }
    }
}
