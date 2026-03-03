<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WozRecord extends Model
{
    protected $fillable = [
        'property_id',
        'file_path',
        'report_date',
        'woz_amount',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'woz_amount' => 'decimal:2',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
