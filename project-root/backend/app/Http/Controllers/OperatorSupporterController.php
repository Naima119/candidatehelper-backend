<?php

namespace App\Http\Controllers;

use App\Models\OperatorSupporter;
use Illuminate\Http\Request;

class OperatorSupporterController extends Controller
{
    public function index()
    {
        return OperatorSupporter::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'supporter_id' => 'required|integer',
        ]);

        return OperatorSupporter::create($data);
    }

    public function show(OperatorSupporter $operatorSupporter)
    {
        return $operatorSupporter;
    }

    public function update(Request $request, OperatorSupporter $operatorSupporter)
    {
        $operatorSupporter->update($request->all());
        return $operatorSupporter;
    }

    public function destroy(OperatorSupporter $operatorSupporter)
    {
        $operatorSupporter->delete();
        return response()->json(['message' => 'Operator supporter deleted']);
    }
}
