<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function register(Request $request, Event $event)
    {
        $user = $request->user();

        $alreadyRegistered = Participant::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyRegistered) {
            return response()->json([
                'status' => false,
                'message' => 'You are already registered for this event.'
            ], 409);
        }

        $participant = Participant::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Successfully registered for the event.',
            'participant' => $participant
        ], 201);
    }
}