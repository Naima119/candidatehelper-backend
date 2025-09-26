<?php
namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{
    public function index() { return Bus::all(); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'license_plate'=>'required|string|unique:buses,license_plate',
            'bus_number'=>'required|string|unique:buses,bus_number',
            'model'=>'nullable|string',
            'type'=>'nullable|string',
            'color'=>'nullable|string',
            'capacity'=>'nullable|integer',
            'cost_per_km'=>'nullable|numeric',
            'profession'=>'nullable|string',
            'status'=>'nullable|in:active,inactive'
        ]);

        return Bus::create($data);
    }

    public function show(Bus $bus){ return $bus; }

    public function update(Request $request, Bus $bus)
    {
        $data = $request->validate([
            'license_plate'=>'sometimes|string|unique:buses,license_plate,'.$bus->id,
            'bus_number'=>'sometimes|string|unique:buses,bus_number,'.$bus->id,
            'model'=>'nullable|string',
            'type'=>'nullable|string',
            'color'=>'nullable|string',
            'capacity'=>'nullable|integer',
            'cost_per_km'=>'nullable|numeric',
            'profession'=>'nullable|string',
            'status'=>'nullable|in:active,inactive'
        ]);

        $bus->update($data);
        return $bus;
    }

    public function destroy(Bus $bus)
    {
        $bus->delete();
        return response()->json(['message'=>'Bus deleted']);
    }
}
