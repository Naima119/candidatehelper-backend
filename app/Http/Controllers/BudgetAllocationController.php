<?php
namespace App\Http\Controllers;

use App\Models\BudgetAllocation;
use Illuminate\Http\Request;

class BudgetAllocationController extends Controller
{
    public function index()
    {
        return BudgetAllocation::with(['fund','category'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fund_id'=>'required|exists:funds,id',
            'category_id'=>'nullable|exists:expense_categories,id',
            'allocated_amount'=>'required|numeric',
            'used_amount'=>'nullable|numeric',
            'status'=>'nullable|in:active,closed'
        ]);

        return BudgetAllocation::create($data);
    }

    public function show(BudgetAllocation $budgetAllocation)
    {
        return $budgetAllocation->load(['fund','category']);
    }

    public function update(Request $request, BudgetAllocation $budgetAllocation)
    {
        $data = $request->validate([
            'fund_id'=>'sometimes|exists:funds,id',
            'category_id'=>'nullable|exists:expense_categories,id',
            'allocated_amount'=>'sometimes|numeric',
            'used_amount'=>'sometimes|numeric',
            'status'=>'nullable|in:active,closed'
        ]);

        $budgetAllocation->update($data);
        return $budgetAllocation;
    }

    public function destroy(BudgetAllocation $budgetAllocation)
    {
        $budgetAllocation->delete();
        return response()->json(['message'=>'Budget Allocation deleted']);
    }
}
