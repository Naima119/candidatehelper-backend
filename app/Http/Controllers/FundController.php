<?php
namespace App\Http\Controllers;

use App\Models\Fund;
use Illuminate\Http\Request;

class FundController extends Controller
{
    public function index()
    {
        return Fund::with(['creator','updater'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'amount'=>'required|numeric',
            'source'=>'nullable|string',
            'status'=>'nullable|in:active,inactive',
            'description'=>'nullable|string',
            'created_by'=>'required|exists:users,id',
            'updated_by'=>'nullable|exists:users,id'
        ]);

        return Fund::create($data);
    }

    public function show(Fund $fund)
    {
        return $fund->load(['expenses','allocations']);
    }

    public function update(Request $request, Fund $fund)
    {
        $data = $request->validate([
            'name'=>'sometimes|string|max:255',
            'amount'=>'sometimes|numeric',
            'source'=>'nullable|string',
            'status'=>'nullable|in:active,inactive',
            'description'=>'nullable|string',
            'updated_by'=>'nullable|exists:users,id'
        ]);

        $fund->update($data);
        return $fund;
    }

    public function destroy(Fund $fund)
    {
        $fund->delete();
        return response()->json(['message'=>'Fund deleted']);
    }
}
