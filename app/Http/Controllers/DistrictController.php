<?php

namespace App\Http\Controllers;

use App\Models\District;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    public function index()
    {
        return District::with(['region', 'pollingStations'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'region_id' => 'required|exists:regions,id',
            'name' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'boundary' => 'nullable|array',
        ]);

        return District::create($data);
    }

    public function show(District $district)
    {
        return $district->load(['region', 'pollingStations']);
    }

    public function update(Request $request, District $district)
    {
        $data = $request->validate([
            'region_id' => 'required|exists:regions,id',
            'name' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'boundary' => 'nullable|array',
        ]);

        $district->update($data);
        return $district;
    }

    public function destroy(District $district)
    {
        $district->delete();
        return response()->noContent();
    }
}
