<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PriceCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'area_type' => $this->area_type,
            'destinations' => DestinationResource::collection($this->whenLoaded('destinations')),
            'passes_count' => $this->whenCounted('passes'),
        ];
    }
}
