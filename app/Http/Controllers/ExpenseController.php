<?php
namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        return Expense::with(['fund','category'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required|string|max:255',
            'amount'=>'required|numeric',
            'expense_date'=>'required|date',
            'fund_id'=>'nullable|exists:funds,id',
            'category_id'=>'nullable|exists:expense_categories,id',
            'status'=>'nullable|in:pending,approved,rejected',
            'notes'=>'nullable|string',
            'created_by'=>'required|exists:users,id',
            'updated_by'=>'nullable|exists:users,id'
        ]);

        return Expense::create($data);
    }

    public function show(Expense $expense)
    {
        return $expense->load(['fund','category']);
    }

    public function update(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'title'=>'sometimes|string|max:255',
            'amount'=>'sometimes|numeric',
            'expense_date'=>'sometimes|date',
            'fund_id'=>'nullable|exists:funds,id',
            'category_id'=>'nullable|exists:expense_categories,id',
            'status'=>'nullable|in:pending,approved,rejected',
            'notes'=>'nullable|string',
            'updated_by'=>'nullable|exists:users,id'
        ]);

        $expense->update($data);
        return $expense;
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return response()->json(['message'=>'Expense deleted']);
    }

    // Custom approve endpoint
    public function approve($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->update(['status'=>'approved']);
        return response()->json(['message'=>'Expense approved','expense'=>$expense]);
    }
}
