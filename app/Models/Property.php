<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    protected $fillable = [
        'location_id',
        'street',
        'house_number',
        'postcode',
        'city',
        'property_type',
        'floors',
        'cover_photo',
        'status',
        'notes',
    ];

    protected static function booted(): void
    {
        static::creating(function (Property $property) {
            if (empty($property->unique_id)) {
                $prefix = 'PAND';
                $lastId = static::max('id') ?? 0;
                $property->unique_id = $prefix . '-' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'floors' => 'array',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function rentalContracts(): HasMany
    {
        return $this->hasMany(RentalContract::class);
    }

    public function rentalInvoices(): HasMany
    {
        return $this->hasMany(RentalInvoice::class);
    }

    public function wozRecords(): HasMany
    {
        return $this->hasMany(WozRecord::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function propertyNotes(): HasMany
    {
        return $this->hasMany(PropertyNote::class)->latest();
    }

    public function getFullAddressAttribute(): string
    {
        return "{$this->street} {$this->house_number}, {$this->postcode} {$this->city}";
    }

    public function getGoogleMapsUrlAttribute(): string
    {
        $address = urlencode($this->full_address);
        return "https://www.google.com/maps/search/?api=1&query={$address}";
    }

    public function getGoogleStreetviewEmbedUrlAttribute(): string
    {
        $address = urlencode($this->full_address);
        return "https://www.google.com/maps/embed/v1/streetview?key=FREE&location=0,0&fov=80&heading=70&pitch=0&source=outdoor&q={$address}";
    }
}
