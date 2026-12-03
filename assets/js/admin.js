(function($) {
    'use strict';

    var rtWa = window.rtWaAnalytics || {};

    function rtWaAjaxError() {
        alert(rtWaAnalytics.i18n.requestFailed || rtWaAnalytics.i18n.error);
    }

    $(function() {
        initNavigation();
        initCharts();
        initChartToggles();
        initDatePicker();
        initSearch();
        initExport();
        initTablePagination();
        initLeads();
        initCopyApiKey();
        initFilterToggle();
        initAudienceToggle();
        initAutoDetect();
        initApiKeyValidation();
        initApiKeySelection();
        initApiKeyDelete();
        initApiKeyRevoke();
        initConfirmActions();
        initApiKeyToggle();
        initUtmModal();
        initUtmLinks();
    });

    function initNavigation() {
        var currentPage = getCurrentPage();

        if (currentPage) {
            activateNav(currentPage);
            showPage(currentPage);
        }

        $('.rt-wa-nav-item').on('click', function(e) {
            e.preventDefault();
            var page = $(this).data('page');
            if (!page) return;

            activateNav(page);
            showPage(page);

            var url = new URL(window.location.href);
            url.searchParams.set('page', page);
            window.history.pushState({}, '', url.toString());
        });

        $(window).on('popstate', function() {
            var page = getCurrentPage();
            if (page) {
                activateNav(page);
                showPage(page);
            }
        });
    }

    function getCurrentPage() {
        var params = new URLSearchParams(window.location.search);
        var page = params.get('page');
        if (!page) return 'whatsapp-clicks';

        var pageMap = {
            'zaaed-wa-dashboard': 'dashboard',
            'zaaed-wa-signal': 'whatsapp-clicks',
            'zaaed-wa-leads': 'leads',
            'zaaed-wa-conversions': 'conversions',
            'zaaed-wa-analytics-page': 'analytics',
            'zaaed-wa-settings': 'settings'
        };

        return pageMap[page] || 'whatsapp-clicks';
    }

    function activateNav(page) {
        $('.rt-wa-nav-item').removeClass('active');
        $('.rt-wa-nav-item[data-page="' + page + '"]').addClass('active');
    }

    function showPage(page) {
        var $target = $('#rt-wa-page-' + page);
        if (!$target.length) return;
        $('.rt-wa-page').removeClass('active');
        $target.addClass('active');
    }

    function initCharts() {
        if (typeof Chart === 'undefined') return;

        $('.rt-wa-chart-container').each(function() {
            var $container = $(this);
            var type = $container.data('chart-type');
            var labels = $container.data('labels') || [];
            var values = $container.data('values') || [];

            if (!type || !labels.length) return;

            var config = getChartConfig(type, labels, values, $container.data());
            if (config) {
                bindChartUrlClick($container, config);
                new Chart($container.find('canvas'), config);
            }
        });

        if ($('#rt-wa-traffic-chart').length) {
            renderTrafficChart('rt-wa-traffic-chart');
        }
        if ($('#rt-wa-sessions-chart').length) {
            renderLineChart('rt-wa-sessions-chart', rtWaAnalytics.i18n.conversations);
        }
        if ($('#rt-wa-analytics-traffic-chart').length) {
            renderTrafficChart('rt-wa-analytics-traffic-chart');
        }
        if ($('#rt-wa-dashboard-traffic-chart').length) {
            renderTrafficChart(
                'rt-wa-dashboard-traffic-chart',
                rtWa.i18n.waSignals || 'WA Signals',
                rtWa.i18n.conversations || 'Conversations'
            );
        }
    }

    function renderLineChart(canvasId, label) {
        var $canvas = $('#' + canvasId);
        if (!$canvas.length || typeof Chart === 'undefined') return;

        rtWa.charts = rtWa.charts || {};

        var ctx = $canvas[0].getContext('2d');
        var chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: $canvas.data('labels') || [],
                datasets: [lineDataset(label, $canvas.data('values') || [])]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11, family: 'Inter' } } },
                    y: { grid: { color: 'rgba(0,0,0,0.04)' }, beginAtZero: true, ticks: { font: { size: 11, family: 'Inter' } } }
                }
            }
        });
        rtWa.charts[canvasId] = chart;
    }

    function renderTrafficChart(canvasId, primaryLabel, secondaryLabel) {
        var $canvas = $('#' + canvasId);
        if (!$canvas.length || typeof Chart === 'undefined') return;

        primaryLabel = primaryLabel || rtWaAnalytics.i18n.trafficFlow;
        secondaryLabel = secondaryLabel || rtWaAnalytics.i18n.waSignals;

        rtWa.charts = rtWa.charts || {};

        var ctx = $canvas[0].getContext('2d');
        var chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: $canvas.data('labels') || [],
                datasets: [
                    lineDataset(primaryLabel, $canvas.data('values') || []),
                    lineDataset(secondaryLabel, $canvas.data('wa-values') || [], '#10B981', 'rgba(16, 185, 129, 0.08)')
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        align: 'end',
                        labels: { usePointStyle: true, boxWidth: 8, font: { size: 12, family: 'Inter' } }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11, family: 'Inter' } } },
                    y: { grid: { color: 'rgba(0,0,0,0.04)' }, beginAtZero: true, ticks: { font: { size: 11, family: 'Inter' } } }
                }
            }
        });
        rtWa.charts[canvasId] = chart;
    }

    function lineDataset(label, values, borderColor, backgroundColor) {
        borderColor = borderColor || '#004ac6';
        backgroundColor = backgroundColor || 'rgba(0, 74, 198, 0.08)';
        return {
            label: label,
            data: values,
            borderColor: borderColor,
            backgroundColor: backgroundColor,
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointRadius: 3,
            pointBackgroundColor: borderColor
        };
    }

    function initChartToggles() {
        $('.rt-wa-chart-toggle').on('click', function() {
            var $group = $(this).closest('.rt-wa-chart-toggles');
            var chartId = $group.data('chart-target') || 'rt-wa-traffic-chart';
            var mode = $(this).data('chart-toggle');
            var chart = (rtWa.charts || {})[chartId];
            if (!chart) return;

            var trafficHidden = true;
            var waHidden = true;
            if (mode === 'traffic') {
                trafficHidden = false;
            } else if (mode === 'wa') {
                waHidden = false;
            } else {
                trafficHidden = false;
                waHidden = false;
            }

            if (chart.data.datasets[0]) chart.data.datasets[0].hidden = trafficHidden;
            if (chart.data.datasets[1]) chart.data.datasets[1].hidden = waHidden;

            $(this).addClass('active').siblings().removeClass('active');
            chart.update();
        });
    }

    function getChartConfig(type, labels, values, data) {
        var configs = {
            line: {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: data.label || '',
                        data: values,
                        borderColor: '#004ac6',
                        backgroundColor: 'rgba(0, 74, 198, 0.08)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false } },
                        y: { grid: { color: 'rgba(0,0,0,0.04)' }, beginAtZero: true }
                    }
                }
            },
            doughnut: {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: ['#004ac6', '#1d42d6', '#dae2fd', '#bec6e0', '#3f5eef']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { font: { size: 12, family: 'Inter' } } } }
                }
            },
            bar: {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: data.label || '',
                        data: values,
                        backgroundColor: '#004ac6',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false } },
                        y: { grid: { color: 'rgba(0,0,0,0.04)' }, beginAtZero: true }
                    }
                }
            },
            hbar: {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: data.label || '',
                        data: values,
                        backgroundColor: '#004ac6',
                        borderRadius: 4,
                        maxBarThickness: 22
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: { legend: { display: false }, tooltip: { callbacks: { label: function(context) { return context.parsed.x + ' ' + (data.label || ''); } } } },
                    scales: {
                        x: { grid: { color: 'rgba(0,0,0,0.04)' }, beginAtZero: true, ticks: { precision: 0 } },
                        y: { grid: { display: false } }
                    }
                }
            }
        };

        return configs[type] || null;
    }

    function bindChartUrlClick($container, config) {
        var urls = $container.data('urls') || [];
        if (!urls.length || typeof Chart === 'undefined') return;

        config.options = config.options || {};
        config.options.onClick = function(event, elements) {
            if (!elements || !elements.length) return;
            var index = elements[0].index;
            var url = urls[index];
            if (url) {
                window.open(url, '_blank', 'noopener,noreferrer');
            }
        };
    }

    function initDatePicker() {
        var $filter = $('.rt-wa-date-filter');
        if (!$filter.length) return;

        var minDate = $filter.data('min-date') || '2019-01-01';

        $('.rt-wa-date-filter-btn').on('click', function(e) {
            e.stopPropagation();
            $filter.toggleClass('open');
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('.rt-wa-date-filter').length) {
                $filter.removeClass('open');
            }
        });

        $(document).on('keydown.rtWaDatePicker', function(e) {
            if (e.key === 'Escape') {
                $filter.removeClass('open');
            }
        });

        var from = $filter.data('from') || '';
        var to = $filter.data('to') || '';
        setDateMode(detectDateMode(from, to));

        $('.rt-wa-date-mode').on('click', function() {
            setDateMode($(this).data('mode'));
        });

        $('.rt-wa-date-preset').on('click', function(e) {
            e.preventDefault();
            $('.rt-wa-date-preset').removeClass('active');
            $(this).addClass('active');
            var range = presetDateRange($(this).data('preset'), minDate);
            if (range) {
                applyDateRange(range.from, range.to);
            }
        });

        $('.rt-wa-date-apply').on('click', function() {
            applyCurrentDateMode();
        });

        $('.rt-wa-date-clear').on('click', function() {
            clearDateRange();
        });
    }

    function setDateMode(mode) {
        $('.rt-wa-date-mode').removeClass('active');
        $('.rt-wa-date-mode[data-mode="' + mode + '"]').addClass('active');
        $('.rt-wa-date-inputs').hide();
        $('.rt-wa-date-inputs-' + mode).show();
    }

    function getActiveDateMode() {
        var active = $('.rt-wa-date-mode.active').data('mode');
        return active || 'range';
    }

    function detectDateMode(from, to) {
        if (!from || !to) return 'range';
        if (from === to) return 'day';
        var fm = from.slice(0, 7);
        var tm = to.slice(0, 7);
        if (fm === tm && from.slice(8) === '01' && to === monthEnd(fm)) return 'month';
        if (from.slice(0, 4) === to.slice(0, 4) && from.slice(5) === '01-01' && to.slice(5) === '12-31') return 'year';
        return 'range';
    }

    function fmtDate(d) {
        var m = String(d.getMonth() + 1).padStart(2, '0');
        var dd = String(d.getDate()).padStart(2, '0');
        return d.getFullYear() + '-' + m + '-' + dd;
    }

    function shiftDate(iso, days) {
        var p = String(iso).split('-');
        var d = new Date(+p[0], +p[1] - 1, +p[2] + days);
        return fmtDate(d);
    }

    function todayIso() {
        return fmtDate(new Date());
    }

    function monthEnd(ym) {
        var p = ym.split('-');
        var d = new Date(+p[0], +p[1], 0);
        return fmtDate(d);
    }

    function presetDateRange(name, minDate) {
        var today = todayIso();
        switch (name) {
            case 'today':
                return { from: today, to: today };
            case 'yesterday': {
                var y = shiftDate(today, -1);
                return { from: y, to: y };
            }
            case 'last7':
                return { from: shiftDate(today, -6), to: today };
            case 'last30':
                return { from: shiftDate(today, -29), to: today };
            case 'month': {
                var ym = today.slice(0, 7);
                return { from: ym + '-01', to: monthEnd(ym) };
            }
            case 'year': {
                var year = today.slice(0, 4);
                return { from: year + '-01-01', to: year + '-12-31' };
            }
            case 'all':
                return { from: minDate || '2019-01-01', to: today };
        }
        return null;
    }

    function applyCurrentDateMode() {
        var mode = getActiveDateMode();
        var from, to;

        if (mode === 'range') {
            from = $('#rt-wa-dp-from').val();
            to = $('#rt-wa-dp-to').val();
        } else if (mode === 'day') {
            from = to = $('#rt-wa-dp-day').val();
        } else if (mode === 'month') {
            var ym = $('#rt-wa-dp-month').val();
            if (!ym) return;
            from = ym + '-01';
            to = monthEnd(ym);
        } else if (mode === 'year') {
            var y = $('#rt-wa-dp-year').val();
            if (!y) return;
            from = y + '-01-01';
            to = y + '-12-31';
        }

        if (from && to) {
            applyDateRange(from, to);
        }
    }

    function applyDateRange(from, to) {
        if (!from || !to) return;
        if (from > to) {
            var t = from;
            from = to;
            to = t;
        }
        setCookie('rt_wa_admin_date_range', JSON.stringify({ from: from, to: to }), 365);
        var url = new URL(window.location.href);
        url.searchParams.set('date_from', from);
        url.searchParams.set('date_to', to);
        url.searchParams.delete('paged');
        window.location.href = url.toString();
    }

    function clearDateRange() {
        eraseCookie('rt_wa_admin_date_range');
        var url = new URL(window.location.href);
        url.searchParams.delete('date_from');
        url.searchParams.delete('date_to');
        url.searchParams.delete('paged');
        window.location.href = url.toString();
    }

    function setCookie(name, value, days) {
        var d = new Date();
        d.setTime(d.getTime() + (days * 864e5));
        document.cookie = name + '=' + encodeURIComponent(value) + '; expires=' + d.toUTCString() + '; path=/; SameSite=Lax';
    }

    function eraseCookie(name) {
        document.cookie = name + '=; Max-Age=0; path=/; SameSite=Lax';
    }

    function initSearch() {
        var searchTimeout;
        var $input = $('.rt-wa-search-input');
        if (!$input.length) return;

        var $container = $('<div class="rt-wa-search-results"></div>');
        $input.closest('[style*="position:relative"]').append($container);

        $input.on('input', function() {
            clearTimeout(searchTimeout);
            var query = $input.val().trim();
            if (query.length < 2) {
                $container.hide();
                return;
            }

            searchTimeout = setTimeout(function() {
                $.ajax({
                    url: rtWaAnalytics.ajaxUrl,
                    method: 'POST',
                    data: {
                        action: 'rt_wa_search_data',
                        nonce: rtWaAnalytics.nonce,
                        query: query
                    },
                    success: function(response) {
                        if (response.success) {
                            renderSearchResults(response.data, $container, query);
                        } else {
                            $container.hide();
                        }
                    },
                    error: function() {
                        $container.hide();
                    }
                });
            }, 500);
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('.rt-wa-search-input, .rt-wa-search-results, .rt-wa-search-results *').length) {
                $container.hide();
            }
        });
    }

    function renderSearchResults(data, $container, query) {
        var adminUrl = rtWaAnalytics.ajaxUrl.replace('admin-ajax.php', 'admin.php');
        var html = '<div class="rt-wa-search-inner">';
        var hasResults = false;

        if (data.visitors && data.visitors.length) {
            hasResults = true;
            html += '<div class="rt-wa-search-section"><div class="rt-wa-search-section-title">' + (rtWaAnalytics.i18n.visitorsSection || 'Visitors (%d)').replace('%d', data.visitors.length) + '</div>';
            $.each(data.visitors, function(i, v) {
                html += '<a href="' + adminUrl + '?page=zaaed-wa-signal&visitor=' + encodeURIComponent(v.uuid) + '" class="rt-wa-search-item">';
                html += '<span class="rt-wa-search-item-primary">' + escText(v.uuid) + '</span>';
                html += '<span class="rt-wa-search-item-secondary">' + (v.country ? escText(v.country) + ' &middot; ' : '') + (v.device ? escText(v.device) : '') + '</span>';
                html += '</a>';
            });
            html += '</div>';
        }

        if (data.events && data.events.length) {
            hasResults = true;
            html += '<div class="rt-wa-search-section"><div class="rt-wa-search-section-title">' + (rtWaAnalytics.i18n.eventsSection || 'Events (%d)').replace('%d', data.events.length) + '</div>';
            $.each(data.events, function(i, e) {
                if (e.event_type === 'whatsapp_click') {
                    html += '<a href="' + adminUrl + '?page=zaaed-wa-signal&event_id=' + encodeURIComponent(e.id) + '" class="rt-wa-search-item">';
                } else {
                    html += '<div class="rt-wa-search-item">';
                }
                html += '<span class="rt-wa-search-item-primary">' + escText(e.event_type) + '</span>';
                html += '<span class="rt-wa-search-item-secondary">' + escText(e.page_url || '') + '</span>';
                if (e.event_type === 'whatsapp_click') {
                    html += '</a>';
                } else {
                    html += '</div>';
                }
            });
            html += '</div>';
        }

        if (!hasResults) {
                html += '<div class="rt-wa-search-empty">' + (rtWaAnalytics.i18n.noResultsFor || 'No results found for "%s"').replace('%s', escText(query)) + '</div>';
        }

        html += '</div>';
        $container.html(html).show();
    }

    function initExport() {
        $('.rt-wa-export-btn').on('click', function(e) {
            e.preventDefault();

            var table = $(this).data('table') || '';
            var url = new URL(window.location.href);
            url.searchParams.set('export', table);
            url.searchParams.set('_wpnonce', rtWaAnalytics.nonce);

            window.location.href = url.toString();
        });
    }

    function initTablePagination() {
        $(document).on('change', '.rt-wa-show-select', function() {
            var section = $(this).data('section');
            var limit = parseInt($(this).val(), 10);
            loadTableRows(section, limit, 1);
        });

        $(document).on('click', '.rt-wa-page-link', function(e) {
            e.preventDefault();
            if ($(this).hasClass('disabled') || $(this).hasClass('active')) return;

            var $panel = $(this).closest('.rt-wa-table-panel');
            var section = $panel.data('rt-wa-table');
            var limit = parseInt($panel.find('.rt-wa-show-select').val(), 10);
            var page = parseInt($(this).data('page'), 10);
            loadTableRows(section, limit, page);
        });

        $(document).on('change', '.rt-wa-per-page', function() {
            var value = $(this).val();
            var url = new URL(window.location.href);
            url.searchParams.set('per_page', value);
            url.searchParams.delete('paged');
            window.location.href = url.toString();
        });
    }

    function loadTableRows(section, limit, page) {
        if (section === 'leads') {
            loadLeadTableRows(limit, page);
            return;
        }

        fetchTableRows({
            action: 'rt_wa_get_table',
            section: section,
            limit: limit,
            page: page,
            onSuccess: function(response) {
                if (section === 'events' && rtWaAnalytics.i18n.lastWaClicks) {
                    var $badge = $('.rt-wa-events-badge');
                    if ($badge.length) {
                        $badge.text(rtWaAnalytics.i18n.lastWaClicks.replace('%s', String(response.data.limit)));
                    }
                }
            }
        });
    }

    function fetchTableRows(options) {
        var $panel = $('.rt-wa-table-panel[data-rt-wa-table="' + options.section + '"]');
        if (!$panel.length) return;

        var params = new URLSearchParams(window.location.search);

        $panel.addClass('loading');

        $.ajax({
            url: rtWaAnalytics.ajaxUrl,
            method: 'POST',
            data: $.extend({
                action: options.action,
                nonce: rtWaAnalytics.nonce,
                section: options.section,
                limit: options.limit,
                page: options.page,
                date_from: params.get('date_from') || '',
                date_to: params.get('date_to') || ''
            }, options.extra || {}),
            success: function(response) {
                if (!response.success) return;
                $panel.find('tbody').replaceWith('<tbody>' + response.data.rows_html + '</tbody>');
                $panel.find('.rt-wa-pagination').html(response.data.pagination_html);
                $panel.find('.rt-wa-show-select').val(String(response.data.limit));
                if (options.onSuccess) options.onSuccess(response);
            },
            error: function() {
                rtWaAjaxError();
            },
            complete: function() {
                $panel.removeClass('loading');
            }
        });
    }

    function initCopyApiKey() {
        $(document).on('click', '.rt-wa-copy-new-key', function() {
            var $btn = $(this);
            var key = $btn.data('key');
            copyToClipboard(key, function() {
                flashCopied(
                    $btn,
                    '<span class="dashicons dashicons-yes" style="font-size:16px;width:16px;height:16px;"></span> ' + rtWaAnalytics.i18n.copied,
                    '<span class="dashicons dashicons-clipboard" style="font-size:16px;width:16px;height:16px;"></span> ' + rtWaAnalytics.i18n.copyLink
                );
                var $input = $('#rt-wa-new-api-key');
                $input.val(key.substring(0, 3) + '*****');
                $input.data('masked', true);
                $('.rt-wa-toggle-key-btn').html('<span class="dashicons dashicons-visibility" style="font-size:14px;width:14px;height:14px;"></span> ' + rtWaAnalytics.i18n.show);
            });
        });

        $(document).on('click', '.rt-wa-copy-key-btn', function() {
            var $btn = $(this);
            var key = $btn.data('key');
            copyToClipboard(key, function() {
                flashCopied($btn, '<span class="dashicons dashicons-yes" style="font-size:12px;width:12px;height:12px;color:var(--rt-success);"></span>');
            });
        });
    }

    function flashCopied($btn, feedbackHtml, resetHtml) {
        var original = (resetHtml === undefined) ? $btn.html() : resetHtml;
        $btn.html(feedbackHtml);
        setTimeout(function() {
            $btn.html(original);
        }, 2000);
    }

    function copyToClipboard(text, callback) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(callback).catch(function() {
                fallbackCopy(text, callback);
            });
        } else {
            fallbackCopy(text, callback);
        }
    }

    function fallbackCopy(text, callback) {
        var $textarea = $('<textarea>').val(text).appendTo('body').select();
        document.execCommand('copy');
        $textarea.remove();
        if (callback) callback();
    }

    function initFilterToggle() {
        $('.rt-wa-filter-toggle').on('click', function() {
            $('.rt-wa-filter-panel').slideToggle(200);
        });

        if (hasActiveFilters()) {
            $('.rt-wa-filter-panel').show();
        }
    }

    function hasActiveFilters() {
        var params = new URLSearchParams(window.location.search);
        return params.has('date_from') || params.has('date_to') || params.has('source') || params.has('utm_medium') || params.has('campaign') || params.has('landing') || params.has('visitor') || params.has('country') || params.has('device') || params.has('audience');
    }

    function initUtmModal() {
        var $modal = $('#rt-wa-utm-modal');
        if (!$modal.length) return;

        $(document).on('click', '.rt-wa-utm-trigger', function() {
            var $btn = $(this);
            var empty = function(val) {
                return (val === undefined || val === null || String(val).trim() === '') ? '—' : String(val);
            };
            $modal.find('.rt-wa-utm-traffic').text(empty($btn.data('traffic')));
            $modal.find('.rt-wa-utm-source').text(empty($btn.data('source')));
            $modal.find('.rt-wa-utm-medium').text(empty($btn.data('medium')));
            $modal.find('.rt-wa-utm-campaign').text(empty($btn.data('campaign')));
            $modal.find('.rt-wa-utm-term').text(empty($btn.data('term')));
            $modal.find('.rt-wa-utm-content').text(empty($btn.data('content')));
            $modal.find('.rt-wa-utm-referrer').text(empty($btn.data('referrer')));
            $modal.addClass('active');
        });

        $(document).on('click', '.rt-wa-utm-close', function() {
            $modal.removeClass('active');
        });

        $modal.on('click', function(e) {
            if ($(e.target).is($modal)) {
                $modal.removeClass('active');
            }
        });

        $(document).on('keydown.rtWaUtmModal', function(e) {
            if (e.key === 'Escape' && $modal.hasClass('active')) {
                $modal.removeClass('active');
            }
        });
    }

    function initAudienceToggle() {
        var audienceMode = false;

        $('.rt-wa-audience-toggle').on('click', function() {
            audienceMode = !audienceMode;
            var $btn = $(this);

            if (audienceMode) {
                $('.rt-wa-audience-col').show();
                $('.rt-wa-audience-bar').show();
                $btn.html('<span class="dashicons dashicons-no" style="font-size:14px;width:14px;height:14px;"></span> ' + rtWaAnalytics.i18n.cancel);
                $btn.removeClass('rt-wa-btn-primary').addClass('rt-wa-btn-secondary');
            } else {
                $('.rt-wa-audience-col').hide();
                $('.rt-wa-audience-bar').hide();
                $btn.html('<span class="dashicons dashicons-star-filled" style="font-size:14px;width:14px;height:14px;"></span> ' + rtWaAnalytics.i18n.addAudience);
                $btn.removeClass('rt-wa-btn-secondary').addClass('rt-wa-btn-primary');
            }

            updateAudienceCount();
        });

        $('.rt-wa-audience-select-all').on('change', function() {
            $('.rt-wa-audience-cb').prop('checked', $(this).prop('checked'));
            updateAudienceCount();
        });

        $(document).on('change', '.rt-wa-audience-cb', function() {
            updateAudienceCount();
            var allChecked = $('.rt-wa-audience-cb').length === $('.rt-wa-audience-cb:checked').length;
            $('.rt-wa-audience-select-all').prop('checked', allChecked);
        });

        $('.rt-wa-audience-save').on('click', function() {
            var $btn = $(this);
            var uuids = [];

            $('.rt-wa-audience-cb:checked').each(function() {
                uuids.push($(this).val());
            });

            if (uuids.length === 0) return;

            $btn.prop('disabled', true).text(rtWaAnalytics.i18n.saving || 'Saving...');

            var completed = 0;
            var total = uuids.length;

            uuids.forEach(function(uuid) {
                $.ajax({
                    url: rtWaAnalytics.ajaxUrl,
                    method: 'POST',
                    data: {
                        action: 'rt_wa_toggle_audience',
                        nonce: rtWaAnalytics.nonce,
                        uuid: uuid
                    },
                    success: function(response) {
                        if (response.success && response.data.added) {
                            completed++;
                        }
                    },
                    error: function() {
                        rtWaAjaxError();
                    },
                    complete: function() {
                        if (--total === 0) {
                            $btn.prop('disabled', false).text(rtWaAnalytics.i18n.added || 'Added to Audience');
                            setTimeout(function() {
                                location.reload();
                            }, 800);
                        }
                    }
                });
            });
        });
    }

    function updateAudienceCount() {
        var count = $('.rt-wa-audience-cb:checked').length;
        $('.rt-wa-audience-count').text(count);
    }

    function initAutoDetect() {
        $('.rt-wa-auto-detect-btn').on('click', function() {
            var $btn = $(this);
            var $results = $('.rt-wa-auto-detect-results');
            var $loading = $('.rt-wa-auto-detect-loading');
            var $summary = $('.rt-wa-auto-detect-summary');

            $btn.prop('disabled', true);
            $results.show();
            $loading.show();
            $summary.hide().empty();

            $('html, body').animate({ scrollTop: $results.offset().top - 100 }, 400);

            var labelMap = {
                meta_pixel_id: 'Meta (Facebook) Pixel',
                ga4_id: 'Google Analytics 4',
                gtm_id: 'Google Tag Manager',
                google_ads_id: 'Google Ads',
                tiktok_pixel_id: 'TikTok Pixel',
                linkedin_insight_id: 'LinkedIn Insight Tag',
                snapchat_pixel_id: 'Snapchat Pixel',
                pinterest_tag_id: 'Pinterest Tag',
                twitter_pixel_id: 'Twitter/X Pixel',
                bing_uet_id: 'Microsoft UET (Bing)',
                clarity_project_id: 'Microsoft Clarity',
                reddit_pixel_id: 'Reddit Pixel',
                quora_pixel_id: 'Quora Pixel',
                yandex_metrika_id: 'Yandex Metrika',
                hubspot_id: 'HubSpot',
                hotjar_id: 'Hotjar'
            };

            $.ajax({
                url: rtWaAnalytics.ajaxUrl,
                method: 'POST',
                data: {
                    action: 'rt_wa_auto_detect',
                    nonce: rtWaAnalytics.nonce
                },
                success: function(response) {
                    if (response.success) {
                        var data = response.data;
                        var html = '<div style="text-align:center;margin-bottom:16px;">';
                        html += '<span class="dashicons dashicons-yes" style="font-size:32px;width:32px;height:32px;color:var(--rt-success);"></span>';
                        html += '<p style="font-size:16px;font-weight:600;margin:8px 0 4px;">' + escText(data.message) + '</p>';
                        html += '<p style="font-size:13px;color:var(--rt-secondary);margin:0;">' + (rtWaAnalytics.i18n.integrationsDetected || '%1$d of %2$d integrations detected').replace('%1$d', parseInt(data.detected, 10) || 0).replace('%2$d', parseInt(data.total, 10) || 0) + '</p>';
                        html += '</div>';

                        html += '<div style="display:grid;gap:8px;">';
                        $.each(data.results, function(key, result) {
                            var label = labelMap[key] || result.label;
                            var success = result.id ? true : false;
                            html += '<div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:' + (success ? 'rgba(16,185,129,0.06)' : 'var(--rt-surface)') + ';border-radius:8px;border:1px solid ' + (success ? 'rgba(16,185,129,0.15)' : 'var(--rt-border-subtle)') + ';">';
                            html += '<div>';
                            html += '<span style="font-size:13px;font-weight:500;">' + escText(label) + '</span>';
                            if (success) {
                                html += '<div style="font-size:12px;font-family:monospace;color:var(--rt-primary);margin-top:2px;">' + $('<div>').text(result.id).html() + '</div>';
                            }
                            html += '</div>';
                            html += '<span class="rt-wa-badge" style="font-size:11px;background:' + (success ? 'rgba(16,185,129,0.1)' : 'rgba(186,26,26,0.08)') + ';color:' + (success ? 'var(--rt-success)' : 'var(--rt-error)') + ';padding:3px 10px;">';
                            html += success ? escText(rtWaAnalytics.i18n.detected || 'Detected') : escText(rtWaAnalytics.i18n.notDetected || 'Not Detected');
                            html += '</span>';
                            html += '</div>';

                            if (success && result.id) {
                                var fieldMap = {
                                    meta_pixel_id: 'rt_wa_integration_meta_pixel_id',
                                    ga4_id: 'rt_wa_integration_ga4_id',
                                    gtm_id: 'rt_wa_integration_gtm_id',
                                    google_ads_id: 'rt_wa_integration_google_ads_id',
                                    tiktok_pixel_id: 'rt_wa_integration_tiktok_pixel_id',
                                    linkedin_insight_id: 'rt_wa_integration_linkedin_insight_id',
                                    snapchat_pixel_id: 'rt_wa_integration_snapchat_pixel_id',
                                    pinterest_tag_id: 'rt_wa_integration_pinterest_tag_id',
                                    twitter_pixel_id: 'rt_wa_integration_twitter_pixel_id',
                                    bing_uet_id: 'rt_wa_integration_bing_uet_id',
                                    clarity_project_id: 'rt_wa_integration_clarity_project_id',
                                    reddit_pixel_id: 'rt_wa_integration_reddit_pixel_id',
                                    quora_pixel_id: 'rt_wa_integration_quora_pixel_id',
                                    yandex_metrika_id: 'rt_wa_integration_yandex_metrika_id',
                                    hubspot_id: 'rt_wa_integration_hubspot_id',
                                    hotjar_id: 'rt_wa_integration_hotjar_id'
                                };
                                var $field = $('input[name="' + fieldMap[key] + '"]');
                                if ($field.length && !$field.val()) {
                                    $field.val(result.id);
                                }
                            }
                        });
                        html += '</div>';

                        $summary.html(html).show();
                    } else {
                        $summary.html('<div style="text-align:center;padding:16px;color:var(--rt-error);">' + escText(response.data && response.data.message ? response.data.message : rtWaAnalytics.i18n.detectionFailed) + '</div>').show();
                    }
                },
                error: function() {
                    $summary.html('<div style="text-align:center;padding:16px;color:var(--rt-error);">' + rtWaAnalytics.i18n.requestFailed + '</div>').show();
                },
                complete: function() {
                    $loading.hide();
                    $btn.prop('disabled', false);
                }
            });
        });
    }

    function initApiKeyValidation() {
        $('#generate-api-key-btn').on('click', function(e) {
            var $desc = $('#key_description');
            var $error = $('#key-description-error');
            if (!$desc.val().trim()) {
                e.preventDefault();
                $desc.css('border-color', 'var(--rt-error)');
                $error.show();
                $desc.focus();
                return false;
            }
            $desc.css('border-color', '');
            $error.hide();
        });

        $('#key_description').on('input', function() {
            if ($(this).val().trim()) {
                $(this).css('border-color', '');
                $('#key-description-error').hide();
            }
        });
    }

    function initApiKeySelection() {
        $('#rt-wa-select-all-keys').on('change', function() {
            $('.rt-wa-key-cb').prop('checked', $(this).prop('checked'));
            updateDeleteButtonState();
        });

        $(document).on('change', '.rt-wa-key-cb', function() {
            updateDeleteButtonState();
            var allChecked = $('.rt-wa-key-cb').length === $('.rt-wa-key-cb:checked').length;
            $('#rt-wa-select-all-keys').prop('checked', allChecked);
        });
    }

    function updateDeleteButtonState() {
        var $checked = $('.rt-wa-key-cb:checked');
        var $btn = $('#delete-selected-keys-btn');
        if ($checked.length === 0) {
            $btn.prop('disabled', true);
            return;
        }
        var hasActive = false;
        $checked.each(function() {
            var $row = $(this).closest('tr');
            if ($row.data('key-status') === 'active') {
                hasActive = true;
                return false;
            }
        });
        if (hasActive) {
            $btn.prop('disabled', true).text(rtWaAnalytics.i18n.deleteSelectedBlocked);
        } else {
            $btn.prop('disabled', false).html('<span class="dashicons dashicons-trash" style="font-size:14px;width:14px;height:14px;"></span> ' + rtWaAnalytics.i18n.deleteSelected);
        }
    }

    function rtWaConfirm(options) {
        var settings = $.extend({
            title: rtWaAnalytics.i18n.confirmTitle,
            message: rtWaAnalytics.i18n.confirmMessage,
            confirmText: rtWaAnalytics.i18n.confirm,
            cancelText: rtWaAnalytics.i18n.cancel,
            destructive: false
        }, options);

        var $overlay = $('#rt-wa-modal-overlay');
        if (!$overlay.length) {
            $overlay = $(
                '<div id="rt-wa-modal-overlay" class="rt-wa-modal-overlay">' +
                '  <div class="rt-wa-modal" role="dialog" aria-modal="true">' +
                '    <div class="rt-wa-modal-icon"></div>' +
                '    <h3 class="rt-wa-modal-title"></h3>' +
                '    <p class="rt-wa-modal-message"></p>' +
                '    <div class="rt-wa-modal-actions"></div>' +
                '  </div>' +
                '</div>'
            ).appendTo('body');
        }

        var $icon = $overlay.find('.rt-wa-modal-icon');
        var $title = $overlay.find('.rt-wa-modal-title');
        var $message = $overlay.find('.rt-wa-modal-message');
        var $actions = $overlay.find('.rt-wa-modal-actions');

        var iconBg = settings.destructive ? 'rgba(186,26,26,0.1)' : 'rgba(0,74,198,0.08)';
        var iconColor = settings.destructive ? 'var(--rt-error)' : 'var(--rt-primary)';
        $icon.css({ background: iconBg, color: iconColor });
        $icon.html('<span class="dashicons dashicons-warning"></span>');

        $title.text(settings.title);
        $message.text(settings.message);
        $actions.empty();

        var $cancelBtn = $('<button type="button" class="rt-wa-btn rt-wa-btn-secondary">' + settings.cancelText + '</button>');
        var $confirmBtn;

        if (settings.destructive) {
            $confirmBtn = $('<button type="button" class="rt-wa-btn rt-wa-btn-destructive">' + settings.confirmText + '</button>');
        } else {
            $confirmBtn = $('<button type="button" class="rt-wa-btn rt-wa-btn-primary">' + settings.confirmText + '</button>');
        }

        return new Promise(function(resolve) {
            var closed = false;

            function close(result) {
                if (closed) return;
                closed = true;
                $overlay.removeClass('active');
                $(document).off('keydown.rtWaModal');
                resolve(result);
            }

            $cancelBtn.on('click', function() { close(false); });
            $confirmBtn.on('click', function() { close(true); });

            $actions.append($cancelBtn, $confirmBtn);
            $overlay.addClass('active');

            $overlay.off('click').on('click', function(e) {
                if ($(e.target).is($overlay)) close(false);
            });

            $(document).on('keydown.rtWaModal', function(e) {
                if (e.key === 'Escape') close(false);
            });

            $confirmBtn.trigger('focus');
        });
    }

    function initApiKeyDelete() {
        $(document).on('click', '.rt-wa-delete-single-key', function() {
            var $btn = $(this);
            var keyId = $btn.data('key-id');

            rtWaConfirm({
                title: rtWaAnalytics.i18n.deleteApiKeyTitle,
                message: rtWaAnalytics.i18n.deleteKeyMessage,
                confirmText: rtWaAnalytics.i18n.deleteApiKeyTitle,
                destructive: true
            }).then(function(confirmed) {
                if (confirmed) {
                    $('input[name="delete_api_key"]').val('1');
                    $('input[name="delete_key_id"]').val(keyId);
                    $btn.closest('form').submit();
                }
            });
        });

        $('#delete-selected-keys-btn').on('click', function() {
            var $checked = $('.rt-wa-key-cb:checked');
            if ($checked.length === 0) return;

            rtWaConfirm({
                title: rtWaAnalytics.i18n.deleteSelectedTitle,
                message: (rtWaAnalytics.i18n.deleteKeysMessage || 'Are you sure you want to permanently delete %d selected revoked API key(s)? This action cannot be undone.').replace('%d', $checked.length),
                confirmText: (rtWaAnalytics.i18n.deleteN || 'Delete (%d)').replace('%d', $checked.length),
                destructive: true
            }).then(function(confirmed) {
                if (confirmed) {
                    var ids = [];
                    $checked.each(function() {
                        ids.push($(this).val());
                    });
                    $('input[name="delete_api_key"]').val('1');
                    $('input[name="delete_key_id"]').val(ids.join(','));
                    $('#delete-selected-keys-btn').closest('form').submit();
                }
            });
        });
    }

    function initApiKeyRevoke() {
        $(document).on('click', '.rt-wa-revoke-key-btn', function() {
            var $btn = $(this);
            var keyId = $btn.data('key-id');

            rtWaConfirm({
                title: rtWaAnalytics.i18n.revokeKeyTitle,
                message: rtWaAnalytics.i18n.revokeKeyMessage,
                confirmText: rtWaAnalytics.i18n.revokeKeyTitle,
                destructive: true
            }).then(function(confirmed) {
                if (confirmed) {
                    $('<input>').attr({ type: 'hidden', name: 'revoke_api_key', value: '1' }).appendTo($btn.closest('form'));
                    $('<input>').attr({ type: 'hidden', name: 'key_id', value: keyId }).appendTo($btn.closest('form'));
                    $btn.closest('form').submit();
                }
            });
        });

        $(document).on('click', '#delete-revoked-keys-btn', function() {
            rtWaConfirm({
                title: rtWaAnalytics.i18n.deleteAllRevokedTitle,
                message: rtWaAnalytics.i18n.deleteAllMessage,
                confirmText: rtWaAnalytics.i18n.deleteAll,
                destructive: true
            }).then(function(confirmed) {
                if (confirmed) {
                    $('<input>').attr({ type: 'hidden', name: 'delete_revoked_api_keys', value: '1' }).appendTo($('#delete-revoked-keys-btn').closest('form'));
                    $('#delete-revoked-keys-btn').closest('form').submit();
                }
            });
        });
    }

    function initConfirmActions() {
        $(document).on('click', '.rt-wa-confirm-action', function(e) {
            var $btn = $(this);
            var title = $btn.data('confirm-title') || rtWaAnalytics.i18n.confirmTitle;
            var message = $btn.data('confirm-message') || rtWaAnalytics.i18n.confirmMessage;
            var confirmText = $btn.data('confirm-text') || rtWaAnalytics.i18n.confirm;
            var destructive = $btn.data('confirm-destructive') || false;

            rtWaConfirm({
                title: title,
                message: message,
                confirmText: confirmText,
                destructive: destructive
            }).then(function(confirmed) {
                if (confirmed) {
                    var $form = $btn.closest('form');
                    $('<input>').attr({ type: 'hidden', name: $btn.attr('name'), value: $btn.attr('value') || '1' }).appendTo($form);
                    $form.submit();
                }
            });
        });
    }

    function initApiKeyToggle() {
        var $input = $('#rt-wa-new-api-key');
        var $toggleBtn = $('.rt-wa-toggle-key-btn');
        if (!$input.length || !$toggleBtn.length) return;

        var $copyBtn = $('.rt-wa-copy-new-key');
        var fullKey = $copyBtn.length ? $copyBtn.data('key') : $input.val();
        $input.data('full-key', fullKey);

        $toggleBtn.on('click', function() {
            if ($input.data('masked')) {
                $input.val($input.data('full-key'));
                $input.data('masked', false);
                $toggleBtn.html('<span class="dashicons dashicons-hidden" style="font-size:14px;width:14px;height:14px;"></span> ' + rtWaAnalytics.i18n.hide);
            } else {
                $input.val(fullKey.substring(0, 3) + '*****');
                $input.data('masked', true);
                $toggleBtn.html('<span class="dashicons dashicons-visibility" style="font-size:14px;width:14px;height:14px;"></span> ' + rtWaAnalytics.i18n.show);
            }
        });
    }

    function leadPageFilters() {
        var $page = $('#rt-wa-page-leads');
        if (!$page.length) return { search: '', status: '', campaign: '', source: '' };
        return {
            search: $('.rt-wa-lead-search').val() || '',
            status: $('.rt-wa-lead-status-filter').val() || '',
            campaign: $('.rt-wa-lead-campaign-filter').val() || '',
            source: $('.rt-wa-lead-source-filter').val() || ''
        };
    }

    function refreshLeadKpis(kpis) {
        if (!kpis) return;
        var $page = $('#rt-wa-page-leads');
        var currency = $page.length ? ($page.data('currency') || 'USD') : 'USD';
        var map = {
            'total-leads': String(kpis.total_leads || 0).replace(/\B(?=(\d{3})+(?!\d))/g, ','),
            'new-leads': String(kpis.new_leads || 0).replace(/\B(?=(\d{3})+(?!\d))/g, ','),
            'contacted-leads': String(kpis.contacted_leads || 0).replace(/\B(?=(\d{3})+(?!\d))/g, ','),
            'qualified-leads': String(kpis.qualified_leads || 0).replace(/\B(?=(\d{3})+(?!\d))/g, ','),
            'won-leads': String(kpis.won_leads || 0).replace(/\B(?=(\d{3})+(?!\d))/g, ','),
            'lost-leads': String(kpis.lost_leads || 0).replace(/\B(?=(\d{3})+(?!\d))/g, ','),
            'won-value': Number(kpis.won_value || 0).toFixed(2) + ' ' + currency,
            'click-to-lead-rate': Number(kpis.click_to_lead_rate || 0).toFixed(1) + '%',
            'lead-to-won-rate': Number(kpis.lead_to_won_rate || 0).toFixed(1) + '%'
        };
        Object.keys(map).forEach(function(key) {
            $('.rt-wa-kpi-value[data-kpi="' + key + '"]').text(map[key]);
        });
    }
    function loadLeadTableRows(limit, page) {
        fetchTableRows({
            action: 'rt_wa_get_leads_table',
            section: 'leads',
            limit: limit,
            page: page,
            extra: leadPageFilters(),
            onSuccess: function(response) {
                refreshLeadKpis(response.data.kpis);
            }
        });
    }

    function refreshLeadPage() {
        if (window.location.href.indexOf('lead_id=') !== -1) {
            window.location.reload();
            return;
        }
        if ($('#rt-wa-page-leads').length) {
            var $panel = $('.rt-wa-table-panel[data-rt-wa-table="leads"]');
            if ($panel.length) {
                var limit = parseInt($panel.find('.rt-wa-show-select').val(), 10) || 20;
                loadLeadTableRows(limit, 1);
            }
        }
    }

    function saveLead(leadId, data) {
        var payload = {
            action: 'rt_wa_save_lead',
            nonce: rtWaAnalytics.nonce,
            lead_id: leadId || 0,
            name: data.name || '',
            phone: data.phone || '',
            wa_phone: data.wa_phone || '',
            email: data.email || '',
            status: data.status || '',
            lead_value: data.lead_value || '',
            currency: data.currency || '',
            source: data.source || '',
            medium: data.medium || '',
            campaign: data.campaign || '',
            landing_page: data.landing_page || '',
            notes: data.notes || ''
        };
        return $.ajax({
            url: rtWaAnalytics.ajaxUrl,
            method: 'POST',
            data: payload,
            error: rtWaAjaxError
        });
    }

    function rtWaLeadForm(lead) {
        lead = lead || {};
        var statuses = rtWaAnalytics.leadStatuses || [];
        var options = '';
        statuses.forEach(function(item) {
            options += '<option value="' + item.key + '"' + (lead.status === item.key ? ' selected' : '') + '>' + item.label + '</option>';
        });

        var overlay = $(
            '<div id="rt-wa-lead-form-overlay" class="rt-wa-modal-overlay" role="dialog" aria-modal="true">' +
            '  <div class="rt-wa-modal rt-wa-modal-lg">' +
            '    <h3 class="rt-wa-modal-title">' + (lead.id ? rtWaAnalytics.i18n.editLead : rtWaAnalytics.i18n.addLead) + '</h3>' +
            '    <form class="rt-wa-lead-form">' +
            '      <div class="rt-wa-lead-form-grid">' +
            '        <div class="rt-wa-form-group"><label>' + rtWaAnalytics.i18n.leadName + '</label><input type="text" name="name" class="rt-wa-form-control" maxlength="200" value="' + escAttr(lead.name || '') + '"></div>' +
            '        <div class="rt-wa-form-group"><label>' + rtWaAnalytics.i18n.leadPhone + '</label><input type="text" name="phone" class="rt-wa-form-control" maxlength="50" value="' + escAttr(lead.phone || '') + '"></div>' +
            '        <div class="rt-wa-form-group"><label>' + rtWaAnalytics.i18n.leadWaPhone + '</label><input type="text" name="wa_phone" class="rt-wa-form-control" maxlength="50" value="' + escAttr(lead.wa_phone || '') + '"></div>' +
            '        <div class="rt-wa-form-group"><label>' + rtWaAnalytics.i18n.leadEmail + '</label><input type="email" name="email" class="rt-wa-form-control" maxlength="200" value="' + escAttr(lead.email || '') + '"></div>' +
            '        <div class="rt-wa-form-group"><label>' + rtWaAnalytics.i18n.leadStatus + '</label><select name="status" class="rt-wa-form-control">' + options + '</select></div>' +
            '        <div class="rt-wa-form-group"><label>' + rtWaAnalytics.i18n.leadValue + '</label><input type="number" name="lead_value" class="rt-wa-form-control" min="0" step="0.01" value="' + escAttr(lead.lead_value || '0') + '"></div>' +
            '        <div class="rt-wa-form-group"><label>' + rtWaAnalytics.i18n.leadCurrency + '</label><input type="text" name="currency" class="rt-wa-form-control" maxlength="10" value="' + escAttr(lead.currency || 'USD') + '"></div>' +
            '        <div class="rt-wa-form-group"><label>' + rtWaAnalytics.i18n.leadSource + '</label><input type="text" name="source" class="rt-wa-form-control" maxlength="100" value="' + escAttr(lead.source || '') + '"></div>' +
            '        <div class="rt-wa-form-group"><label>' + rtWaAnalytics.i18n.leadMedium + '</label><input type="text" name="medium" class="rt-wa-form-control" maxlength="100" value="' + escAttr(lead.medium || '') + '"></div>' +
            '        <div class="rt-wa-form-group"><label>' + rtWaAnalytics.i18n.leadCampaign + '</label><input type="text" name="campaign" class="rt-wa-form-control" maxlength="200" value="' + escAttr(lead.campaign || '') + '"></div>' +
            '        <div class="rt-wa-form-group rt-wa-form-group-full"><label>' + rtWaAnalytics.i18n.leadLandingPage + '</label><input type="url" name="landing_page" class="rt-wa-form-control" maxlength="500" value="' + escAttr(lead.landing_page || '') + '"></div>' +
            '        <div class="rt-wa-form-group rt-wa-form-group-full"><label>' + rtWaAnalytics.i18n.leadNotes + '</label><textarea name="notes" class="rt-wa-form-control" rows="3">' + escText(lead.notes || '') + '</textarea></div>' +
            '      </div>' +
            '      <div class="rt-wa-modal-actions">' +
            '        <button type="button" class="rt-wa-btn rt-wa-btn-secondary rt-wa-lead-form-cancel">' + rtWaAnalytics.i18n.cancel + '</button>' +
            '        <button type="submit" class="rt-wa-btn rt-wa-btn-primary">' + rtWaAnalytics.i18n.save + '</button>' +
            '      </div>' +
            '    </form>' +
            '  </div>' +
            '</div>'
        ).appendTo('body');

        return new Promise(function(resolve) {
            var closed = false;

            function close(result) {
                if (closed) return;
                closed = true;
                overlay.remove();
                $(document).off('keydown.rtWaLeadForm');
                resolve(result);
            }

            overlay.on('click', function(e) {
                if ($(e.target).is(overlay)) close(null);
            });

            overlay.find('.rt-wa-lead-form-cancel').on('click', function() {
                close(null);
            });

            overlay.find('.rt-wa-lead-form').on('submit', function(e) {
                e.preventDefault();
                var $btn = overlay.find('button[type="submit"]').prop('disabled', true).text(rtWaAnalytics.i18n.saving);
                var data = {};
                overlay.find('.rt-wa-lead-form').find('input, select, textarea').each(function() {
                    data[this.name] = $(this).val();
                });
                close(data);
                $btn.prop('disabled', false);
            });

            $(document).on('keydown.rtWaLeadForm', function(e) {
                if (e.key === 'Escape') close(null);
            });

            overlay.addClass('active');
            overlay.find('input[name="name"]').trigger('focus');
        });
    }

    function escAttr(value) {
        return String(value).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function escText(value) {
        return String(value).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function initLeads() {
        $(document).on('click', '.rt-wa-add-lead', function() {
            rtWaLeadForm(null).then(function(data) {
                if (!data) return;
                saveLead(0, data).done(function(response) {
                    if (response && response.success) {
                        refreshLeadPage();
                    } else {
                        alert(response && response.data && response.data.message ? response.data.message : rtWaAnalytics.i18n.error);
                    }
                });
            });
        });

        $(document).on('click', '.rt-wa-lead-edit', function() {
            var $btn = $(this);
            var leadId = $btn.data('lead-id');
            $.ajax({
                url: rtWaAnalytics.ajaxUrl,
                method: 'POST',
                data: {
                    action: 'rt_wa_get_lead',
                    nonce: rtWaAnalytics.nonce,
                    lead_id: leadId
                },
                success: function(response) {
                    if (!response.success || !response.data || !response.data.lead) return;
                    rtWaLeadForm(response.data.lead).then(function(data) {
                        if (!data) return;
                        saveLead(leadId, data).done(function(res) {
                            if (res && res.success) {
                                window.location.reload();
                            } else {
                                alert(res && res.data && res.data.message ? res.data.message : rtWaAnalytics.i18n.error);
                            }
                        });
                    });
                },
                error: function() {
                    rtWaAjaxError();
                }
            });
        });

        $(document).on('click', '.rt-wa-lead-delete', function() {
            var $btn = $(this);
            var leadId = $btn.data('lead-id');
            rtWaConfirm({
                title: rtWaAnalytics.i18n.confirmDelete,
                message: rtWaAnalytics.i18n.confirmDeleteLead,
                confirmText: rtWaAnalytics.i18n.confirmDelete,
                cancelText: rtWaAnalytics.i18n.cancel,
                destructive: true
            }).then(function(confirmed) {
                if (!confirmed) return;
                $.ajax({
                    url: rtWaAnalytics.ajaxUrl,
                    method: 'POST',
                    data: {
                        action: 'rt_wa_delete_lead',
                        nonce: rtWaAnalytics.nonce,
                        lead_id: leadId
                    },
                    success: function(response) {
                        if (response.success) {
                            refreshLeadPage();
                        } else {
                            alert(response.data && response.data.message ? response.data.message : rtWaAnalytics.i18n.error);
                        }
                    },
                    error: function() {
                        rtWaAjaxError();
                    }
                });
            });
        });

        $(document).on('change', '.rt-wa-lead-status', function() {
            var $select = $(this);
            var leadId = $select.data('lead-id');
            var status = $select.val();
            var $row = $select.closest('tr');
            $row.addClass('loading');
            rtWaConfirm({
                title: rtWaAnalytics.i18n.confirmStatusChange,
                message: $select.find('option:selected').text(),
                confirmText: rtWaAnalytics.i18n.confirmDelete,
                cancelText: rtWaAnalytics.i18n.cancel,
                destructive: false
            }).then(function(confirmed) {
                if (!confirmed) return;
                $.ajax({
                    url: rtWaAnalytics.ajaxUrl,
                    method: 'POST',
                    data: {
                        action: 'rt_wa_update_lead_status',
                        nonce: rtWaAnalytics.nonce,
                        lead_id: leadId,
                        status: status,
                        note: ''
                    },
                    success: function(response) {
                        if (response.success) {
                            loadLeadTableRows(
                                parseInt($('.rt-wa-show-select[data-section="leads"]').val(), 10) || 20,
                                1
                            );
                        } else {
                            $row.removeClass('loading');
                            alert(response.data && response.data.message ? response.data.message : rtWaAnalytics.i18n.error);
                        }
                    },
                    error: function() {
                        $row.removeClass('loading');
                        rtWaAjaxError();
                    }
                });
            });
        });

        $(document).on('click', '.rt-wa-lead-move', function() {
            var $btn = $(this);
            $btn.prop('disabled', true);
            $.ajax({
                url: rtWaAnalytics.ajaxUrl,
                method: 'POST',
                data: {
                    action: 'rt_wa_update_lead_status',
                    nonce: rtWaAnalytics.nonce,
                    lead_id: $btn.data('lead-id'),
                    status: $btn.data('status'),
                    note: ''
                },
                success: function(response) {
                    if (response.success) {
                        window.location.reload();
                    } else {
                        $btn.prop('disabled', false);
                        alert(response.data && response.data.message ? response.data.message : rtWaAnalytics.i18n.error);
                    }
                },
                error: function() {
                    $btn.prop('disabled', false);
                }
            });
        });

        $(document).on('submit', '.rt-wa-lead-status-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var leadId = $form.data('lead-id');
            var $btn = $form.find('button[type="submit"]').prop('disabled', true).text(rtWaAnalytics.i18n.saving);
            $.ajax({
                url: rtWaAnalytics.ajaxUrl,
                method: 'POST',
                data: {
                    action: 'rt_wa_update_lead_status',
                    nonce: rtWaAnalytics.nonce,
                    lead_id: leadId,
                    status: $form.find('select[name="status"]').val(),
                    note: $form.find('input[name="note"]').val()
                },
                success: function(response) {
                    if (response.success) {
                        window.location.reload();
                    } else {
                        $btn.prop('disabled', false).text(rtWaAnalytics.i18n.save);
                        alert(response.data && response.data.message ? response.data.message : rtWaAnalytics.i18n.error);
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).text(rtWaAnalytics.i18n.save);
                }
            });
        });
    }

    function initUtmLinks() {
        var $options = $('.rt-wa-utm-option');
        var $panels = $('.rt-wa-utm-panel');
        if (!$options.length && !$panels.length) return;

        var PLATFORMS = {
            facebook:      { source: 'facebook', medium: 'social' },
            instagram:     { source: 'instagram', medium: 'social' },
            google:        { source: 'google', medium: 'cpc' },
            'google-display': { source: 'google', medium: 'cpm' },
            twitter:       { source: 'twitter', medium: 'social' },
            linkedin:      { source: 'linkedin', medium: 'social' },
            tiktok:        { source: 'tiktok', medium: 'social' },
            pinterest:     { source: 'pinterest', medium: 'social' },
            youtube:       { source: 'youtube', medium: 'social' },
            whatsapp:      { source: 'whatsapp', medium: 'social' },
            email:         { source: 'email', medium: 'email' },
            sms:           { source: 'sms', medium: 'sms' }
        };

        function slugify(str) {
            if (!str) return '';
            return String(str)
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/-{2,}/g, '-')
                .replace(/^-+|-+$/g, '')
                .substring(0, 50);
        }

        function isValidHttpUrl(value) {
            if (!value) return false;
            var url;
            try {
                url = new URL(value);
            } catch (e) {
                return false;
            }
            return url.protocol === 'http:' || url.protocol === 'https:';
        }

        function cleanWaNumber(value) {
            return String(value || '').replace(/[^0-9]/g, '');
        }

        function buildWaLink($panel) {
            var number = cleanWaNumber($panel.find('.rt-wa-utm-fields-wa input[id$="-wa-number"]').val());
            var text = $panel.find('.rt-wa-utm-fields-wa input[id$="-wa-text"]').val().trim();
            if (!number) return '';
            return 'https://wa.me/' + number + (text ? '?text=' + encodeURIComponent(text) : '');
        }

        function buildDestination($panel) {
            var $typeBtn = $panel.find('.rt-wa-utm-linktype-btn.active');
            var linkType = $typeBtn.length ? $typeBtn.data('linktype') : 'url';
            if (linkType === 'wa') {
                return buildWaLink($panel);
            }
            return $panel.find('.rt-wa-utm-fields-url input[id$="-url"]').val().trim();
        }

        function collectParams($panel) {
            var mode = $panel.data('panel');
            var params = {};

            if (mode === 'manual') {
                params.utm_source = $('#rt-wa-utm-manual-source').val().trim();
                params.utm_medium = $('#rt-wa-utm-manual-medium').val().trim();
                params.utm_campaign = $('#rt-wa-utm-manual-campaign').val().trim();
                params.utm_term = $('#rt-wa-utm-manual-term').val().trim();
                params.utm_content = $('#rt-wa-utm-manual-content').val().trim();
            } else {
                var platform = $('#rt-wa-utm-auto-platform').val();
                var preset = PLATFORMS[platform];
                var source = (platform === 'other')
                    ? $('#rt-wa-utm-auto-source-custom').val().trim()
                    : (preset ? preset.source : '');
                params.utm_source = source;
                params.utm_medium = $('#rt-wa-utm-auto-medium').val();
                var campaign = $('#rt-wa-utm-auto-campaign').val().trim();
                params.utm_campaign = slugify(campaign);
                params.utm_term = slugify($('#rt-wa-utm-auto-term').val().trim());
                params.utm_content = slugify($('#rt-wa-utm-auto-content').val().trim());
            }

            var clean = {};
            Object.keys(params).forEach(function(key) {
                if (params[key] !== '') clean[key] = params[key];
            });
            return clean;
        }

        function collectName($panel) {
            var mode = $panel.data('panel');
            if (mode === 'manual') {
                return $('#rt-wa-utm-manual-name').val().trim();
            }
            var name = $('#rt-wa-utm-auto-name').val().trim();
            if (name === '') {
                name = $('#rt-wa-utm-auto-campaign').val().trim();
            }
            return name;
        }

        function buildFinalUrl(baseUrl, params) {
            var keys = Object.keys(params);
            if (!baseUrl || !keys.length) return baseUrl;
            var sep = baseUrl.indexOf('?') === -1 ? '?' : '&';
            var parts = [];
            keys.forEach(function(key) {
                parts.push(encodeURIComponent(key) + '=' + encodeURIComponent(params[key]));
            });
            return baseUrl + sep + parts.join('&');
        }

        function updatePreview($panel) {
            var mode = $panel.data('panel');
            var baseUrl = buildDestination($panel);
            var params = collectParams($panel);
            var url = buildFinalUrl(baseUrl, params);
            $panel.find('.rt-wa-utm-preview input').val(url);
            $panel.find('.rt-wa-utm-copy-preview').prop('disabled', url === '');
        }

        function setStatus($panel, message, type) {
            var $status = $panel.find('.rt-wa-utm-status');
            if (!message) {
                $status.hide().removeAttr('class').addClass('rt-wa-utm-status');
                return;
            }
            $status
                .text(message)
                .attr('class', 'rt-wa-utm-status' + (type === 'error' ? ' rt-wa-utm-status-error' : ' rt-wa-utm-status-ok'))
                .show();
        }

        function copyText(text, $btn) {
            var done = function() {
                if (!$btn) return;
                var original = $btn.text();
                $btn.text(rtWaAnalytics.i18n.copied);
                setTimeout(function() { $btn.text(original); }, 1600);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done).catch(function() {
                    alert(rtWaAnalytics.i18n.copyFailed);
                });
                return;
            }
            var $ta = $('<textarea>').val(text).css({ position: 'fixed', opacity: 0 }).appendTo('body');
            $ta.select();
            try {
                document.execCommand('copy');
                done();
            } catch (e) {
                alert(rtWaAnalytics.i18n.copyFailed);
            }
            $ta.remove();
        }

        function defaultCampaignName() {
            var d = new Date();
            var y = d.getFullYear();
            var m = String(d.getMonth() + 1).padStart(2, '0');
            var day = String(d.getDate()).padStart(2, '0');
            return 'campaign-' + y + '-' + m + '-' + day;
        }

        function flashPreview($panel) {
            var $row = $panel.find('.rt-wa-utm-preview-row');
            $row.addClass('rt-wa-utm-preview-flash');
            setTimeout(function() { $row.removeClass('rt-wa-utm-preview-flash'); }, 900);
        }

        function generateAuto($panel, announce) {
            var $campaign = $('#rt-wa-utm-auto-campaign');
            if (!$campaign.val().trim()) {
                $campaign.val(defaultCampaignName()).trigger('input');
            }
            var $urlInput = $panel.find('.rt-wa-utm-fields-url input[id$="-url"]');
            if (!$urlInput.val().trim() && !$panel.find('.rt-wa-utm-fields-wa').is(':visible')) {
                var home = $panel.data('home-url');
                if (home) {
                    $urlInput.val(home).trigger('input');
                }
            }
            updatePreview($panel);
            flashPreview($panel);
            if (announce) {
                setStatus($panel, rtWaAnalytics.i18n.generated, 'ok');
            }
        }

        $options.on('click', function() {
            var mode = $(this).data('mode');
            var $panel = $panels.filter('[data-panel="' + mode + '"]');
            $panels.hide();
            $options.removeClass('active');
            $(this).addClass('active');
            if ($panel.length) {
                $panel.show();
                if (mode === 'auto') {
                    generateAuto($panel, true);
                } else {
                    updatePreview($panel);
                }
                $panel[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });

        $(document).on('click', '.rt-wa-utm-generate', function() {
            generateAuto($(this).closest('.rt-wa-utm-panel'), true);
        });

        $(document).on('click', '.rt-wa-utm-linktype-btn', function() {
            var $panel = $(this).closest('.rt-wa-utm-panel');
            var linkType = $(this).data('linktype');
            $panel.find('.rt-wa-utm-linktype-btn').removeClass('active');
            $(this).addClass('active');
            $panel.find('.rt-wa-utm-fields').hide();
            $panel.find('.rt-wa-utm-fields-' + linkType).show();
            updatePreview($panel);
        });

        $('#rt-wa-utm-auto-platform').on('change', function() {
            var platform = $(this).val();
            $('.rt-wa-utm-auto-other').toggle(platform === 'other');
            var preset = PLATFORMS[platform];
            if (preset && preset.medium) {
                $('#rt-wa-utm-auto-medium').val(preset.medium);
            }
            updatePreview($panels.filter('[data-panel="auto"]'));
        });

        $panels.on('input change', function() {
            updatePreview($(this));
        });

        $(document).on('click', '.rt-wa-utm-copy-preview', function() {
            var $panel = $(this).closest('.rt-wa-utm-panel');
            var url = $panel.find('.rt-wa-utm-preview input').val();
            if (url) copyText(url, $(this));
        });

        $(document).on('click', '.rt-wa-utm-copy', function() {
            copyText($(this).data('url'), $(this));
        });

        $(document).on('click', '.rt-wa-utm-save', function() {
            var $panel = $(this).closest('.rt-wa-utm-panel');
            var name = collectName($panel);
            var baseUrl = buildDestination($panel);
            var params = collectParams($panel);
            var url = buildFinalUrl(baseUrl, params);

            if (!name) {
                setStatus($panel, rtWaAnalytics.i18n.requiredFields, 'error');
                return;
            }
            if (!isValidHttpUrl(baseUrl)) {
                setStatus($panel, rtWaAnalytics.i18n.requiredUrl, 'error');
                return;
            }

            var $btn = $(this).prop('disabled', true);
            $.ajax({
                url: rtWaAnalytics.ajaxUrl,
                method: 'POST',
                data: {
                    action: 'rt_wa_save_utm_link',
                    nonce: rtWaAnalytics.nonce,
                    name: name,
                    base_url: baseUrl,
                    wa_number: $panel.find('.rt-wa-utm-fields-wa input[id$="-wa-number"]').val().trim(),
                    utm_source: params.utm_source || '',
                    utm_medium: params.utm_medium || '',
                    utm_campaign: params.utm_campaign || '',
                    utm_term: params.utm_term || '',
                    utm_content: params.utm_content || ''
                },
                success: function(response) {
                    if (response.success) {
                        window.location.reload();
                    } else {
                        $btn.prop('disabled', false);
                        setStatus($panel, response.data && response.data.message ? response.data.message : rtWaAnalytics.i18n.error, 'error');
                    }
                },
                error: function() {
                    $btn.prop('disabled', false);
                    setStatus($panel, rtWaAnalytics.i18n.error, 'error');
                }
            });
        });

        $(document).on('click', '.rt-wa-utm-delete', function() {
            var $btn = $(this);
            var linkId = $btn.data('id');
            rtWaConfirm({
                title: rtWaAnalytics.i18n.confirmDelete,
                message: rtWaAnalytics.i18n.confirmDeleteLink,
                confirmText: rtWaAnalytics.i18n.confirmDelete,
                cancelText: rtWaAnalytics.i18n.cancel,
                destructive: true
            }).then(function(confirmed) {
                if (!confirmed) return;
                $.ajax({
                    url: rtWaAnalytics.ajaxUrl,
                    method: 'POST',
                    data: {
                        action: 'rt_wa_delete_utm_link',
                        nonce: rtWaAnalytics.nonce,
                        link_id: linkId
                    },
                    success: function(response) {
                        if (response.success) {
                            var $row = $btn.closest('tr');
                            $row.fadeOut(180, function() {
                                $row.remove();
                                var $tbody = $('.rt-wa-utm-table tbody');
                                if ($tbody.length && !$tbody.find('tr').length) {
                                    window.location.reload();
                                }
                            });
                        } else {
                            alert(response.data && response.data.message ? response.data.message : rtWaAnalytics.i18n.error);
                        }
                    },
                    error: function() {
                        alert(rtWaAnalytics.i18n.error);
                    }
                });
            });
        });

        $(document).on('click', '.rt-wa-utm-defaults-save', function() {
            var $btn = $(this).prop('disabled', true);
            var $status = $('.rt-wa-utm-defaults-status');
            $status.removeAttr('class').addClass('rt-wa-utm-status rt-wa-utm-defaults-status').text(rtWaAnalytics.i18n.savingDefaults).show();
            $.ajax({
                url: rtWaAnalytics.ajaxUrl,
                method: 'POST',
                data: {
                    action: 'rt_wa_save_utm_defaults',
                    nonce: rtWaAnalytics.nonce,
                    enable: $('#rt-wa-utm-defaults-enable').is(':checked') ? 'yes' : 'no',
                    source: $('#rt-wa-utm-defaults-source').val(),
                    medium: $('#rt-wa-utm-defaults-medium').val(),
                    campaign: $('#rt-wa-utm-defaults-campaign').val(),
                    term: $('#rt-wa-utm-defaults-term').val(),
                    content: $('#rt-wa-utm-defaults-content').val()
                },
                success: function(response) {
                    $btn.prop('disabled', false);
                    if (response.success) {
                        $status.addClass('rt-wa-utm-status-ok').text(rtWaAnalytics.i18n.defaultsSaved);
                    } else {
                        $status.addClass('rt-wa-utm-status-error').text(response.data && response.data.message ? response.data.message : rtWaAnalytics.i18n.error);
                    }
                },
                error: function() {
                    $btn.prop('disabled', false);
                    $status.addClass('rt-wa-utm-status-error').text(rtWaAnalytics.i18n.error);
                }
            });
        });

        updatePreview($panels);
    }

})(jQuery);
