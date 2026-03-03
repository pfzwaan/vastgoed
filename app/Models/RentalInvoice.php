<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalInvoice extends Model
{
    protected $fillable = [
        'property_id',
        'file_path',
        'rent_amount',
        'service_costs',
        'extra_services',
        'energy_water',
    ];

    protected function casts(): array
    {
        return [
            'rent_amount' => 'decimal:2',
            'service_costs' => 'decimal:2',
            'extra_services' => 'decimal:2',
            'energy_water' => 'decimal:2',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
