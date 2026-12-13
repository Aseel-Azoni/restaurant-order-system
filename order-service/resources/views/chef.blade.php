@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h3 class="mb-0">{{ __('app.chef_dashboard') }}</h3>
        <span class="refresh-note"><i class="bi bi-arrow-repeat"></i> {{ __('app.auto_refresh') }}</span>
    </div>

    <div class="row g-3 mb-4" id="cards"></div>

    <h5 class="mb-3">{{ __('app.kitchen_board') }}</h5>
    <div class="kanban" id="board"></div>
</div>
@endsection

@push('scripts')
<script>
    window.ORDER_UI = {
        token: @json($token),
        apiBase: @json(url('/api')),
        reloginUrl: @json(route('relogin')),
        t: @json(trans('app'))
    };
</script>
<script src="{{ asset('js/order-ui.js') }}"></script>
<script>
    const t = ORDER_UI.t;
    const columns = [
        { key: 'New',       title: t.new_tickets, cls: 'st-new' },
        { key: 'Preparing', title: t.preparing,   cls: 'st-preparing' },
        { key: 'Ready',     title: t.ready,       cls: 'st-ready' }
    ];

    function cardHtml(icon, label, value) {
        return '<div class="col-sm-6 col-lg"><div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">' +
            '<span class="icon"><i class="bi ' + icon + '"></i></span>' +
            '<div><div class="text-muted small">' + esc(label) + '</div><div class="value">' + esc(value) + '</div></div>' +
            '</div></div></div>';
    }

    const LATE_MINUTES = 10;

    function isLate(tk) {
        if (tk.status === 'Ready' || !tk.created_at) return false;
        return (Date.now() - new Date(tk.created_at).getTime()) / 60000 >= LATE_MINUTES;
    }

    function ticketHtml(tk, col) {
        const o = tk.order || {};
        const late = isLate(tk);
        const items = (o.items || []).map(function (i) {
            return '<li><span>' + esc(i.name) +
                (i.notes ? '<span class="note">' + esc(i.notes) + '</span>' : '') +
                '</span><strong>x' + esc(i.quantity) + '</strong></li>';
        }).join('');

        let action = '';
        if (tk.status === 'New') {
            action = '<button class="btn btn-sm btn-primary w-100" data-id="' + tk.id + '" data-to="Preparing"><i class="bi bi-play-fill"></i> ' + esc(t.start) + '</button>';
        } else if (tk.status === 'Preparing') {
            action = '<button class="btn btn-sm btn-primary w-100" data-id="' + tk.id + '" data-to="Ready"><i class="bi bi-check2-circle"></i> ' + esc(t.mark_ready) + '</button>';
        }

        return '<div class="ticket-card ' + col.cls + (late ? ' late' : '') + '">' +
            '<div class="ticket-head"><span class="num">#' + esc(o.id) + ' &middot; ' + esc(t.table) + ' ' + esc(o.table ? o.table.number : '-') + '</span>' +
            '<small class="' + (late ? 'late-tag' : 'text-muted') + '"><i class="bi bi-clock' + (late ? '-history' : '') + '"></i> ' +
            esc(minutesAgo(tk.created_at)) + (late ? ' &middot; ' + esc(t.late) : '') + '</small></div>' +
            '<ul class="ticket-items">' + items + '</ul>' + action + '</div>';
    }

    function render(stats, tickets) {
        document.getElementById('cards').innerHTML =
            cardHtml('bi-inbox', t.new_tickets, stats.new) +
            cardHtml('bi-fire', t.preparing, stats.preparing) +
            cardHtml('bi-bell', t.ready, stats.ready) +
            cardHtml('bi-check2-all', t.completed_today, stats.completed_today) +
            cardHtml('bi-stopwatch', t.avg_prep_time, stats.average_prep_minutes);

        // a Ready ticket stays on the board only until the waiter serves the order
        const visible = tickets.filter(function (tk) {
            return tk.status !== 'Ready' || (tk.order && tk.order.status === 'Ready');
        });

        document.getElementById('board').innerHTML = columns.map(function (col) {
            const list = visible.filter(function (tk) { return tk.status === col.key; });
            return '<div class="kanban-col"><h6><span>' + esc(col.title) + '</span><span class="count">' + list.length + '</span></h6>' +
                (list.length ? list.map(function (tk) { return ticketHtml(tk, col); }).join('')
                             : '<div class="empty-state"><i class="bi bi-inbox"></i>' + esc(t.empty_column) + '</div>') +
                '</div>';
        }).join('');
    }

    async function load() {
        try {
            const res = await Promise.all([api('/tickets/stats'), api('/tickets')]);
            render(res[0], res[1].data);
        } catch (e) {
            toast(e.message);
        }
    }

    document.getElementById('board').addEventListener('click', async function (ev) {
        const btn = ev.target.closest('button[data-id]');
        if (!btn) return;
        btn.disabled = true;
        try {
            await api('/tickets/' + btn.dataset.id + '/status', 'PATCH', { status: btn.dataset.to });
            toast(t.ticket_updated, 'success');
        } catch (e) {
            toast(e.message);
        }
        load();
    });

    load();
    setInterval(load, 5000);
</script>
@endpush
