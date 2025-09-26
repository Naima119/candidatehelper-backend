<?php

namespace App\Http\Controllers;

use App\Models\SupporterPhone;
use Illuminate\Http\Request;

class SupporterPhoneController extends Controller
{
    public function index()
    {
        return SupporterPhone::with('supporter')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supporter_id' => 'required|exists:supporters,id',
            'phone_number' => 'required|string',
            'is_primary' => 'boolean',
        ]);

        return SupporterPhone::create($data);
    }

    public function show(SupporterPhone $supporterPhone)
    {
        return $supporterPhone->load('supporter');
    }

    public function update(Request $request, SupporterPhone $supporterPhone)
    {
        $data = $request->validate([
            'supporter_id' => 'required|exists:supporters,id',
            'phone_number' => 'required|string',
            'is_primary' => 'boolean',
        ]);

        $supporterPhone->update($data);
        return $supporterPhone;
    }

    public function destroy(SupporterPhone $supporterPhone)
    {
        $supporterPhone->delete();
        return response()->noContent();
    }
}
