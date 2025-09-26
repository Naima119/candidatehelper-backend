<?php

namespace App\Http\Controllers;

use App\Models\OperatorActivityLog;
use Illuminate\Http\Request;

class OperatorActivityLogController extends Controller
{
    public function index()
    {
        return OperatorActivityLog::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'entity_type' => 'required|string',
            'entity_id' => 'required|integer',
            'action' => 'required|string',
        ]);

        return OperatorActivityLog::create($data);
    }

    public function show(OperatorActivityLog $operatorActivityLog)
    {
        return $operatorActivityLog;
    }

    public function update(Request $request, OperatorActivityLog $operatorActivityLog)
    {
        $operatorActivityLog->update($request->all());
        return $operatorActivityLog;
    }

    public function destroy(OperatorActivityLog $operatorActivityLog)
    {
        $operatorActivityLog->delete();
        return response()->json(['message' => 'Operator activity log deleted']);
    }
}
