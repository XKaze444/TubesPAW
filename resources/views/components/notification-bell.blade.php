@php $unreadCount = auth()->user()->unreadNotifications()->count(); @endphp

<div class="notif-bell" id="notifBell">
    <button type="button" class="notif-bell-btn" id="notifBellBtn"
            aria-label="Notifikasi" aria-haspopup="true"
            aria-expanded="false" aria-controls="notifPanel">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="1.8"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
            <path d="M10 21h4"/>
        </svg>
        <span class="notification-badge" id="notifBadge" @if (! $unreadCount) hidden @endif>
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
        </span>
    </button>

    <div class="notif-panel" id="notifPanel" role="dialog" aria-label="Notifikasi" hidden>
        <div class="notif-panel-head">Notifikasi</div>
        <ul class="notif-panel-list" id="notifList"></ul>
        <a class="notif-panel-all" href="{{ route('notifications.index') }}">Lihat semua notifikasi</a>
    </div>
</div>

<script>
(function () {
    var wrap  = document.getElementById('notifBell');
    var btn   = document.getElementById('notifBellBtn');
    var panel = document.getElementById('notifPanel');
    var list  = document.getElementById('notifList');
    var badge = document.getElementById('notifBadge');
    if (!wrap || !btn || !panel) return;

    var url = @json(route('notifications.latest'));

    function setBadge(n) {
        badge.hidden = n < 1;
        badge.textContent = n > 99 ? '99+' : n;
    }

    function state(text) {
        list.innerHTML = '';
        var li = document.createElement('li');
        li.className = 'notif-panel-state';
        li.textContent = text;
        list.appendChild(li);
    }

    function render(items) {
        list.innerHTML = '';
        items.forEach(function (n) {
            var li = document.createElement('li');
            li.className = 'notif-panel-item' + (n.unread ? ' is-unread' : '');

            var a = document.createElement('a');
            a.href = n.url;

            var dot = document.createElement('span');
            dot.className = 'notif-panel-dot';
            dot.setAttribute('aria-hidden', 'true');

            var text  = document.createElement('span');
            text.className = 'notif-panel-text';

            var title = document.createElement('span');
            title.className = 'notif-panel-title';
            title.textContent = n.title;

            var time = document.createElement('span');
            time.className = 'notif-panel-time';
            time.textContent = n.time;

            text.appendChild(title);
            text.appendChild(time);
            a.appendChild(dot);
            a.appendChild(text);
            li.appendChild(a);
            list.appendChild(li);
        });
    }

    function load() {
        state('Memuat…');
        fetch(url, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        })
            .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
            .then(function (data) {
                setBadge(data.unread_count);
                if (data.items.length) { render(data.items); } else { state('Belum ada notifikasi.'); }
            })
            .catch(function () { state('Gagal memuat notifikasi.'); });
    }

    function setOpen(open) {
        panel.hidden = !open;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) load();
    }

    btn.addEventListener('click', function () { setOpen(panel.hidden); });

    document.addEventListener('click', function (e) {
        if (!panel.hidden && !wrap.contains(e.target)) setOpen(false);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !panel.hidden) { setOpen(false); btn.focus(); }
    });
})();
</script>