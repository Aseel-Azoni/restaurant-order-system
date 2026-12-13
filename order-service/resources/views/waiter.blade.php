@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h3 class="mb-0">{{ __('app.waiter_dashboard') }}</h3>
        <div class="d-flex align-items-center gap-3">
            <span class="refresh-note"><i class="bi bi-arrow-repeat"></i> {{ __('app.auto_refresh') }}</span>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#orderModal">
                <i class="bi bi-plus-circle"></i> {{ __('app.new_order') }}
            </button>
        </div>
    </div>

    <div class="row g-3 mb-4" id="cards"></div>

    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">{{ __('app.ready_to_serve') }}</div>
                <div class="card-body" id="readyBox"></div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">{{ __('app.tables') }}</div>
                <div class="card-body"><div class="table-grid" id="tablesBox"></div></div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">{{ __('app.my_orders') }}</div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>{{ __('app.table') }}</th><th>{{ __('app.items') }}</th>
                        <th>{{ __('app.status') }}</th><th>{{ __('app.total') }}</th><th>{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody id="ordersBody"></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('app.new_order') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="orderTable">{{ __('app.select_table') }}</label>
                    <select id="orderTable" class="form-select"></select>
                </div>
                <h6 class="mb-2">{{ __('app.menu') }}</h6>
                <div id="menuList"></div>
            </div>
            <div class="modal-footer justify-content-between">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="sendNow" checked>
                    <label class="form-check-label" for="sendNow">{{ __('app.send_now') }}</label>
                </div>
                <div>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="createOrderBtn">{{ __('app.create_order') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.ORDER_UI = {
        token: @json($token),
        me: @json($me),
        locale: @json(app()->getLocale()),
        apiBase: @json(url('/api')),
        reloginUrl: @json(route('relogin')),
        t: @json(trans('app'))
    };
</script>
<script src="{{ asset('js/order-ui.js') }}"></script>
<script>
    const t = ORDER_UI.t;
    const meId = Number(ORDER_UI.me.id);
    const OPEN = ['New', 'Sent', 'Preparing', 'Ready', 'Served'];

    function cardHtml(icon, label, value) {
        return '<div class="col-sm-6 col-lg-3"><div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">' +
            '<span class="icon"><i class="bi ' + icon + '"></i></span>' +
            '<div><div class="text-muted small">' + esc(label) + '</div><div class="value">' + esc(value) + '</div></div>' +
            '</div></div></div>';
    }

    function itemsText(o) {
        return (o.items || []).map(function (i) { return esc(i.name) + ' x' + esc(i.quantity); }).join(', ') || '-';
    }

    function actionBtn(id, to, icon, label, cls) {
        return '<button class="btn btn-sm ' + cls + ' me-1" data-id="' + id + '" data-to="' + to + '"><i class="bi ' + icon + '"></i> ' + esc(label) + '</button>';
    }

    let lastTables = [];

    function render(tables, mine, ready) {
        lastTables = tables;
        const free = tables.filter(function (x) { return x.status === 'free'; }).length;
        const openMine = mine.filter(function (o) { return OPEN.indexOf(o.status) !== -1; });

        document.getElementById('cards').innerHTML =
            cardHtml('bi-receipt', t.my_open_orders, openMine.length) +
            cardHtml('bi-grid-3x3-gap', t.free_tables, free) +
            cardHtml('bi-people', t.occupied_tables, tables.length - free) +
            cardHtml('bi-bell', t.ready_to_serve, ready.length);

        // ready to serve (the Serve button only for the waiter's own orders)
        document.getElementById('readyBox').innerHTML = ready.length ? ready.map(function (o) {
            const own = Number(o.waiter_id) === meId;
            return '<div class="ticket-card st-ready"><div class="ticket-head"><span class="num">#' + esc(o.id) + ' &middot; ' +
                esc(t.table) + ' ' + esc(o.table ? o.table.number : '-') + '</span><strong>' + money(o.total) + '</strong></div>' +
                '<div class="small text-muted my-2">' + itemsText(o) + '</div>' +
                (own ? actionBtn(o.id, 'Served', 'bi-check2-circle', t.serve, 'btn-primary') : '') + '</div>';
        }).join('') : '<div class="text-center text-muted small py-3">' + esc(t.no_data) + '</div>';

        // tables
        document.getElementById('tablesBox').innerHTML = tables.map(function (x) {
            return '<div class="table-chip ' + esc(x.status) + '">' + esc(t.table) + ' ' + esc(x.number) +
                '<small>' + esc(x.seats) + ' ' + esc(t.seats) + '</small></div>';
        }).join('');

        // my orders
        document.getElementById('ordersBody').innerHTML = mine.length ? mine.map(function (o) {
            let actions = '';
            if (o.status === 'New') {
                actions = actionBtn(o.id, 'Sent', 'bi-send', t.send_to_kitchen, 'btn-primary') +
                          actionBtn(o.id, 'Cancelled', 'bi-x-circle', t.cancel_order, 'btn-outline-secondary');
            } else if (o.status === 'Ready') {
                actions = actionBtn(o.id, 'Served', 'bi-check2-circle', t.serve, 'btn-primary');
            }
            return '<tr><td>' + esc(o.id) + '</td><td>' + esc(o.table ? o.table.number : '-') + '</td><td>' + itemsText(o) +
                '</td><td>' + badge(o.status) + '</td><td>' + money(o.total) + '</td><td>' + actions + '</td></tr>';
        }).join('') : '<tr><td colspan="6" class="text-center">' + esc(t.no_data) + '</td></tr>';
    }

    async function load() {
        try {
            const res = await Promise.all([api('/tables'), api('/orders?mine=1'), api('/orders?status=Ready')]);
            render(res[0].data, res[1].data, res[2].data);
        } catch (e) {
            toast(e.message);
        }
    }

    document.addEventListener('click', async function (ev) {
        const btn = ev.target.closest('button[data-id]');
        if (!btn) return;
        if (btn.dataset.to === 'Cancelled' && !confirm(t.confirm_cancel)) return;
        btn.disabled = true;
        try {
            await api('/orders/' + btn.dataset.id + '/status', 'PATCH', { status: btn.dataset.to });
        } catch (e) {
            toast(e.message);
        }
        load();
    });

    // ---- New order (modal) ----
    let menuCache = null;

    function menuName(m) {
        return (ORDER_UI.locale === 'ar' && m.name_ar) ? m.name_ar : m.name_en;
    }

    function renderMenu() {
        const groups = {};
        menuCache.forEach(function (m) {
            const c = m.category ? ((ORDER_UI.locale === 'ar' && m.category.name_ar) ? m.category.name_ar : m.category.name_en) : '-';
            (groups[c] = groups[c] || []).push(m);
        });

        document.getElementById('menuList').innerHTML = Object.keys(groups).map(function (c) {
            return '<div class="text-muted small fw-bold mt-3 mb-1">' + esc(c) + '</div>' + groups[c].map(function (m) {
                return '<div class="d-flex justify-content-between align-items-center py-1 border-bottom">' +
                    '<span>' + esc(menuName(m)) + ' <small class="text-muted">' + money(m.price) + '</small></span>' +
                    '<input type="number" min="0" max="20" value="0" class="form-control form-control-sm" style="width:80px" data-id="' + esc(m.id) + '">' +
                    '</div>';
            }).join('');
        }).join('');
    }

    document.getElementById('orderModal').addEventListener('show.bs.modal', async function () {
        const free = lastTables.filter(function (x) { return x.status === 'free'; });
        document.getElementById('orderTable').innerHTML =
            '<option value="">' + esc(free.length ? t.choose_table : t.no_free_tables) + '</option>' +
            free.map(function (x) { return '<option value="' + esc(x.id) + '">' + esc(t.table) + ' ' + esc(x.number) + ' (' + esc(x.seats) + ' ' + esc(t.seats) + ')</option>'; }).join('');

        try {
            if (!menuCache) menuCache = (await api('/menu')).data;
            renderMenu();
        } catch (e) {
            toast(e.message);
        }
    });

    document.getElementById('createOrderBtn').addEventListener('click', async function () {
        const btn = this;
        const tableId = document.getElementById('orderTable').value;
        const items = Array.prototype.map.call(document.querySelectorAll('#menuList input[data-id]'), function (i) {
            return { menu_item_id: Number(i.dataset.id), quantity: Number(i.value) };
        }).filter(function (i) { return i.quantity > 0; });

        if (!tableId) { toast(t.pick_table); return; }
        if (!items.length) { toast(t.add_one_item); return; }

        btn.disabled = true;
        try {
            const created = await api('/orders', 'POST', { table_id: Number(tableId), items: items });
            if (document.getElementById('sendNow').checked) {
                await api('/orders/' + created.data.id + '/status', 'PATCH', { status: 'Sent' });
            }
            bootstrap.Modal.getInstance(document.getElementById('orderModal')).hide();
        } catch (e) {
            toast(e.message);
        }
        btn.disabled = false;
        load();
    });

    load();
    setInterval(load, 5000);
</script>
@endpush
