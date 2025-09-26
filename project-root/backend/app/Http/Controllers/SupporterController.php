<?php

namespace App\Http\Controllers;

use App\Models\Supporter;
use Illuminate\Http\Request;

class SupporterController extends Controller
{
    public function index()
    {
        return Supporter::with(['region', 'district', 'pollingStation', 'phones', 'emergencyContacts'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'firstname' => 'required|string',
            'middlename' => 'nullable|string',
            'lastname' => 'required|string',
            'fourthname' => 'nullable|string',
            'birthdate' => 'nullable|date',
            'gender' => 'required|in:m,f,other',
            'language' => 'nullable|string',
            'special_needs' => 'nullable|string',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'voter_id' => 'nullable|string',
            'photo_verification' => 'nullable|string',
            'fav_party' => 'nullable|string',
            'status' => 'in:pending,approved,rejected',
            'pollingstation_id' => 'nullable|exists:polling_stations,id',
            'district_id' => 'nullable|exists:districts,id',
            'region_id' => 'nullable|exists:regions,id',
            'created_by' => 'nullable|exists:users,id',
            'updated_by' => 'nullable|exists:users,id',
        ]);

        return Supporter::create($data);
    }

    public function show(Supporter $supporter)
    {
        return $supporter->load(['region', 'district', 'pollingStation', 'phones', 'emergencyContacts']);
    }

    public function update(Request $request, Supporter $supporter)
    {
        $data = $request->validate([
            'firstname' => 'required|string',
            'middlename' => 'nullable|string',
            'lastname' => 'required|string',
            'fourthname' => 'nullable|string',
            'birthdate' => 'nullable|date',
            'gender' => 'required|in:m,f,other',
            'language' => 'nullable|string',
            'special_needs' => 'nullable|string',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'voter_id' => 'nullable|string',
            'photo_verification' => 'nullable|string',
            'fav_party' => 'nullable|string',
            'status' => 'in:pending,approved,rejected',
            'pollingstation_id' => 'nullable|exists:polling_stations,id',
            'district_id' => 'nullable|exists:districts,id',
            'region_id' => 'nullable|exists:regions,id',
            'created_by' => 'nullable|exists:users,id',
            'updated_by' => 'nullable|exists:users,id',
        ]);

        $supporter->update($data);
        return $supporter;
    }

    public function destroy(Supporter $supporter)
    {
        $supporter->delete();
        return response()->noContent();
    }
}
