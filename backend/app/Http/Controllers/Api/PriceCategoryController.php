<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PriceCategoryResource;
use App\Models\PriceCategory;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PriceCategoryController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $categories = PriceCategory::query()
            ->with(['destinations' => fn ($q) => $q->with('priceCategory')->orderBy('name')])
            ->withCount('passes')
            ->orderBy('id')
            ->get();

        return PriceCategoryResource::collection($categories);
    }
}
