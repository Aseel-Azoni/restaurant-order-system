<?php

namespace App\Http\Controllers;

use App\Services\CalendarService;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function __invoke(Request $request, CalendarService $calendar)
    {
        $data = $request->validate(['date' => ['nullable', 'date']]);
        $date = $data['date'] ?? today()->toDateString();

        return view('calendar', [
            'date' => $date,
            'grid' => $calendar->dailyGrid($date),
        ]);
    }
}
