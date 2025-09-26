<?php

namespace App\Http\Controllers;

use App\Models\OperatorTask;
use Illuminate\Http\Request;

class OperatorTaskController extends Controller
{
    public function index()
    {
        return OperatorTask::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'task_id' => 'required|integer',
            'status' => 'nullable|string'
        ]);

        return OperatorTask::create($data);
    }

    public function show(OperatorTask $operatorTask)
    {
        return $operatorTask;
    }

    public function update(Request $request, OperatorTask $operatorTask)
    {
        $data = $request->validate([
            'status' => 'sometimes|string'
        ]);

        $operatorTask->update($data);
        return $operatorTask;
    }

    public function destroy(OperatorTask $operatorTask)
    {
        $operatorTask->delete();
        return response()->json(['message' => 'Operator task deleted']);
    }
}
