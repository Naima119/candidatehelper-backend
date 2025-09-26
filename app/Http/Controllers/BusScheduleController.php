<?php
namespace App\Http\Controllers;

use App\Models\BusSchedule;
use Illuminate\Http\Request;

class BusScheduleController extends Controller
{
    public function index() { return BusSchedule::all(); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bus_id'=>'required|exists:buses,id',
            'driver_id'=>'required|exists:bus_drivers,id',
            'route_id'=>'required|exists:bus_routes,id',
            'event_id'=>'nullable|exists:events,id',
            'departure_time'=>'required|date',
            'arrival_time'=>'required|date',
            'recurrence'=>'nullable|in:none,daily,weekly,monthly',
            'recurrence_rule'=>'nullable|json',
            'status'=>'nullable|in:scheduled,cancelled,completed',
            'notes'=>'nullable|string',
            'created_by'=>'nullable|exists:users,id',
            'updated_by'=>'nullable|exists:users,id'
        ]);

        return BusSchedule::create($data);
    }

    public function show(BusSchedule $busSchedule){ return $busSchedule; }

    public function update(Request $request, BusSchedule $busSchedule)
    {
        $data = $request->validate([
            'bus_id'=>'sometimes|exists:buses,id',
            'driver_id'=>'sometimes|exists:bus_drivers,id',
            'route_id'=>'sometimes|exists:bus_routes,id',
            'event_id'=>'nullable|exists:events,id',
            'departure_time'=>'sometimes|date',
            'arrival_time'=>'sometimes|date',
            'recurrence'=>'nullable|in:none,daily,weekly,monthly',
            'recurrence_rule'=>'nullable|json',
            'status'=>'nullable|in:scheduled,cancelled,completed',
            'notes'=>'nullable|string',
            'created_by'=>'nullable|exists:users,id',
            'updated_by'=>'nullable|exists:users,id'
        ]);

        $busSchedule->update($data);
        return $busSchedule;
    }

    public function destroy(BusSchedule $busSchedule)
    {
        $busSchedule->delete();
        return response()->json(['message'=>'Bus schedule deleted']);
    }
}
