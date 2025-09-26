<?php

namespace App\Http\Controllers;

use App\Models\OperatorEvent;
use Illuminate\Http\Request;

class OperatorEventController extends Controller
{
    public function index()
    {
        return OperatorEvent::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'event_id' => 'required|integer',
            'role' => 'nullable|string',
        ]);

        return OperatorEvent::create($data);
    }

    public function show(OperatorEvent $operatorEvent)
    {
        return $operatorEvent;
    }

    public function update(Request $request, OperatorEvent $operatorEvent)
    {
        $operatorEvent->update($request->all());
        return $operatorEvent;
    }

    public function destroy(OperatorEvent $operatorEvent)
    {
        $operatorEvent->delete();
        return response()->json(['message' => 'Operator event deleted']);
    }
}
