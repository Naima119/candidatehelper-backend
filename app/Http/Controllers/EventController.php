<?php
namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(){ return Event::all(); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required|string|max:255',
            'type'=>'required|in:rally,fundraiser,training,meeting,other',
            'category'=>'required|string|max:100',
            'timezone'=>'required|string|max:100',
            'description'=>'required|string',
            'objective'=>'nullable|string',
            'tags'=>'nullable|array',
            'priority'=>'nullable|in:low,medium,high',
            'start_time'=>'required|date',
            'end_time'=>'required|date|after:start_time',
            'recurrence'=>'nullable|in:none,daily,weekly,custom',
            'recurrence_rule'=>'nullable|array',
            'setup_time'=>'nullable|date',
            'teardown_time'=>'nullable|date',
            'venue'=>'required|string|max:255',
            'city'=>'required|string|max:100',
            'district_id'=>'required|exists:districts,id',
            'region_id'=>'required|exists:regions,id',
            'address'=>'required|string|max:255',
            'lat'=>'nullable|numeric',
            'lng'=>'nullable|numeric',
            'max_capacity'=>'required|integer',
            'expected_attendance'=>'nullable|integer',
            'actual_attendance'=>'nullable|integer',
            'budget_amount'=>'required|numeric',
            'estimated_cost'=>'nullable|numeric',
            'funding_source_id'=>'nullable|exists:funds,id',
            'status'=>'nullable|in:planned,scheduled,in_progress,completed,cancelled',
            'media_links'=>'nullable|array',
            'organizer_name'=>'required|string|max:150',
            'organizer_contact'=>'required|string|max:50',
            'backup_contact'=>'nullable|string|max:50',
            'assigned_operator_id'=>'nullable|exists:operators,id',
            'risk_assessment'=>'nullable|string',
            'contingency_plan'=>'nullable|string',
            'feedback_link'=>'nullable|string|max:255',
            'created_by'=>'required|exists:users,id',
            'updated_by'=>'required|exists:users,id',
        ]);

        return Event::create($data);
    }

    public function show(Event $event){ return $event; }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            // validation same as store, all nullable for update
        ]);

        $event->update($request->all());
        return $event;
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return response()->json(['message'=>'Event deleted']);
    }
}
