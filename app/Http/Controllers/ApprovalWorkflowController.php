<?php
namespace App\Http\Controllers;

use App\Models\ApprovalWorkflow;
use Illuminate\Http\Request;

class ApprovalWorkflowController extends Controller
{
    public function index()
    {
        return ApprovalWorkflow::with('approver')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'entity_type'=>'required|string',
            'entity_id'=>'required|integer',
            'approver_id'=>'required|exists:users,id',
            'status'=>'nullable|in:pending,approved,rejected',
            'comments'=>'nullable|string'
        ]);

        return ApprovalWorkflow::create($data);
    }

    public function show(ApprovalWorkflow $approvalWorkflow)
    {
        return $approvalWorkflow->load('approver');
    }

    public function update(Request $request, ApprovalWorkflow $approvalWorkflow)
    {
        $data = $request->validate([
            'entity_type'=>'sometimes|string',
            'entity_id'=>'sometimes|integer',
            'approver_id'=>'sometimes|exists:users,id',
            'status'=>'nullable|in:pending,approved,rejected',
            'comments'=>'nullable|string'
        ]);

        $approvalWorkflow->update($data);
        return $approvalWorkflow;
    }

    public function destroy(ApprovalWorkflow $approvalWorkflow)
    {
        $approvalWorkflow->delete();
        return response()->json(['message'=>'Approval Workflow deleted']);
    }
}
