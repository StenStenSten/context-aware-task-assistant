<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Services\ChatAssistantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct(
        protected ChatAssistantService $chatAssistant
    ) {}

    public function index()
    {
        $history = Chat::where('user_id', Auth::id())
            ->latest()
            ->take(50)
            ->get()
            ->reverse();

        return view('chat.index', compact('history'));
    }

    public function send(Request $request)
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
        ]);

        if (isset($validated['lat'], $validated['lng'])) {
            $user->update([
                'last_lat' => $validated['lat'],
                'last_lng' => $validated['lng'],
            ]);
        }
        $user->refresh();

        try {
            $reply = $this->chatAssistant->processMessage($user, $validated['message']);

            Chat::create([
                'user_id' => $user->id,
                'message' => $validated['message'],
                'reply' => $reply,
            ]);

            return response()->json(['reply' => $reply]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Ollama Error: '.$e->getMessage());

            return response()->json(['reply' => "I'm having trouble connecting to my brain right now."], 500);
        }
    }
}
