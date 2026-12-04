<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PassResource;
use App\Models\Destination;
use App\Models\Pass;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PassController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Pass::query()->with('priceCategory');

        if ($request->filled('destination')) {
            $slug = $request->string('destination')->toString();
            $destination = Destination::where('slug', $slug)->firstOrFail();
            $query->where('price_category_id', $destination->price_category_id);
        }

        if ($request->filled('area_type')) {
            $areaType = $request->string('area_type')->toString();
            $query->whereHas('priceCategory', fn ($q) => $q->where('area_type', $areaType));
        }

        if ($request->filled('category')) {
            $category = $request->string('category')->toString();
            $query->whereHas('priceCategory', fn ($q) => $q->where('code', $category));
        }

        if ($request->filled('validity_type') && $request->string('validity_type')->toString() !== 'all') {
            $query->where('validity_type', $request->string('validity_type')->toString());
        }

        if ($request->filled('age_group') && $request->string('age_group')->toString() !== 'all') {
            $query->where('age_group', $request->string('age_group')->toString());
        }

        if ($request->filled('travel_class') && $request->string('travel_class')->toString() !== 'all') {
            $query->where('travel_class', (int) $request->input('travel_class'));
        }

        $passes = $query
            ->orderBy('price_category_id')
            ->orderBy('validity_type')
            ->orderBy('travel_days')
            ->orderBy('travel_class')
            ->orderBy('age_group')
            ->get();

        return PassResource::collection($passes);
    }

    public function show(Pass $pass): PassResource
    {
        $pass->load('priceCategory');

        return new PassResource($pass);
    }
}
