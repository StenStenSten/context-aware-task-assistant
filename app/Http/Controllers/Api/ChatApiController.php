<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Services\ChatAssistantService;
use Illuminate\Http\Request;

class ChatApiController extends Controller
{
    public function __construct(
        protected ChatAssistantService $chatAssistant
    ) {}

    public function index(Request $request)
    {
        $rows = Chat::where('user_id', $request->user()->id)
            ->latest()
            ->take(50)
            ->get(['id', 'message', 'reply', 'created_at']);

        return response()->json(['data' => $rows->reverse()->values()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:10000',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        $user = $request->user();

        if ($request->filled('lat') && $request->filled('lng')) {
            $user->update([
                'last_lat' => $request->input('lat'),
                'last_lng' => $request->input('lng'),
            ]);
        }
        $user->refresh();

        try {
            $reply = $this->chatAssistant->processMessage($user, (string) $request->input('message'));

            Chat::create([
                'user_id' => $user->id,
                'message' => (string) $request->input('message'),
                'reply' => $reply,
            ]);

            return response()->json(['reply' => $reply], 201);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Chat API Ollama Error: '.$e->getMessage());

            return response()->json([
                'message' => 'Assistant unavailable',
                'reply' => "I'm having trouble connecting to my brain right now.",
            ], 503);
        }
    }
}
