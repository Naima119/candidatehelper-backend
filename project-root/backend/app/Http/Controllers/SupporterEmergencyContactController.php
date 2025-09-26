<?php

namespace App\Http\Controllers;

use App\Models\SupporterEmergencyContact;
use Illuminate\Http\Request;

class SupporterEmergencyContactController extends Controller
{
    public function index()
    {
        return SupporterEmergencyContact::with('supporter')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supporter_id' => 'required|exists:supporters,id',
            'name' => 'required|string',
            'relation' => 'nullable|string',
            'phone_number' => 'required|string',
        ]);

        return SupporterEmergencyContact::create($data);
    }

    public function show(SupporterEmergencyContact $supporterEmergencyContact)
    {
        return $supporterEmergencyContact->load('supporter');
    }

    public function update(Request $request, SupporterEmergencyContact $supporterEmergencyContact)
    {
        $data = $request->validate([
            'supporter_id' => 'required|exists:supporters,id',
            'name' => 'required|string',
            'relation' => 'nullable|string',
            'phone_number' => 'required|string',
        ]);

        $supporterEmergencyContact->update($data);
        return $supporterEmergencyContact;
    }

    public function destroy(SupporterEmergencyContact $supporterEmergencyContact)
    {
        $supporterEmergencyContact->delete();
        return response()->noContent();
    }
}
