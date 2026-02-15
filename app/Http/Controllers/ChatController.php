<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Habit;
use App\Models\Chat;
use App\Models\ShoppingItem;
use Cloudstudio\Ollama\Facades\Ollama;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Services\GoogleTokenService;
use App\Services\GoogleCalendarService;
use Carbon\Carbon;

class ChatController extends Controller
{
    protected $tokenService;
    protected $calendarService;

    public function __construct(GoogleTokenService $tokenService, GoogleCalendarService $calendarService)
    {
        $this->tokenService = $tokenService;
        $this->calendarService = $calendarService;
    }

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
        if (!$user)
            return response()->json(['error' => 'Unauthorized'], 401);

        $message = $request->input('message');

        // 1. Handle Location Update
        if ($request->filled('lat') && $request->filled('lng')) {
            $user->update(['last_lat' => $request->input('lat'), 'last_lng' => $request->input('lng')]);
        }
        $lat = $user->last_lat;
        $lng = $user->last_lng;

        // 2. Fetch Context
        $fullSchedule = $this->getAiScheduleContext($user);
        $shoppingList = ShoppingItem::where('user_id', $user->id)->where('purchased', false)->get(['name', 'quantity']);
        $nearbyHabits = ($lat && $lng) ? $this->getNearbyContent($user, $lat, $lng) : collect();

        // 3. Build the System Prompt
        $systemPrompt = "
            You are a professional, friendly, and human-like personal assistant. 
            Today is " . now($user->timezone)->format('l, F j, Y') . ". 
            Current time: " . now($user->timezone)->format('H:i') . ".
            Timezone: " . ($user->timezone ?? 'Europe/Tallinn') . ".

            USER CONTEXT:
            - SCHEDULE: " . json_encode($fullSchedule) . "
            - SHOPPING LIST: " . $shoppingList->toJson() . "
            - HABITS: " . $user->habits()->get(['name', 'frequency'])->toJson() . "

            INSTRUCTIONS:
            1. If the user wants to buy something, set intent to 'add_shopping_item'.
            2. For 'add_shopping_item', if there are multiple items, put them in an 'items' array inside 'action_data'. 
            3. If the user wants to clear, empty, or remove everything from their shopping list, set intent to 'clear_shopping_list'.
            4. If the user wants to remove one specific item from the shopping list, set intent to 'remove_shopping_item' and provide the 'name' in 'action_data'.
            5. If the user asks about their schedule, summarize it warmly. 
            6. Speak like a real person. Avoid robotic phrases. Instead of 'Task added', say 'Sure thing! I've added those to your list.'
            7. Dates for 'create_task' must be in 'YYYY-MM-DD HH:MM:SS'.

            CRITICAL: Respond ONLY in JSON.
            {
                \"reply\": \"string\",
                \"intent\": \"create_task|create_habit|add_shopping_item|clear_shopping_list|remove_shopping_item|none\",
                \"action_data\": {}
            }";

        // 4. Talk to Qwen 2.5 14B on your GPU
        try {
            $response = Ollama::model('qwen2.5:14b')
                ->format('json')
                ->options([
                    'temperature' => 0.2, // Low temperature for higher reliability in intent selection
                    'num_predict' => 500,
                ])
                ->prompt("System Context: $systemPrompt \n\n User Message: $message")
                ->ask();

            $aiData = json_decode($response['response'], true);

            if (!$aiData) {
                Log::error("Failed to decode AI response: " . $response['response']);
                return response()->json(['reply' => "I'm sorry, I got a bit confused. Could you say that again?"]);
            }

            // 5. Process Intent (Tasks, Habits, Shopping, Clearing)
            $this->processIntent($user, $aiData, $lat, $lng);

            // 6. Save Chat History
            Chat::create([
                'user_id' => $user->id,
                'message' => $message,
                'reply' => $aiData['reply']
            ]);

            return response()->json(['reply' => $aiData['reply']]);

        } catch (\Exception $e) {
            Log::error("Ollama Error: " . $e->getMessage());
            return response()->json(['reply' => "I'm having trouble connecting to my brain right now."], 500);
        }
    }

    private function processIntent($user, $aiData, $lat, $lng)
    {
        $intent = $aiData['intent'] ?? 'none';
        $data = $aiData['action_data'] ?? [];

        // Clear entire shopping list
        if ($intent === 'clear_shopping_list') {
            ShoppingItem::where('user_id', $user->id)->delete();
            Log::info("User {$user->id} cleared their shopping list via AI.");
        }

        // Remove a specific shopping item
        if ($intent === 'remove_shopping_item') {
            $itemName = $data['name'] ?? $data['item'] ?? '';
            ShoppingItem::where('user_id', $user->id)
                ->where('name', 'ILIKE', '%' . $itemName . '%')
                ->delete();
        }

        // Add Shopping Items (Supports Single and Multiple)
        if ($intent === 'add_shopping_item') {
            $itemsToAdd = isset($data['items']) ? $data['items'] : [$data];

            foreach ($itemsToAdd as $item) {
                if (isset($item['name']) || isset($item['item'])) {
                    ShoppingItem::create([
                        'user_id' => $user->id,
                        'name' => $item['name'] ?? $item['item'],
                        'quantity' => $item['quantity'] ?? $item['qty'] ?? 1,
                        'purchased' => false,
                    ]);
                }
            }
        }

        if ($intent === 'create_task') {
            $user->tasks()->create([
                'user_id' => $user->id,
                'title' => $data['title'] ?? $data['name'] ?? 'New Task',
                'due_at' => isset($data['due_at']) ? Carbon::parse($data['due_at'], $user->timezone) : null,
                'status' => 'pending',
                'priority' => $data['priority'] ?? 'medium'
            ]);
        }

        if ($intent === 'create_habit') {
            $user->habits()->create([
                'user_id' => $user->id,
                'name' => $data['name'] ?? 'New Habit',
                'lat' => $lat,
                'lng' => $lng,
                'frequency' => $data['frequency'] ?? 'daily',
            ]);
        }
    }

    private function getAiScheduleContext($user)
    {
        $context = [];
        if ($user->googleAccount) {
            try {
                $token = $this->tokenService->getValidAccessToken($user->googleAccount);
                $this->calendarService->setAccessToken($token);
                foreach ($this->calendarService->listEvents('primary') as $event) {
                    $context[] = [
                        'type' => 'Calendar',
                        'title' => $event->getSummary(),
                        'time' => $event->getStart()->getDateTime() ?? $event->getStart()->getDate()
                    ];
                }
            } catch (\Exception $e) {
                Log::warning("Calendar Context Error: " . $e->getMessage());
            }
        }

        $tasks = Task::where('user_id', $user->id)->where('status', 'pending')->get();
        foreach ($tasks as $task) {
            $context[] = [
                'type' => 'Task',
                'title' => $task->title,
                'time' => $task->due_at?->toDateTimeString()
            ];
        }
        return $context;
    }

    private function getNearbyContent($user, $lat, $lng)
    {
        return Habit::where('user_id', $user->id)
            ->whereNotNull('lat')->whereNotNull('lng')
            ->selectRaw("*, (6371 * acos(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)))) AS distance", [$lat, $lng, $lat])
            ->having('distance', '<', 0.5)
            ->get();
    }
}