<?php

namespace App\Http\Controllers;

use App\Models\PollingStation;
use Illuminate\Http\Request;

class PollingStationController extends Controller
{
    public function index()
    {
        return PollingStation::with('district')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        return PollingStation::create($data);
    }

    public function show(PollingStation $pollingStation)
    {
        return $pollingStation->load('district');
    }

    public function update(Request $request, PollingStation $pollingStation)
    {
        $data = $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $pollingStation->update($data);
        return $pollingStation;
    }

    public function destroy(PollingStation $pollingStation)
    {
        $pollingStation->delete();
        return response()->noContent();
    }
}
