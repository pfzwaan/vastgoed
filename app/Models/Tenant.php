<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tenant extends Model
{
    protected $fillable = [
        'property_id',
        'gender',
        'name',
        'old_address',
        'old_postcode',
        'old_city',
        'phone',
        'email',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
