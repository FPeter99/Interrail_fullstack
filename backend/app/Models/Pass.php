<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pass extends Model
{
    protected $fillable = [
        'price_category_id',
        'validity_type',
        'travel_days',
        'validity_months',
        'travel_class',
        'age_group',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'travel_days' => 'integer',
            'validity_months' => 'integer',
            'travel_class' => 'integer',
            'price' => 'integer',
        ];
    }

    public function priceCategory(): BelongsTo
    {
        return $this->belongsTo(PriceCategory::class);
    }

    public function destinations(): HasMany
    {
        return $this->hasMany(Destination::class, 'price_category_id', 'price_category_id');
    }
}
