<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CalendarAggregatorService;
use Illuminate\Http\Request;

class CalendarApiController extends Controller
{
    public function __construct(
        protected CalendarAggregatorService $calendarAggregator
    ) {}

    public function events(Request $request)
    {
        $user = $request->user();
        $events = $this->calendarAggregator->getCombinedEvents($user);

        $withSource = array_map(function (array $e) {
            $source = str_starts_with($e['title'], '📅') ? 'google' : 'task';

            return [...$e, 'source' => $source];
        }, $events);

        return response()->json($withSource);
    }
}
