<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomRequest;
use App\Services\RoomApiService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class RoomController extends Controller
{
    public function __construct(protected RoomApiService $api)
    {
    }

    public function index(Request $request)
    {
        $res = $this->api->all();

        $items = collect($res['data'] ?? []);

        if ($search = trim((string) $request->query('search'))) {
            $items = $items->filter(fn ($r) => mb_stripos((string) $r['name'], $search) !== false);
        }

        $page  = LengthAwarePaginator::resolveCurrentPage();
        $rooms = new LengthAwarePaginator(
            $items->forPage($page, 10)->values(),
            $items->count(),
            10,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('rooms.index', [
            'rooms' => $rooms,
            'error' => $res['ok'] ? null : $this->errorMessage($res),
        ]);
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(RoomRequest $request)
    {
        $res = $this->api->create($this->payload($request));

        return $this->handle($res, 'room_created');
    }

    public function edit(string $id)
    {
        $res = $this->api->find($id);

        if (! $res['ok']) {
            return redirect()->route('rooms.index')->with('error', $this->errorMessage($res));
        }

        return view('rooms.edit', ['room' => $res['data']]);
    }

    public function update(RoomRequest $request, string $id)
    {
        $res = $this->api->update($id, $this->payload($request));

        return $this->handle($res, 'room_updated');
    }

    public function destroy(string $id)
    {
        $res = $this->api->delete($id);

        if ($res['ok']) {
            return redirect()->route('rooms.index')->with('success', __('app.room_deleted'));
        }

        return redirect()->route('rooms.index')->with('error', $this->errorMessage($res));
    }

    // checkbox: unchecked sends nothing, so read it as a boolean
    protected function payload(RoomRequest $request): array
    {
        return [
            'name'      => $request->input('name'),
            'capacity'  => (int) $request->input('capacity'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    protected function handle(array $res, string $successKey)
    {
        if ($res['ok']) {
            return redirect()->route('rooms.index')->with('success', __('app.' . $successKey));
        }

        if ($res['status'] === 422 && $res['errors']) {
            return back()->withInput()->withErrors($res['errors']);
        }

        return back()->withInput()->with('error', $this->errorMessage($res));
    }

    protected function errorMessage(array $res): string
    {
        if ($res['unavailable']) {
            return __('app.service_unavailable', ['service' => __('app.reservation')]);
        }

        return match ($res['status']) {
            409, 422 => __('app.room_has_reservations'),
            403      => __('app.no_permission'),
            404      => __('app.room_not_found'),
            405      => __('app.room_delete_unavailable'),
            default  => __('app.api_error'),
        };
    }
}
