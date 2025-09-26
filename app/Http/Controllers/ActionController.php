<?php

namespace App\Http\Controllers;

use App\Models\Action;
use Illuminate\Http\Request;

class ActionController extends Controller
{
    public function index()
    {
        return Action::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:actions,name',
            'description' => 'nullable|string',
        ]);

        return Action::create($data);
    }

    public function show(Action $action)
    {
        return $action;
    }

    public function update(Request $request, Action $action)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|unique:actions,name,' . $action->id,
            'description' => 'nullable|string',
        ]);

        $action->update($data);
        return $action;
    }

    public function destroy(Action $action)
    {
        $action->delete();
        return response()->json(['message' => 'Action deleted']);
    }
}
