(function () {
    'use strict';

    var NOW_PLAYING_URL = 'now_playing.php';
    var EXTRA_URL = 'live_extra.php';
    var POLL_MS = 3000;
    var TICK_MS = 1000;
    var EXTRA_EVERY_N_POLLS = 6; // ~18s

    var state = {
        playing: false,
        isPlaying: false,
        progressMs: 0,
        durationMs: 0,
        lastSyncAt: 0,
        currentId: null,
    };
    var pollCount = 0;
    var stopped = false;

    function fmt(ms) {
        var totalSeconds = Math.max(0, Math.round(ms / 1000));
        var m = Math.floor(totalSeconds / 60);
        var s = totalSeconds % 60;
        return m + ':' + (s < 10 ? '0' : '') + s;
    }

    function setText(el, text) {
        if (el) el.textContent = text;
    }

    function applyToRoots(fn) {
        document.querySelectorAll('[data-np-root]').forEach(fn);
    }

    function renderEmpty() {
        applyToRoots(function (root) { root.classList.add('hidden'); });
        document.querySelectorAll('.js-now-playing-empty').forEach(function (el) { el.classList.remove('hidden'); });
    }

    function renderTrack(d) {
        document.querySelectorAll('.js-now-playing-empty').forEach(function (el) { el.classList.add('hidden'); });

        applyToRoots(function (root) {
            root.classList.remove('hidden');

            var img = root.querySelector('[data-np-image]');
            if (img && img.src !== d.image) img.src = d.image;

            var i18n = window.I18N || {};
            setText(root.querySelector('[data-np-status]'), d.is_playing ? (i18n.playing || 'Now Playing') : (i18n.paused || 'Paused'));

            var titleEl = root.querySelector('[data-np-title]');
            if (titleEl) {
                setText(titleEl, d.name);
                titleEl.href = d.url;
            }

            setText(root.querySelector('[data-np-artist]'), d.artist);
            setText(root.querySelector('[data-np-album]'), d.album);
            setText(root.querySelector('[data-np-device]'), d.device_name);
            setText(root.querySelector('[data-np-volume]'), d.volume_percent);

            var shuffleIcon = root.querySelector('[data-np-shuffle-icon]');
            if (shuffleIcon) shuffleIcon.classList.toggle('hidden', !d.shuffle);

            var repeatIcon = root.querySelector('[data-np-repeat-icon]');
            if (repeatIcon) repeatIcon.classList.toggle('hidden', d.repeat === 'off');
        });

        renderProgress();
    }

    function renderProgress() {
        var pct = state.durationMs > 0 ? Math.min(100, (state.progressMs / state.durationMs) * 100) : 0;
        applyToRoots(function (root) {
            var bar = root.querySelector('[data-np-progress-bar]');
            if (bar) bar.style.width = pct + '%';
            setText(root.querySelector('[data-np-progress-text]'), fmt(state.progressMs));
            setText(root.querySelector('[data-np-duration-text]'), fmt(state.durationMs));
        });
    }

    function fetchNowPlaying() {
        fetch(NOW_PLAYING_URL, { credentials: 'same-origin' })
            .then(function (r) {
                if (r.status === 401) { stopped = true; return null; }
                return r.json();
            })
            .then(function (d) {
                if (!d) return;
                if (!d.playing) {
                    state.playing = false;
                    renderEmpty();
                    return;
                }
                state.playing = true;
                state.isPlaying = d.is_playing;
                state.progressMs = d.progress_ms;
                state.durationMs = d.duration_ms;
                state.currentId = d.id;
                renderTrack(d);
            })
            .catch(function () { /* ağ hatasında sessizce bir sonraki denemeyi bekle */ });
    }

    function fetchExtra() {
        fetch(EXTRA_URL, { credentials: 'same-origin' })
            .then(function (r) { return r.status === 401 ? null : r.json(); })
            .then(function (d) {
                if (!d) return;
                renderQueue(d.queue || []);
                renderDevices(d.devices || []);
            })
            .catch(function () {});
    }

    function el(tag, className, text) {
        var e = document.createElement(tag);
        if (className) e.className = className;
        if (text !== undefined) e.textContent = text;
        return e;
    }

    function renderQueue(items) {
        var container = document.getElementById('live-queue-list');
        if (!container) return;
        container.innerHTML = '';

        if (!items.length) {
            container.appendChild(el('div', 'p-5 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800', (window.I18N || {}).queueEmpty || 'Nothing in queue.'));
            return;
        }

        items.forEach(function (q) {
            var row = el('div', 'flex items-center gap-3 p-2.5 bg-[#121215] border border-neutral-800/80 rounded-xl');
            var img = document.createElement('img');
            img.src = q.image || '';
            img.className = 'w-9 h-9 rounded-lg object-cover shrink-0';
            var textWrap = el('div', 'truncate');
            textWrap.appendChild(el('div', 'text-xs font-semibold text-neutral-200 truncate', q.name));
            textWrap.appendChild(el('div', 'text-[11px] text-neutral-500 truncate', q.artist));
            row.appendChild(img);
            row.appendChild(textWrap);
            container.appendChild(row);
        });
    }

    function deviceIconClass(type) {
        if (type === 'Smartphone') return 'fa-mobile-screen';
        if (type === 'Computer') return 'fa-laptop';
        return 'fa-speaker';
    }

    function renderDevices(items) {
        var container = document.getElementById('live-devices-list');
        if (!container) return;
        container.innerHTML = '';

        if (!items.length) {
            container.appendChild(el('div', 'p-5 text-center text-neutral-500 text-sm bg-[#121215] rounded-2xl border border-neutral-800', (window.I18N || {}).devicesEmpty || 'No connected devices found.'));
            return;
        }

        items.forEach(function (d) {
            var row = el('div', 'flex items-center justify-between p-3 bg-[#121215] border border-neutral-800/80 rounded-xl');
            var left = el('div', 'flex items-center gap-3');
            var icon = document.createElement('i');
            icon.className = 'fa-solid ' + deviceIconClass(d.type) + ' text-neutral-500';
            var info = el('div');
            info.appendChild(el('div', 'text-xs font-semibold text-neutral-200', d.name));
            info.appendChild(el('div', 'text-[11px] text-neutral-500', d.type));
            left.appendChild(icon);
            left.appendChild(info);
            row.appendChild(left);
            if (d.is_active) {
                row.appendChild(el('span', 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400 ring-1 ring-emerald-500/30', (window.I18N || {}).active || 'ACTIVE'));
            }
            container.appendChild(row);
        });
    }

    function tick() {
        if (state.playing && state.isPlaying) {
            state.progressMs = Math.min(state.durationMs, state.progressMs + TICK_MS);
            renderProgress();
        }
    }

    function poll() {
        if (stopped || document.hidden) return;
        fetchNowPlaying();
        pollCount++;
        if (pollCount % EXTRA_EVERY_N_POLLS === 0) fetchExtra();
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (!document.querySelector('[data-np-root]')) return;
        poll();
        fetchExtra();
        setInterval(poll, POLL_MS);
        setInterval(tick, TICK_MS);
    });

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) poll();
    });
})();
