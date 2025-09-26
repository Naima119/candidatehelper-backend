<?php

namespace App\Http\Controllers;

use App\Models\OperatorPhone;
use Illuminate\Http\Request;

class OperatorPhoneController extends Controller
{
    public function index()
    {
        return OperatorPhone::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'phone' => 'required|string',
            'type' => 'nullable|string'
        ]);

        return OperatorPhone::create($data);
    }

    public function show(OperatorPhone $operatorPhone)
    {
        return $operatorPhone;
    }

    public function update(Request $request, OperatorPhone $operatorPhone)
    {
        $data = $request->validate([
            'phone' => 'sometimes|string',
            'type' => 'nullable|string'
        ]);

        $operatorPhone->update($data);
        return $operatorPhone;
    }

    public function destroy(OperatorPhone $operatorPhone)
    {
        $operatorPhone->delete();
        return response()->json(['message' => 'Operator phone deleted']);
    }
}
