<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Location extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    protected static function booted(): void
    {
        static::creating(function (Location $location) {
            if (empty($location->slug)) {
                $location->slug = Str::slug($location->name);
            }
        });

        static::updating(function (Location $location) {
            if ($location->isDirty('name')) {
                $location->slug = Str::slug($location->name);
            }
        });
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }
}
