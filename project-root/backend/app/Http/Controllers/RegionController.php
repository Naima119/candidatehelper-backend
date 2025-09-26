<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function index()
    {
        return Region::with('districts')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:regions',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'boundary' => 'nullable|array',
        ]);

        return Region::create($data);
    }

    public function show(Region $region)
    {
        return $region->load('districts');
    }

    public function update(Request $request, Region $region)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:regions,name,' . $region->id,
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'boundary' => 'nullable|array',
        ]);

        $region->update($data);
        return $region;
    }

    public function destroy(Region $region)
    {
        $region->delete();
        return response()->noContent();
    }
}
