<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DestinationResource;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DestinationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Destination::query()
            ->with('priceCategory')
            ->withMin('passes as min_price', 'price')
            ->withMin(['passes as min_adult_price' => function ($q) {
                $q->where('age_group', 'adult')->where('travel_class', 2);
            }], 'price');

        if ($request->filled('area_type')) {
            $areaType = $request->string('area_type')->toString();
            $query->whereHas('priceCategory', fn ($q) => $q->where('area_type', $areaType));
        }

        if ($request->filled('category')) {
            $category = $request->string('category')->toString();
            $query->whereHas('priceCategory', fn ($q) => $q->where('code', $category));
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        $destinations = $query->orderBy('name')->get();

        return DestinationResource::collection($destinations);
    }

    public function show(Request $request, Destination $destination): DestinationResource
    {
        $destination->load('priceCategory');

        $allPasses = $destination->passes()->get(['age_group', 'validity_type', 'price', 'travel_class']);
        $ageGroupOrder = ['adult', 'youth', 'senior', 'twin'];
        $presentAgeGroups = $allPasses->pluck('age_group')->unique()->values()->all();
        $destination->available_age_groups = array_values(array_intersect($ageGroupOrder, $presentAgeGroups));

        $validityOrder = ['flex', 'continuous'];
        $presentValidity = $allPasses->pluck('validity_type')->unique()->values()->all();
        $destination->available_validity_types = array_values(array_intersect($validityOrder, $presentValidity));

        $destination->min_price = $allPasses->min('price');
        $destination->min_adult_price = $allPasses
            ->where('age_group', 'adult')
            ->where('travel_class', 2)
            ->min('price');

        $destination->load(['passes' => function ($q) use ($request) {
            $q->with('priceCategory');

            if ($request->filled('age_group') && $request->string('age_group')->toString() !== 'all') {
                $q->where('age_group', $request->string('age_group')->toString());
            }

            if ($request->filled('travel_class') && $request->string('travel_class')->toString() !== 'all') {
                $q->where('travel_class', (int) $request->input('travel_class'));
            }

            if ($request->filled('validity_type') && $request->string('validity_type')->toString() !== 'all') {
                $q->where('validity_type', $request->string('validity_type')->toString());
            }

            $q->orderBy('validity_type')
                ->orderBy('travel_days')
                ->orderBy('travel_class')
                ->orderBy('age_group');
        }]);

        return new DestinationResource($destination);
    }
}
