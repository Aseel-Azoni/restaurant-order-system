// Small helpers shared by the waiter and chef pages.
// The pages talk to this service's own REST API with the user's Bearer token.
(function () {
    var cfg = window.ORDER_UI;

    window.esc = function (s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    };

    window.api = async function (path, method, body) {
        var res = await fetch(cfg.apiBase + path, {
            method: method || 'GET',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + cfg.token
            },
            body: body ? JSON.stringify(body) : null
        });

        if (res.status === 401) {            // token expired or revoked: log in again
            window.location = cfg.reloginUrl;
            throw new Error('Unauthenticated');
        }

        var json = await res.json().catch(function () { return {}; });

        if (!res.ok) {
            var err = new Error(json.message || cfg.t.error_generic);
            err.status = res.status;
            throw err;
        }

        return json;
    };

    var lastToast = '';
    window.toast = function (msg, type) {
        var isErr = !type || type === 'danger';
        if (isErr) {
            if (msg === lastToast) return;    // do not repeat the same error every refresh
            lastToast = msg;
        }
        var box = document.getElementById('toastBox');
        var el = document.createElement('div');
        el.className = 'alert alert-' + (type || 'danger') + ' shadow-sm py-2';
        el.textContent = msg;
        box.appendChild(el);
        setTimeout(function () { el.remove(); if (isErr) lastToast = ''; }, 4000);
    };

    window.badge = function (status) {
        var label = (cfg.t.statuses && cfg.t.statuses[status]) || status;
        return '<span class="status-badge status-' + String(status).toLowerCase() + '">' + esc(label) + '</span>';
    };

    window.minutesAgo = function (iso) {
        if (!iso) return '';
        var n = Math.max(0, Math.round((Date.now() - new Date(iso).getTime()) / 60000));
        return n < 1 ? cfg.t.just_now : cfg.t.minutes_ago.replace(':n', n);
    };

    window.money = function (v) { return Number(v || 0).toFixed(2); };
})();
