<?php

namespace App\Http\Controllers;

use App\Http\Requests\TableRequest;
use App\Services\TableApiService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class TableController extends Controller
{
    public function __construct(protected TableApiService $api)
    {
    }

    public function index(Request $request)
    {
        $res = $this->api->all($request->query('status'));

        $items = collect($res['data'] ?? []);

        if ($search = trim((string) $request->query('search'))) {
            $items = $items->filter(fn ($t) => str_contains((string) $t['number'], $search));
        }

        $page   = LengthAwarePaginator::resolveCurrentPage();
        $tables = new LengthAwarePaginator(
            $items->forPage($page, 10)->values(),
            $items->count(),
            10,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('tables.index', [
            'tables' => $tables,
            'error'  => $res['ok'] ? null : $this->errorMessage($res),
        ]);
    }

    public function create()
    {
        return view('tables.create');
    }

    public function store(TableRequest $request)
    {
        // a new table always starts as "free" (set by the Order Service)
        $res = $this->api->create($request->safe()->only(['number', 'seats']));

        return $this->handle($res, 'table_created');
    }

    public function edit(string $id)
    {
        $res = $this->api->find($id);

        if (! $res['ok']) {
            return redirect()->route('tables.index')->with('error', $this->errorMessage($res));
        }

        return view('tables.edit', ['table' => $res['data']]);
    }

    public function update(TableRequest $request, string $id)
    {
        $res = $this->api->update($id, $request->validated());

        return $this->handle($res, 'table_updated');
    }

    public function destroy(string $id)
    {
        $res = $this->api->delete($id);

        if ($res['ok']) {
            return redirect()->route('tables.index')->with('success', __('app.table_deleted'));
        }

        return redirect()->route('tables.index')->with('error', $this->errorMessage($res));
    }

    protected function handle(array $res, string $successKey)
    {
        if ($res['ok']) {
            return redirect()->route('tables.index')->with('success', __('app.' . $successKey));
        }

        // validation error from the Order Service (e.g. duplicate table number)
        if ($res['status'] === 422 && $res['errors']) {
            return back()->withInput()->withErrors($res['errors']);
        }

        return back()->withInput()->with('error', $this->errorMessage($res));
    }

    protected function errorMessage(array $res): string
    {
        if ($res['unavailable']) {
            return __('app.service_unavailable', ['service' => __('app.order')]);
        }

        return match ($res['status']) {
            409     => __('app.table_has_orders'),
            403     => __('app.no_permission'),
            404     => __('app.table_not_found'),
            default => __('app.api_error'),
        };
    }
}
