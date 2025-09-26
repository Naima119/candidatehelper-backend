<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use Illuminate\Http\Request;

class AdminActivityLogController extends Controller
{
    public function index()
    {
        return AdminActivityLog::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'admin_id' => 'required|exists:admins,id',
            'action' => 'required|string',
            'entity_type' => 'nullable|string',
            'entity_id' => 'nullable|integer',
        ]);

        return AdminActivityLog::create($data);
    }

    public function show(AdminActivityLog $adminActivityLog)
    {
        return $adminActivityLog;
    }

    public function update(Request $request, AdminActivityLog $adminActivityLog)
    {
        $adminActivityLog->update($request->all());
        return $adminActivityLog;
    }

    public function destroy(AdminActivityLog $adminActivityLog)
    {
        $adminActivityLog->delete();
        return response()->json(['message' => 'Admin activity log deleted']);
    }
}
