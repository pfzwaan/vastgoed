<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = [
        'property_id',
        'category',
        'file_path',
        'original_filename',
        'mime_type',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}
