<?php
namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
    public function index()
    {
        return ExpenseCategory::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255|unique:expense_categories,name',
            'description'=>'nullable|string',
            'status'=>'nullable|in:active,inactive'
        ]);

        return ExpenseCategory::create($data);
    }

    public function show(ExpenseCategory $expenseCategory)
    {
        return $expenseCategory->load(['expenses','allocations']);
    }

    public function update(Request $request, ExpenseCategory $expenseCategory)
    {
        $data = $request->validate([
            'name'=>'sometimes|string|max:255|unique:expense_categories,name,'.$expenseCategory->id,
            'description'=>'nullable|string',
            'status'=>'nullable|in:active,inactive'
        ]);

        $expenseCategory->update($data);
        return $expenseCategory;
    }

    public function destroy(ExpenseCategory $expenseCategory)
    {
        $expenseCategory->delete();
        return response()->json(['message'=>'Expense Category deleted']);
    }
}
