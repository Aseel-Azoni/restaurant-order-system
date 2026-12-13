<?php

namespace App\Http\Controllers;

use App\Services\CalendarService;
use App\Services\OrderServiceClient;
use Illuminate\Http\Request;
use RuntimeException;

class CalendarController extends Controller
{
    public function __invoke(Request $request, CalendarService $calendar, OrderServiceClient $orders)
    {
        $data = $request->validate(['date' => ['nullable', 'date']]);
        $date = $data['date'] ?? today()->toDateString();

        // If the Order Service is down, show the rooms only, with a warning.
        $tables      = [];
        $tablesError = null;

        try {
            $tables = $orders->tables($request->attributes->get('auth_token'));
        } catch (RuntimeException) {
            $tablesError = __('messages.calendar.tables_unavailable');
        }

        return view('calendar', [
            'date'        => $date,
            'grid'        => $calendar->dailyGrid($date, $tables),
            'tablesError' => $tablesError,
        ]);
    }

}