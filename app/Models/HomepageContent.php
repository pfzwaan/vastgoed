<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class HomepageContent extends Model
{
    protected $table = 'homepage_content';

    protected $guarded = ['id'];

    public static function instance(): static
    {
        return Cache::remember('homepage_content', 3600, function () {
            return static::firstOrCreate([]);
        });
    }

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('homepage_content');
        });
    }
}
