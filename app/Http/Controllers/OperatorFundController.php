<?php

namespace App\Http\Controllers;

use App\Models\OperatorFund;
use Illuminate\Http\Request;

class OperatorFundController extends Controller
{
    public function index()
    {
        return OperatorFund::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'amount' => 'required|numeric',
            'category' => 'nullable|string',
            'source' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        return OperatorFund::create($data);
    }

    public function show(OperatorFund $operatorFund)
    {
        return $operatorFund;
    }

    public function update(Request $request, OperatorFund $operatorFund)
    {
        $operatorFund->update($request->all());
        return $operatorFund;
    }

    public function destroy(OperatorFund $operatorFund)
    {
        $operatorFund->delete();
        return response()->json(['message' => 'Operator fund deleted']);
    }
}
