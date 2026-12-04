<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PassResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'price_category_id' => $this->price_category_id,
            'category_code' => $this->whenLoaded('priceCategory', fn () => $this->priceCategory->code),
            'area_type' => $this->whenLoaded('priceCategory', fn () => $this->priceCategory->area_type),
            'validity_type' => $this->validity_type,
            'travel_days' => $this->travel_days,
            'validity_months' => $this->validity_months,
            'travel_class' => $this->travel_class,
            'age_group' => $this->age_group,
            'price' => $this->price,
            'currency' => 'EUR',
        ];
    }
}
