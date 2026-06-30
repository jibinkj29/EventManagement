<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    // List Events
    public function index(Request $request)
    {
        return response()->json([
            'status' => true,
            'events' => Event::where('user_id', $request->user()->id)
                            ->latest()
                            ->get()
        ]);
    }

    // Create Event
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'event_time' => 'required',
            'location' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $event = Event::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'event_time' => $request->event_time,
            'location' => $request->location,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Event created successfully.',
            'event' => $event
        ], 201);
    }

    // Show Event
    public function show(Request $request, Event $event)
    {
        if ($event->user_id != $request->user()->id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized.'
            ], 403);
        }

        return response()->json([
            'status' => true,
            'event' => $event
        ]);
    }

    // Update Event
    public function update(Request $request, Event $event)
    {
        if ($event->user_id != $request->user()->id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'event_time' => 'required',
            'location' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $event->update($request->only([
            'title',
            'description',
            'event_date',
            'event_time',
            'location'
        ]));

        return response()->json([
            'status' => true,
            'message' => 'Event updated successfully.',
            'event' => $event
        ]);
    }

    // Delete Event
    public function destroy(Request $request, Event $event)
    {
        if ($event->user_id != $request->user()->id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized.'
            ], 403);
        }

        $event->delete();

        return response()->json([
            'status' => true,
            'message' => 'Event deleted successfully.'
        ]);
    }
}