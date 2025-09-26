<?php

namespace App\Http\Controllers;

use App\Models\OperatorAction;
use Illuminate\Http\Request;

class OperatorActionController extends Controller
{
    public function index()
    {
        return OperatorAction::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'action_id' => 'required|exists:actions,id',
        ]);

        return OperatorAction::create($data);
    }

    public function show(OperatorAction $operatorAction)
    {
        return $operatorAction;
    }

    public function update(Request $request, OperatorAction $operatorAction)
    {
        $operatorAction->update($request->all());
        return $operatorAction;
    }

    public function destroy(OperatorAction $operatorAction)
    {
        $operatorAction->delete();
        return response()->json(['message' => 'Operator action deleted']);
    }
}
