<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PriceCategory extends Model
{
    protected $fillable = [
        'code',
        'name',
        'area_type',
    ];

    public function destinations(): HasMany
    {
        return $this->hasMany(Destination::class);
    }

    public function passes(): HasMany
    {
        return $this->hasMany(Pass::class);
    }
}
