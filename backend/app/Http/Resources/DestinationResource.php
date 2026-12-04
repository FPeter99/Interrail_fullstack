<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DestinationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'iso_code' => $this->iso_code,
            'area_type' => $this->priceCategory?->area_type,
            'category' => $this->whenLoaded('priceCategory', fn () => [
                'id' => $this->priceCategory->id,
                'code' => $this->priceCategory->code,
                'name' => $this->priceCategory->name,
                'area_type' => $this->priceCategory->area_type,
            ]),
            'description' => $this->description,
            'notes' => $this->notes,
            'flag' => url($this->flag),
            'image' => url($this->image),
            'min_price' => $this->min_price !== null ? (int) $this->min_price : null,
            'min_adult_price' => $this->min_adult_price !== null ? (int) $this->min_adult_price : null,
            'available_age_groups' => $this->when(
                isset($this->available_age_groups),
                fn () => $this->available_age_groups
            ),
            'available_validity_types' => $this->when(
                isset($this->available_validity_types),
                fn () => $this->available_validity_types
            ),
            'passes' => PassResource::collection($this->whenLoaded('passes')),
        ];
    }
}
