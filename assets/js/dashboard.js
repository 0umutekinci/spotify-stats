(function () {
    'use strict';

    var chartInstances = {};
    var chartColors = ['#34d399', '#a78bfa', '#38bdf8', '#fbbf24', '#fb7185', '#4ade80', '#f472b6', '#60a5fa', '#facc15', '#c084fc', '#2dd4bf', '#f97316'];

    function initTabs() {
        var buttons = document.querySelectorAll('.nav-btn');
        var panels = document.querySelectorAll('.tab-panel');

        function showTab(tabId, updateHash) {
            var found = false;
            panels.forEach(function (p) {
                if (p.id === 'tab-' + tabId) {
                    p.classList.remove('hidden');
                    found = true;
                } else {
                    p.classList.add('hidden');
                }
            });
            if (!found) return;

            buttons.forEach(function (b) {
                b.classList.toggle('nav-btn-active', b.dataset.tab === tabId);
            });

            if (updateHash !== false) {
                history.replaceState(null, '', '#' + tabId);
            }

            syncRangeLinks();
            renderChartsForTab(tabId);
        }

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                showTab(btn.dataset.tab, true);
            });
        });

        var initial = (location.hash || '').replace('#', '');
        var valid = Array.prototype.some.call(panels, function (p) { return p.id === 'tab-' + initial; });
        showTab(valid ? initial : 'overview', false);
    }

    function syncRangeLinks() {
        var hash = location.hash || '';
        document.querySelectorAll('.range-link').forEach(function (a) {
            var base = a.getAttribute('href').split('#')[0];
            a.setAttribute('href', base + hash);
        });
    }

    function initRevealMore() {
        var i18n = window.I18N || {};
        document.querySelectorAll('.reveal-toggle').forEach(function (btn) {
            btn.dataset.showLabel = btn.textContent;
            btn.addEventListener('click', function () {
                var group = btn.dataset.targetGroup;
                var items = document.querySelectorAll('[data-group="' + group + '"].reveal-more');
                var isHidden = items.length && items[0].classList.contains('hidden');
                items.forEach(function (el) { el.classList.toggle('hidden', !isHidden); });
                btn.textContent = isHidden ? (i18n.showLess || 'Show Less') : btn.dataset.showLabel;
            });
        });
    }

    function baseChartOptions(extra) {
        return Object.assign({
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false, labels: { color: '#a1a1aa' } },
                tooltip: {
                    backgroundColor: '#18181b',
                    borderColor: '#27272a',
                    borderWidth: 1,
                    titleColor: '#fff',
                    bodyColor: '#d4d4d8',
                    padding: 10,
                }
            }
        }, extra || {});
    }

    function makeChart(canvasId, config) {
        var el = document.getElementById(canvasId);
        if (!el || chartInstances[canvasId]) return;
        chartInstances[canvasId] = new Chart(el.getContext('2d'), config);
    }

    function renderChartsForTab(tabId) {
        var d = window.DASHBOARD_DATA || {};

        if (tabId === 'overview') {
            if (d.genre) {
                makeChart('chart-genre-overview', {
                    type: 'doughnut',
                    data: {
                        labels: d.genre.labels.slice(0, 8),
                        datasets: [{ data: d.genre.values.slice(0, 8), backgroundColor: chartColors, borderColor: '#09090b', borderWidth: 2 }]
                    },
                    options: baseChartOptions({ plugins: { legend: { display: true, position: 'right', labels: { color: '#a1a1aa', boxWidth: 10, font: { size: 10 } } } } })
                });
            }
            if (d.decade) {
                makeChart('chart-decade-overview', {
                    type: 'bar',
                    data: { labels: d.decade.labels, datasets: [{ data: d.decade.values, backgroundColor: '#34d399', borderRadius: 6 }] },
                    options: baseChartOptions({ scales: { x: { ticks: { color: '#71717a' }, grid: { display: false } }, y: { ticks: { color: '#71717a', precision: 0 }, grid: { color: '#1f1f23' } } } })
                });
            }
        }

        if (tabId === 'artists' && d.popularity) {
            makeChart('chart-popularity', {
                type: 'bar',
                data: {
                    labels: d.popularity.labels,
                    datasets: [{ data: d.popularity.values, backgroundColor: '#a78bfa', borderRadius: 6 }]
                },
                options: baseChartOptions({ scales: { x: { ticks: { color: '#71717a' }, grid: { display: false } }, y: { ticks: { color: '#71717a', precision: 0 }, grid: { color: '#1f1f23' } } } })
            });
        }

        if (tabId === 'mood') {
            if (d.genre) {
                makeChart('chart-genre-full', {
                    type: 'bar',
                    data: {
                        labels: d.genre.labels.slice(0, 12),
                        datasets: [{ data: d.genre.values.slice(0, 12), backgroundColor: chartColors, borderRadius: 6 }]
                    },
                    options: baseChartOptions({
                        indexAxis: 'y',
                        scales: { x: { ticks: { color: '#71717a', precision: 0 }, grid: { color: '#1f1f23' } }, y: { ticks: { color: '#a1a1aa' }, grid: { display: false } } }
                    })
                });
            }
            if (d.mood) {
                makeChart('chart-mood-radar', {
                    type: 'radar',
                    data: {
                        labels: d.mood.labels,
                        datasets: [{
                            label: 'Ortalama',
                            data: d.mood.values,
                            backgroundColor: 'rgba(52, 211, 153, 0.15)',
                            borderColor: '#34d399',
                            pointBackgroundColor: '#34d399',
                        }]
                    },
                    options: baseChartOptions({
                        scales: {
                            r: {
                                min: 0, max: 1,
                                ticks: { display: false, backdropColor: 'transparent' },
                                grid: { color: '#27272a' },
                                angleLines: { color: '#27272a' },
                                pointLabels: { color: '#a1a1aa', font: { size: 10 } }
                            }
                        }
                    })
                });
            }
            if (d.decade) {
                makeChart('chart-decade-full', {
                    type: 'bar',
                    data: { labels: d.decade.labels, datasets: [{ data: d.decade.values, backgroundColor: '#38bdf8', borderRadius: 6 }] },
                    options: baseChartOptions({ scales: { x: { ticks: { color: '#71717a' }, grid: { display: false } }, y: { ticks: { color: '#71717a', precision: 0 }, grid: { color: '#1f1f23' } } } })
                });
            }
        }

        if (tabId === 'history' && d.hourly) {
            makeChart('chart-hourly', {
                type: 'bar',
                data: { labels: d.hourly.labels, datasets: [{ data: d.hourly.values, backgroundColor: '#fbbf24', borderRadius: 4 }] },
                options: baseChartOptions({ scales: { x: { ticks: { color: '#71717a', maxRotation: 0, autoSkip: true, font: { size: 9 } }, grid: { display: false } }, y: { ticks: { color: '#71717a', precision: 0 }, grid: { color: '#1f1f23' } } } })
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        initTabs();
        initRevealMore();
    });
})();
