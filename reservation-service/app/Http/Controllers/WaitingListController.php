<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWaitingListRequest;
use App\Models\WaitingList;
use Illuminate\Http\Request;

class WaitingListController extends Controller
{
    public function index()
    {
        // Waiting entries first, then by date and time.
        $entries = WaitingList::query()
            ->orderByRaw("status = 'waiting' desc")
            ->orderBy('reservation_date')
            ->orderBy('start_time')
            ->paginate(10);

        return view('waiting.index', compact('entries'));
    }

    public function create()
    {
        return view('waiting.create');
    }

    public function store(StoreWaitingListRequest $request)
    {
        WaitingList::create($request->validated() + ['status' => 'waiting']);

        return redirect()->route('waiting-list.index')->with('success', __('messages.waiting.created'));
    }

    public function destroy(WaitingList $waitingList)
    {
        // Converted and expired entries stay as history.
        if ($waitingList->status !== 'waiting') {
            return back()->with('error', __('messages.waiting.cannot_delete'));
        }

        $waitingList->delete();

        return back()->with('success', __('messages.waiting.deleted'));
    }
}
