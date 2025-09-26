<?php
namespace App\Http\Controllers;

use App\Models\BusDriver;
use Illuminate\Http\Request;

class BusDriverController extends Controller
{
    public function index() { return BusDriver::all(); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'firstname'=>'required|string',
            'lastname'=>'required|string',
            'birthdate'=>'nullable|date',
            'phone'=>'nullable|string',
            'salary'=>'nullable|numeric',
            'assigned_bus_id'=>'nullable|exists:buses,id',
            'status'=>'nullable|in:active,inactive'
        ]);

        return BusDriver::create($data);
    }

    public function show(BusDriver $busDriver){ return $busDriver; }

    public function update(Request $request, BusDriver $busDriver)
    {
        $data = $request->validate([
            'firstname'=>'sometimes|string',
            'lastname'=>'sometimes|string',
            'birthdate'=>'nullable|date',
            'phone'=>'nullable|string',
            'salary'=>'nullable|numeric',
            'assigned_bus_id'=>'nullable|exists:buses,id',
            'status'=>'nullable|in:active,inactive'
        ]);

        $busDriver->update($data);
        return $busDriver;
    }

    public function destroy(BusDriver $busDriver)
    {
        $busDriver->delete();
        return response()->json(['message'=>'Bus driver deleted']);
    }
}
