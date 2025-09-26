<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        return Admin::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6',
            'role' => 'nullable|in:admin,super-admin'
        ]);

        $data['password'] = Hash::make($data['password']);

        return Admin::create($data);
    }

    public function show(Admin $admin)
    {
        return $admin;
    }

    public function update(Request $request, Admin $admin)
    {
        $data = $request->validate([
            'firstname' => 'sometimes|string',
            'lastname' => 'sometimes|string',
            'email' => 'nullable|email|unique:admins,email,'.$admin->id,
            'password' => 'nullable|string|min:6',
            'role' => 'nullable|in:admin,super-admin'
        ]);

        if(isset($data['password'])){
            $data['password'] = Hash::make($data['password']);
        }

        $admin->update($data);
        return $admin;
    }

    public function destroy(Admin $admin)
    {
        $admin->delete();
        return response()->json(['message' => 'Admin deleted']);
    }
}
