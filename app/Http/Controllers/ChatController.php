<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Habit;
use App\Models\Chat;
use Cloudstudio\Ollama\Facades\Ollama;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ChatController extends Controller
{
    public function index()
    {
        // Load chat history for the UI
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
        if (!$user)
            return response()->json(['error' => 'Unauthorized'], 401);

        $message = $request->input('message');

        // 1. Handle Location Logic
        if ($request->filled('lat') && $request->filled('lng')) {
            $user->update([
                'last_lat' => $request->input('lat'),
                'last_lng' => $request->input('lng')
            ]);
        }

        // Use the stored location for the AI context 
        $lat = $user->last_lat;
        $lng = $user->last_lng;

        // 2. Get location-specific context 
        $nearbyHabits = ($lat && $lng) ? $this->getNearbyContent($user, $lat, $lng) : collect();

        // 3. Format context for Llama 3.1
        $locationContext = ($lat && $lng)
            ? "The user is currently at GPS: ($lat, $lng)."
            : "GPS location is currently unavailable.";

        if ($nearbyHabits->count() > 0) {
            $locationNames = $nearbyHabits->pluck('name')->implode(', ');
            $locationContext .= " They are near locations for these habits: [$locationNames].";
        }

        // 4. The System Prompt
        $systemPrompt = "
        You are a personal assistant. 
        Current Time: " . now()->toDateTimeString() . "
        Location Context: $locationContext
        User's Habits: " . $user->habits()->get(['name', 'frequency'])->toJson() . "
        User's Pending Tasks: " . $user->tasks()->where('status', 'pending')->get(['title', 'due_at'])->toJson() . "

        Goal: Help the user manage tasks and habits. If they are near a habit, suggest it.
        Respond ONLY in JSON.
        Example: {\"reply\": \"Text\", \"intent\": \"create_task\", \"action_data\": {\"title\": \"...\"}}";

        // 5. Talk to GPU
        try {
            $response = Ollama::model('llama3.1')
                ->format('json')
                ->options(['temperature' => 0.2])
                ->prompt("System Context: $systemPrompt \n\n User Message: $message")
                ->ask();

            $aiData = json_decode($response['response'], true);

            if (!$aiData) {
                return response()->json(['reply' => "I had a parsing error. Try again?"]);
            }

            // 6. Handle Intent 
            $this->processIntent($user, $aiData, $lat, $lng);

            // 7. Save to Chat History 
            Chat::create([
                'user_id' => $user->id,
                'message' => $message,
                'reply' => $aiData['reply']
            ]);

            return response()->json(['reply' => $aiData['reply']]);

        } catch (\Exception $e) {
            Log::error("Ollama Error: " . $e->getMessage());
            return response()->json(['reply' => "Assistant is currently offline."], 500);
        }
    }

    private function processIntent($user, $aiData, $lat, $lng)
    {
        $intent = $aiData['intent'] ?? 'none';
        $data = $aiData['action_data'] ?? [];

        if ($intent === 'create_habit') {
            $user->habits()->create([
                'name' => $data['name'] ?? 'New Habit',
                'lat' => $lat,
                'lng' => $lng,
                'frequency' => $data['frequency'] ?? 'daily',
            ]);
        }

        if ($intent === 'create_task') {
            $user->tasks()->create([
                'title' => $data['title'] ?? $data['name'] ?? 'New Task',
                'due_at' => isset($data['due_at']) ? Carbon::parse($data['due_at']) : null,
                'status' => 'pending',
                'priority' => $data['priority'] ?? 'medium'
            ]);
        }
    }

    private function getNearbyContent($user, $lat, $lng)
    {
        return Habit::where('user_id', $user->id)
            ->whereNotNull('lat')->whereNotNull('lng')
            ->selectRaw("*, (6371 * acos(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)))) AS distance", [$lat, $lng, $lat])
            ->having('distance', '<', 0.5) // 500 meters
            ->get();
    }
}