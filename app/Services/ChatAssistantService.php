<?php

namespace App\Services;

use App\Models\Habit;
use App\Models\ShoppingItem;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Cloudstudio\Ollama\Facades\Ollama;
use Illuminate\Support\Facades\Log;

class ChatAssistantService
{
    private const MAX_CALENDAR_EVENTS = 35;

    private const MAX_PENDING_TASKS = 40;

    public function __construct(
        protected GoogleTokenService $tokenService,
        protected GoogleCalendarService $calendarService
    ) {}

    public function processMessage(User $user, string $message): string
    {
        $message = trim($message);
        if ($message === '') {
            return 'Say something and I’ll help.';
        }

        $lat = $user->last_lat;
        $lng = $user->last_lng;

        $fullSchedule = $this->getAiScheduleContext($user);
        $shoppingList = ShoppingItem::where('user_id', $user->id)->where('purchased', false)->get(['name', 'quantity']);
        $habits = $user->habits()->get(['id', 'name', 'frequency']);
        $groupNames = $user->groups()->orderBy('name')->limit(25)->pluck('name')->values()->all();

        $systemPrompt = $this->buildSystemPrompt($user, $fullSchedule, $shoppingList, $habits, $groupNames);

        $model = config('ollama-laravel.model', 'qwen2.5:14b');
        $options = config('ollama-laravel.options', [
            'temperature' => 0.12,
            'num_predict' => 220,
            'num_ctx' => 8192,
        ]);

        $response = Ollama::model($model)
            ->format('json')
            ->options($options)
            ->prompt("System Context:\n{$systemPrompt}\n\nUser message:\n{$message}")
            ->ask();

        $raw = $response['response'] ?? '';
        $aiData = $this->decodeModelJson($raw);

        if (! $aiData) {
            Log::error('Failed to decode AI response: '.$raw);

            return "I'm sorry, I got a bit confused. Could you say that again?";
        }

        $this->mergeRuleBasedIntents($message, $aiData);
        $this->processIntent($user, $aiData, $lat, $lng);

        return (string) ($aiData['reply'] ?? 'Done.');
    }

    private function buildSystemPrompt(User $user, array $schedule, $shoppingList, $habits, array $groupNames): string
    {
        $tz = $user->timezone ?? 'Europe/Tallinn';
        $today = now($tz)->format('l, F j, Y');
        $time = now($tz)->format('H:i');

        $intents = <<<'INTENTS'
Valid "intent" values (pick exactly one):
- add_shopping_item — user wants groceries; action_data uses { "items": [ { "name", "quantity" } ] } OR single { "name", "quantity" }.
- remove_shopping_item — remove one product; action_data { "name" }.
- clear_shopping_list — empty the whole list; action_data {}.
- mark_shopping_purchased — user bought something; action_data { "name" } (marks item purchased).
- create_task — personal task; action_data { "title", "due_at" (optional, YYYY-MM-DD HH:MM:SS), "priority" optional }.
- create_group_task — task in a group the user belongs to; action_data { "group_name", "title", "due_at" optional }.
- complete_task — action_data { "title" } fragment to match task title, or "task_id" if known.
- delete_task — action_data { "title" } or "task_id".
- create_habit — action_data { "name", "frequency" optional }.
- complete_habit — user did the habit today; action_data { "name" }.
- delete_habit — action_data { "name" }.
- none — questions, chitchat, listing schedule without changing data.
INTENTS;

        $rules = <<<'RULES'
Rules:
1) Always return ONE JSON object: { "reply": string, "intent": string, "action_data": object }.
2) For shopping ADD, always put item names inside action_data (never only in "reply").
3) For multiple groceries, use action_data.items as an array.
4) reply should be short, warm, human; confirm what you did when intent is not "none".
5) If unsure, use intent "none" and answer helpfully.
RULES;

        return <<<PROMPT
You control this user's task app. Today is {$today}. Current local time: {$time}. Timezone: {$tz}.

USER CONTEXT (JSON):
- SCHEDULE_AND_TASKS: {$this->jsonEncode($schedule)}
- SHOPPING_LIST: {$shoppingList->toJson()}
- HABITS: {$this->jsonEncode($habits->toArray())}
- GROUPS_USER_BELONGS_TO (names only): {$this->jsonEncode($groupNames)}

{$intents}

{$rules}
PROMPT;
    }

    private function jsonEncode(mixed $data): string
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';
    }

    private function mergeRuleBasedIntents(string $message, array &$aiData): void
    {
        $this->mergeRuleBasedShopping($message, $aiData);
        $this->mergeRuleBasedClearShopping($message, $aiData);
    }

    private function mergeRuleBasedClearShopping(string $message, array &$aiData): void
    {
        if (! preg_match('/\b(?:clear|empty)\s+(?:my\s+)?(?:shopping|grocery)\s+list\b/i', $message)) {
            return;
        }

        $aiData['intent'] = 'clear_shopping_list';
        $aiData['action_data'] = [];
        if (empty($aiData['reply'])) {
            $aiData['reply'] = 'Your shopping list is cleared.';
        }
    }

    private function mergeRuleBasedShopping(string $message, array &$aiData): void
    {
        if (! $this->messageAddsToShoppingList($message)) {
            return;
        }

        $parsed = $this->parseShoppingItemsFromMessage($message);
        if ($parsed === []) {
            return;
        }

        $intent = strtolower((string) ($aiData['intent'] ?? 'none'));
        $data = is_array($aiData['action_data'] ?? null) ? $aiData['action_data'] : [];

        $aiHasItems = (isset($data['items']) && is_array($data['items']) && count($data['items']) > 0)
            || ! empty($data['name'])
            || ! empty($data['item']);

        if ($intent === 'add_shopping_item' && $aiHasItems) {
            return;
        }

        $aiData['intent'] = 'add_shopping_item';
        $aiData['action_data'] = ['items' => $parsed];
        $names = implode(', ', array_column($parsed, 'name'));
        if (empty($aiData['reply'])) {
            $aiData['reply'] = "Added {$names} to your shopping list.";
        }
    }

    private function messageAddsToShoppingList(string $message): bool
    {
        if (preg_match('/\b(?:don\x27t|do not|never|dont)\s+(?:add|put)\b/i', $message)) {
            return false;
        }

        return (bool) preg_match(
            '/\b(?:add|put|get|buy|pick\s+up)\b.+\b(?:shopping|grocery)\s+list\b|\b(?:add|put)\s+.+\s+(?:to|on)\s+(?:my\s+)?(?:shopping|grocery)\s+list\b/i',
            $message
        );
    }

    private function parseShoppingItemsFromMessage(string $message): array
    {
        if (preg_match('/\b(?:add|put|get|buy|pick\s+up)\s+(.+?)\s+(?:to|on)\s+(?:my\s+)?(?:shopping|grocery)\s+list\b/is', $message, $m)) {
            return $this->splitItemNames($m[1]);
        }

        if (preg_match('/\b(?:shopping|grocery)\s+list\s*[:\-]\s*(.+)$/is', $message, $m)) {
            return $this->splitItemNames($m[1]);
        }

        return [];
    }

    private function splitItemNames(string $chunk): array
    {
        $chunk = preg_replace('/^(?:please|can you)\s+/i', '', trim($chunk));
        $parts = preg_split('/\s*,\s*|\s+and\s+|\s*&\s*/i', $chunk);
        $items = [];

        foreach ($parts as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }

            $qty = 1;
            $name = $part;
            if (preg_match('/^(\d+)\s*x?\s*(.+)$/is', $part, $qm)) {
                $qty = max(1, (int) $qm[1]);
                $name = trim($qm[2]);
            }

            if ($name !== '') {
                $items[] = ['name' => $name, 'quantity' => $qty];
            }
        }

        return $items;
    }

    private function decodeModelJson(?string $raw): ?array
    {
        if ($raw === null || trim($raw) === '') {
            return null;
        }

        $raw = trim($raw);
        if (preg_match('/^```(?:json)?\s*([\s\S]*?)```/m', $raw, $m)) {
            $raw = trim($m[1]);
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        if (preg_match('/\{[\s\S]*\}/', $raw, $m)) {
            $decoded = json_decode($m[0], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }

    private function normalizeIntent(mixed $intent): string
    {
        $intent = strtolower(trim((string) $intent));

        return match ($intent) {
            'add_shopping_items', 'shopping_add', 'add_to_shopping_list' => 'add_shopping_item',
            'purchase_shopping_item', 'bought_item' => 'mark_shopping_purchased',
            'finish_task', 'done_task' => 'complete_task',
            default => $intent,
        };
    }

    private function processIntent(User $user, array $aiData, $lat, $lng): void
    {
        $intent = $this->normalizeIntent($aiData['intent'] ?? 'none');
        $data = is_array($aiData['action_data'] ?? null) ? $aiData['action_data'] : [];

        match ($intent) {
            'clear_shopping_list' => $this->intentClearShoppingList($user),
            'remove_shopping_item' => $this->intentRemoveShoppingItem($user, $data),
            'add_shopping_item' => $this->intentAddShoppingItems($user, $data),
            'mark_shopping_purchased' => $this->intentMarkShoppingPurchased($user, $data),
            'create_task' => $this->intentCreateTask($user, $data),
            'create_group_task' => $this->intentCreateGroupTask($user, $data),
            'complete_task' => $this->intentCompleteTask($user, $data),
            'delete_task' => $this->intentDeleteTask($user, $data),
            'create_habit' => $this->intentCreateHabit($user, $data, $lat, $lng),
            'complete_habit' => $this->intentCompleteHabit($user, $data),
            'delete_habit' => $this->intentDeleteHabit($user, $data),
            default => null,
        };
    }

    private function intentClearShoppingList(User $user): void
    {
        ShoppingItem::where('user_id', $user->id)->delete();
        Log::info("User {$user->id} cleared their shopping list via AI.");
    }

    private function intentRemoveShoppingItem(User $user, array $data): void
    {
        $itemName = (string) ($data['name'] ?? $data['item'] ?? '');
        if ($itemName === '') {
            return;
        }

        ShoppingItem::where('user_id', $user->id)
            ->where('name', 'ILIKE', '%'.$itemName.'%')
            ->delete();
    }

    private function intentAddShoppingItems(User $user, array $data): void
    {
        $itemsToAdd = isset($data['items']) && is_array($data['items']) ? $data['items'] : [$data];

        foreach ($itemsToAdd as $item) {
            if (! is_array($item)) {
                continue;
            }

            $name = $item['name'] ?? $item['item'] ?? null;
            if (! is_string($name) || trim($name) === '') {
                continue;
            }

            ShoppingItem::create([
                'user_id' => $user->id,
                'name' => trim($name),
                'quantity' => max(1, (int) ($item['quantity'] ?? $item['qty'] ?? 1)),
                'purchased' => false,
            ]);
        }
    }

    private function intentMarkShoppingPurchased(User $user, array $data): void
    {
        $name = (string) ($data['name'] ?? $data['item'] ?? '');
        if ($name === '') {
            return;
        }

        ShoppingItem::where('user_id', $user->id)
            ->where('purchased', false)
            ->where('name', 'ILIKE', '%'.$name.'%')
            ->update(['purchased' => true]);
    }

    private function intentCreateTask(User $user, array $data): void
    {
        $tz = $user->timezone ?? config('app.timezone');
        $due = null;
        if (! empty($data['due_at'])) {
            try {
                $due = Carbon::parse((string) $data['due_at'], $tz);
            } catch (\Throwable) {
                $due = null;
            }
        }

        $user->tasks()->create([
            'user_id' => $user->id,
            'title' => (string) ($data['title'] ?? $data['name'] ?? 'New Task'),
            'description' => isset($data['description']) ? (string) $data['description'] : null,
            'due_at' => $due,
            'status' => 'pending',
            'priority' => $this->normalizeTaskPriority($data['priority'] ?? 'medium'),
        ]);
    }

    private function intentCreateGroupTask(User $user, array $data): void
    {
        $groupName = (string) ($data['group_name'] ?? $data['group'] ?? '');
        if ($groupName === '') {
            return;
        }

        $group = $user->groups()->where('name', 'ILIKE', '%'.$groupName.'%')->first();
        if (! $group) {
            return;
        }

        $tz = $user->timezone ?? config('app.timezone');
        $due = null;
        if (! empty($data['due_at'])) {
            try {
                $due = Carbon::parse((string) $data['due_at'], $tz);
            } catch (\Throwable) {
                $due = null;
            }
        }

        Task::create([
            'user_id' => $user->id,
            'group_id' => $group->id,
            'title' => (string) ($data['title'] ?? $data['name'] ?? 'New Task'),
            'description' => isset($data['description']) ? (string) $data['description'] : null,
            'due_at' => $due,
            'status' => 'pending',
            'priority' => $this->normalizeTaskPriority($data['priority'] ?? 'medium'),
        ]);
    }

    private function intentCompleteTask(User $user, array $data): void
    {
        $task = $this->resolveTask($user, $data);
        if (! $task) {
            return;
        }

        $task->update(['status' => 'completed']);
    }

    private function intentDeleteTask(User $user, array $data): void
    {
        $task = $this->resolveTask($user, $data);
        if (! $task) {
            return;
        }

        $task->delete();
    }

    private function resolveTask(User $user, array $data): ?Task
    {
        if (! empty($data['task_id'])) {
            $id = (int) $data['task_id'];

            return Task::query()
                ->where('id', $id)
                ->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                        ->orWhereHas('group.users', fn ($q2) => $q2->where('users.id', $user->id));
                })
                ->first();
        }

        $title = (string) ($data['title'] ?? $data['name'] ?? $data['task'] ?? '');
        if (trim($title) === '') {
            return null;
        }

        return Task::query()
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereHas('group.users', fn ($q2) => $q2->where('users.id', $user->id));
            })
            ->where('title', 'ILIKE', '%'.$title.'%')
            ->orderByDesc('id')
            ->first();
    }

    private function intentCreateHabit(User $user, array $data, $lat, $lng): void
    {
        $user->habits()->create([
            'user_id' => $user->id,
            'name' => (string) ($data['name'] ?? 'New Habit'),
            'lat' => $lat,
            'lng' => $lng,
            'frequency' => (string) ($data['frequency'] ?? 'daily'),
        ]);
    }

    private function intentCompleteHabit(User $user, array $data): void
    {
        $name = (string) ($data['name'] ?? '');
        if ($name === '') {
            return;
        }

        $habit = Habit::where('user_id', $user->id)
            ->where('name', 'ILIKE', '%'.$name.'%')
            ->orderByDesc('id')
            ->first();

        if (! $habit) {
            return;
        }

        $habit->update(['last_completed_at' => now()]);
    }

    private function intentDeleteHabit(User $user, array $data): void
    {
        $name = (string) ($data['name'] ?? '');
        if ($name === '') {
            return;
        }

        Habit::where('user_id', $user->id)
            ->where('name', 'ILIKE', '%'.$name.'%')
            ->orderByDesc('id')
            ->limit(1)
            ->delete();
    }

    private function getAiScheduleContext(User $user): array
    {
        $context = [];

        if ($user->googleAccount) {
            try {
                $token = $this->tokenService->getValidAccessToken($user->googleAccount);
                $this->calendarService->setAccessToken($token);
                $n = 0;
                foreach ($this->calendarService->listEvents('primary') as $event) {
                    if ($n++ >= self::MAX_CALENDAR_EVENTS) {
                        break;
                    }
                    $context[] = [
                        'type' => 'Calendar',
                        'title' => $event->getSummary(),
                        'time' => $event->getStart()->getDateTime() ?? $event->getStart()->getDate(),
                    ];
                }
            } catch (\Exception $e) {
                Log::warning('Calendar Context Error: '.$e->getMessage());
            }
        }

        $tasks = Task::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderBy('due_at')
            ->limit(self::MAX_PENDING_TASKS)
            ->get(['id', 'title', 'due_at', 'priority', 'status']);

        foreach ($tasks as $task) {
            $context[] = [
                'type' => 'Task',
                'id' => $task->id,
                'title' => $task->title,
                'time' => $task->due_at?->toDateTimeString(),
                'priority' => $task->priority,
                'status' => $task->status,
            ];
        }

        $groupTasks = Task::query()
            ->whereNotNull('group_id')
            ->whereHas('group.users', fn ($q) => $q->where('users.id', $user->id))
            ->whereIn('status', ['pending', 'in_progress'])
            ->with('group:id,name')
            ->orderBy('due_at')
            ->limit(25)
            ->get(['id', 'group_id', 'title', 'due_at', 'priority', 'status']);

        foreach ($groupTasks as $task) {
            $context[] = [
                'type' => 'GroupTask',
                'id' => $task->id,
                'group' => $task->group?->name,
                'title' => $task->title,
                'time' => $task->due_at?->toDateTimeString(),
                'priority' => $task->priority,
                'status' => $task->status,
            ];
        }

        return $context;
    }

    private function normalizeTaskPriority(mixed $priority): string
    {
        $p = strtolower(trim((string) $priority));

        return in_array($p, ['low', 'medium', 'high', 'urgent'], true) ? $p : 'medium';
    }
}
