<?php

namespace App\Http\Controllers;

use App\Models\Operator;
use Illuminate\Http\Request;

class OperatorController extends Controller
{
    public function index()
    {
        return Operator::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'email' => 'nullable|email|unique:operators,email',
            'role' => 'nullable|in:operator,supervisor,admin',
            'status' => 'nullable|in:pending,approved,rejected',
        ]);

        return Operator::create($data);
    }

    public function show(Operator $operator)
    {
        return $operator;
    }

    public function update(Request $request, Operator $operator)
    {
        $data = $request->validate([
            'firstname' => 'sometimes|string',
            'lastname' => 'sometimes|string',
            'email' => 'nullable|email|unique:operators,email,' . $operator->id,
            'role' => 'nullable|in:operator,supervisor,admin',
            'status' => 'nullable|in:pending,approved,rejected',
        ]);

        $operator->update($data);
        return $operator;
    }

    public function destroy(Operator $operator)
    {
        $operator->delete();
        return response()->json(['message' => 'Operator deleted']);
    }
}
