<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    protected $fillable = [
        'price_category_id',
        'name',
        'slug',
        'iso_code',
        'description',
        'notes',
        'flag',
        'image',
    ];

    public function priceCategory(): BelongsTo
    {
        return $this->belongsTo(PriceCategory::class);
    }

    public function passes(): HasMany
    {
        return $this->hasMany(Pass::class, 'price_category_id', 'price_category_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
