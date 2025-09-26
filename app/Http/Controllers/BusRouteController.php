<?php
namespace App\Http\Controllers;

use App\Models\BusRoute;
use Illuminate\Http\Request;

class BusRouteController extends Controller
{
    public function index() { return BusRoute::all(); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'origin_lat'=>'required|numeric',
            'origin_lng'=>'required|numeric',
            'destination_lat'=>'required|numeric',
            'destination_lng'=>'required|numeric',
            'route_path'=>'nullable|json',
            'distance_km'=>'nullable|numeric',
            'duration_min'=>'nullable|integer',
            'estimated_cost'=>'nullable|numeric',
            'event_id'=>'nullable|exists:events,id',
            'status'=>'nullable|in:active,inactive'
        ]);

        return BusRoute::create($data);
    }

    public function show(BusRoute $busRoute){ return $busRoute; }

    public function update(Request $request, BusRoute $busRoute)
    {
        $data = $request->validate([
            'origin_lat'=>'sometimes|numeric',
            'origin_lng'=>'sometimes|numeric',
            'destination_lat'=>'sometimes|numeric',
            'destination_lng'=>'sometimes|numeric',
            'route_path'=>'nullable|json',
            'distance_km'=>'nullable|numeric',
            'duration_min'=>'nullable|integer',
            'estimated_cost'=>'nullable|numeric',
            'event_id'=>'nullable|exists:events,id',
            'status'=>'nullable|in:active,inactive'
        ]);

        $busRoute->update($data);
        return $busRoute;
    }

    public function destroy(BusRoute $busRoute)
    {
        $busRoute->delete();
        return response()->json(['message'=>'Bus route deleted']);
    }
}
