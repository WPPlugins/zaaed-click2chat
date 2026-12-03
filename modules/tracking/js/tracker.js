(function() {
    'use strict';

    if (typeof rtWaTracker === 'undefined') return;

    var config = rtWaTracker;
    var UUID_RE = /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i;
    var NONCE_TTL = 6 * 60 * 60 * 1000; // WordPress nonces stay valid for 12-24h.
    var NONCE_STORAGE_KEY = 'rtwa_nonce';
    var nonce = config.nonce || '';
    var nonceRefreshedAt = 0;
    var nonceRefreshing = false;
    var nonceCallbacks = [];
    var sessionStarted = false;
    var sessionEnded = false;
    var lastTrackedWhatsApp = {};
    var WHATSAPP_PATTERNS = config.whatsappPatterns || [];
    var resolvedTargets = {};
    var origin = window.location.origin;

    var REDIRECT_DELAY = typeof config.redirectDelay === 'number' ? config.redirectDelay : 250;
    var DEDUPE_WINDOW = 1000;

    // Identity must be generated in the browser. On a page served from a full
    // page cache the server-rendered IDs are identical for every visitor,
    // which would merge all traffic into a single visitor and session.
    var uuid = getStoredUuid('rt_wa_visitor');
    var sessionId = getStoredUuid('rt_wa_session');

    var isNewVisitor = false;
    if (!getCookie('rt_wa_visitor') || !UUID_RE.test(getCookie('rt_wa_visitor'))) {
        setCookie('rt_wa_visitor', uuid, config.cookieLifetime);
        isNewVisitor = true;
    }

    function generateUuid() {
        if (window.crypto && typeof window.crypto.randomUUID === 'function') {
            try {
                return window.crypto.randomUUID();
            } catch (err) {}
        }

        var bytes = new Uint8Array(16);
        if (window.crypto && window.crypto.getRandomValues) {
            window.crypto.getRandomValues(bytes);
        } else {
            for (var b = 0; b < 16; b++) {
                bytes[b] = Math.floor(Math.random() * 256);
            }
        }
        bytes[6] = (bytes[6] & 0x0f) | 0x40;
        bytes[8] = (bytes[8] & 0x3f) | 0x80;

        var hex = [];
        for (var i = 0; i < 16; i++) {
            hex.push((bytes[i] + 0x100).toString(16).slice(1));
        }

        return hex.slice(0, 4).join('') + '-' + hex.slice(4, 6).join('') + '-' +
            hex.slice(6, 8).join('') + '-' + hex.slice(8, 10).join('') + '-' +
            hex.slice(10, 16).join('');
    }

    function getStoredUuid(cookieName) {
        var value = getCookie(cookieName);
        return value && UUID_RE.test(value) ? value : generateUuid();
    }

    function getCookie(name) {
        var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
        return match ? match[2] : null;
    }

    function setCookie(name, value, days) {
        var expires = new Date();
        expires.setTime(expires.getTime() + days * 24 * 60 * 60 * 1000);
        var secure = window.location.protocol === 'https:' ? ';Secure' : '';
        document.cookie = name + '=' + value + ';path=/;expires=' + expires.toUTCString() + ';SameSite=Lax' + secure;
    }

    var LOG_REDACTED_KEYS = ['nonce', 'whatsapp_number', 'visitor_uuid', 'session_id', 'page_url', 'link_url', 'referrer'];

    function debugLog() {
        if (!config.debug) return;
        var args = Array.prototype.slice.call(arguments);
        args.forEach(function (value, index) {
            if (value && typeof value === 'object' && !Array.isArray(value)) {
                var safe = {};
                Object.keys(value).forEach(function (key) {
                    safe[key] = LOG_REDACTED_KEYS.indexOf(key) !== -1 ? '[redacted]' : value[key];
                });
                args[index] = safe;
            } else if (typeof value === 'string') {
                args[index] = value.replace(/([?&](?:phone|nonce|code|token)=)[^&#\s]+/gi, '$1[redacted]');
            }
        });
        console.log.apply(console, ['[RT WA Tracker]'].concat(args));
    }

    function getDevice() {
        var ua = navigator.userAgent;
        if (/mobile|android|iphone|ipod/i.test(ua)) return 'mobile';
        if (/tablet|ipad/i.test(ua)) return 'tablet';
        return 'desktop';
    }

    function getBrowser() {
        var ua = navigator.userAgent;
        if (ua.indexOf('Firefox') > -1) return 'Firefox';
        if (ua.indexOf('Samsung') > -1) return 'Samsung';
        if (ua.indexOf('Edge') > -1 || ua.indexOf('Edg/') > -1) return 'Edge';
        if (ua.indexOf('Chrome') > -1) return 'Chrome';
        if (ua.indexOf('Safari') > -1) return 'Safari';
        if (ua.indexOf('Opera') > -1 || ua.indexOf('OPR') > -1) return 'Opera';
        return 'Unknown';
    }

    function getOS() {
        var ua = navigator.userAgent;
        if (/windows nt/i.test(ua)) return 'Windows';
        if (/mac os x/i.test(ua)) return 'macOS';
        if (/iphone|ipad|ipod/i.test(ua)) return 'iOS';
        if (/android/i.test(ua)) return 'Android';
        if (/linux/i.test(ua)) return 'Linux';
        return 'Unknown';
    }

    function getUtmParams() {
        var params = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];
        var utm = {};
        params.forEach(function(p) {
            var match = new URLSearchParams(window.location.search).get(p);
            if (match) utm[p] = match;
        });
        return utm;
    }

    function getClickIds() {
        var params = ['gclid', 'fbclid', 'msclkid', 'ttclid', 'gbraid', 'wbraid', 'twclid', 'yclid', 'dclid', 'li_fat_id', 'srsltid', 'igshid'];
        var ids = {};
        var search = new URLSearchParams(window.location.search);
        params.forEach(function(p) {
            var match = search.get(p);
            if (match) ids[p] = match;
        });
        return ids;
    }

    function buildPayload(action, data) {
        var payload = {
            action: action,
            nonce: nonce,
            visitor_uuid: uuid,
            session_id: sessionId,
            page_url: window.location.href,
            device: getDevice(),
            browser: getBrowser(),
            os: getOS(),
            referrer: document.referrer || '',
            country: '',
            timestamp: new Date().toISOString()
        };

        var utm = getUtmParams();
        Object.keys(utm).forEach(function(k) { payload[k] = utm[k]; });

        var clickIds = getClickIds();
        Object.keys(clickIds).forEach(function(k) { payload[k] = clickIds[k]; });

        if (data) {
            Object.keys(data).forEach(function(k) { payload[k] = data[k]; });
        }

        return payload;
    }

    function serializePayload(payload) {
        var parts = [];
        Object.keys(payload).forEach(function(k) {
            parts.push(encodeURIComponent(k) + '=' + encodeURIComponent(payload[k]));
        });
        return parts.join('&');
    }

    function readStoredNonce() {
        try {
            var raw = window.sessionStorage ? window.sessionStorage.getItem(NONCE_STORAGE_KEY) : null;
            if (!raw) return null;
            var saved = JSON.parse(raw);
            if (saved && saved.nonce && saved.ts && Date.now() - saved.ts < NONCE_TTL) {
                return saved;
            }
        } catch (err) {}
        return null;
    }

    function storeNonce(value) {
        try {
            if (window.sessionStorage) {
                window.sessionStorage.setItem(NONCE_STORAGE_KEY, JSON.stringify({
                    nonce: value,
                    ts: Date.now()
                }));
            }
        } catch (err) {}
    }

    /**
     * Fetch a fresh tracker nonce from the server.
     *
     * Cached pages can serve a nonce that has already expired, which makes the
     * server reject every tracking request with "Invalid nonce". The callback
     * always runs (even when the refresh fails) so tracking is never blocked.
     */
    function refreshNonce(callback) {
        if (callback) {
            nonceCallbacks.push(callback);
        }

        if (nonceRefreshing) {
            return;
        }
        nonceRefreshing = true;

        var settled = false;
        function finish() {
            if (settled) return;
            settled = true;
            nonceRefreshing = false;

            var callbacks = nonceCallbacks.slice();
            nonceCallbacks = [];
            callbacks.forEach(function(cb) {
                try {
                    cb();
                } catch (err) {}
            });
        }

        try {
            var separator = config.ajaxUrl.indexOf('?') === -1 ? '?' : '&';
            var xhr = new XMLHttpRequest();
            xhr.open('POST', config.ajaxUrl + separator + 'rtwa_nonce_ts=' + Date.now(), true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.timeout = 4000;
            xhr.onreadystatechange = function() {
                if (xhr.readyState !== 4) return;
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response && response.success && response.data && response.data.nonce) {
                        nonce = response.data.nonce;
                        nonceRefreshedAt = Date.now();
                        storeNonce(nonce);
                        debugLog('Nonce refreshed');
                    }
                } catch (err) {
                    debugLog('Nonce refresh failed', String(err));
                }
                finish();
            };
            xhr.ontimeout = finish;
            xhr.onerror = finish;
            xhr.send('action=rt_wa_get_tracker_nonce');
        } catch (err) {
            finish();
        }
    }

    /**
     * Reuse a nonce fetched earlier in this tab, refreshed at most every
     * NONCE_TTL, and otherwise ask the server for a new one.
     */
    function ensureFreshNonce(callback) {
        var stored = readStoredNonce();
        if (stored) {
            nonce = stored.nonce;
            nonceRefreshedAt = stored.ts;
            if (callback) callback();
            return;
        }
        refreshNonce(callback);
    }

    function responseIndicatesStaleNonce(responseText) {
        if (!responseText || responseText.indexOf('nonce') === -1) return false;
        try {
            var response = JSON.parse(responseText);
            return !!(response && response.success === false);
        } catch (err) {
            return false;
        }
    }

    function sendRequest(action, data, isRetry) {
        var payload = buildPayload(action, data);

        debugLog(action, payload);

        var xhr = new XMLHttpRequest();
        xhr.open('POST', config.ajaxUrl, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState !== 4) return;

            debugLog('Response', xhr.responseText);

            if (!isRetry && responseIndicatesStaleNonce(xhr.responseText)) {
                refreshNonce(function() {
                    sendRequest(action, data, true);
                });
            }
        };

        xhr.send(serializePayload(payload));
    }

    function sendBeaconRequest(action, data) {
        var payload = buildPayload(action, data);
        var body = serializePayload(payload);

        if (typeof navigator.sendBeacon === 'function') {
            try {
                var blob = new Blob([body], { type: 'application/x-www-form-urlencoded' });
                if (navigator.sendBeacon(config.ajaxUrl, blob)) {
                    return true;
                }
            } catch (err) {}
        }

        try {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', config.ajaxUrl, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.send(body);
        } catch (err) {}

        return false;
    }

    function initSession() {
        if (sessionStarted) return;
        sessionStarted = true;

        if (!getCookie('rt_wa_session')) {
            setCookie('rt_wa_session', sessionId, 1);
        }

        sendRequest('rt_wa_track_session', {
            landing_page: window.location.href
        });

        sendRequest('rt_wa_track_event', {
            event_type: 'session_start'
        });

        if (isNewVisitor) {
            sendRequest('rt_wa_track_event', {
                event_type: 'visitor_created'
            });
        }
    }

    function trackPageView() {
        sendRequest('rt_wa_track_page_view', {
            page_title: document.title
        });
    }

    function endSessionBeacon() {
        if (sessionEnded) return;
        sessionEnded = true;

        if (typeof navigator.sendBeacon === 'function') {
            var payload = buildPayload('rt_wa_end_session', {
                session_id: sessionId
            });
            var body = serializePayload(payload);
            try {
                if (navigator.sendBeacon(config.ajaxUrl, new Blob([body], { type: 'application/x-www-form-urlencoded' }))) {
                    return;
                }
            } catch (err) {}
        }

        sendRequest('rt_wa_end_session', { session_id: sessionId });
    }

    function getPathname(href) {
        try {
            return new URL(href, window.location.origin).pathname;
        } catch (err) {
            return href;
        }
    }

    function isWhatsAppHref(href) {
        return /wa\.me\/|whatsapp\.com\/|whatsapp:\/\//i.test(href);
    }

    var WHATSAPP_DATA_ATTRS = ['data-whatsapp', 'data-whatsapp-number', 'data-whatsapp-phone', 'data-whatsapp-url', 'data-whatsapp-link', 'data-wa-phone'];

    function closestWhatsAppAttr(el, attrNames, maxDepth) {
        for (var i = 0; el && i < maxDepth; i++) {
            for (var j = 0; j < attrNames.length; j++) {
                var value = el.getAttribute && el.getAttribute(attrNames[j]);
                if (value !== null && value !== undefined) {
                    return value;
                }
            }
            el = el.parentElement;
        }
        return null;
    }

    function hasWhatsAppDataAttr(link) {
        return closestWhatsAppAttr(link, WHATSAPP_DATA_ATTRS, 4) !== null;
    }

    function hasWhatsAppTextSignal(link) {
        var label = (link.getAttribute && (link.getAttribute('aria-label') || link.getAttribute('title'))) || '';
        var text = (link.textContent || '').trim();
        return /whatsapp|واتساب/i.test(label + ' ' + text);
    }

    function matchesInternalPatterns(href) {
        if (!WHATSAPP_PATTERNS.length) return false;

        var pathname = getPathname(href);
        for (var i = 0; i < WHATSAPP_PATTERNS.length; i++) {
            var pattern = WHATSAPP_PATTERNS[i];
            if (!pattern) continue;
            if (href.indexOf(pattern) !== -1 || pathname.indexOf(pattern) !== -1) {
                return true;
            }
        }
        return false;
    }

    function isWhatsAppLink(link, href) {
        if (isWhatsAppHref(href)) return true;
        if (hasWhatsAppDataAttr(link)) return true;
        if (hasWhatsAppTextSignal(link)) return true;
        if (matchesInternalPatterns(href)) return true;
        if (resolvedTargets[href] && resolvedTargets[href].done && resolvedTargets[href].isWhatsApp) return true;
        return false;
    }

    function resolveWhatsAppHref(link, href) {
        if (!href || href === '#' || /^javascript:/i.test(href)) {
            var url = link.getAttribute && (link.getAttribute('data-whatsapp-url') || link.getAttribute('data-whatsapp-link'));
            if (url) return url;
        }
        return href;
    }

    function extractWhatsAppNumber(link, href) {
        var resolved = resolvedTargets[href];
        if (resolved && resolved.done && resolved.number) return resolved.number;

        var match = href.match(/wa\.me\/(\d+)/i) || href.match(/[?&]phone=(\d+)/i);
        if (match) return match[1];

        var el = link;
        for (var i = 0; el && i < 4; i++) {
            var attr = el.getAttribute && (el.getAttribute('data-whatsapp-number') || el.getAttribute('data-whatsapp-phone') || el.getAttribute('data-wa-phone'));
            if (attr) {
                var digits = String(attr).replace(/\D/g, '');
                if (digits) return digits;
            }
            el = el.parentElement;
        }
        return '';
    }

    function markTracked(href) {
        var now = Date.now();
        if (lastTrackedWhatsApp[href] && now - lastTrackedWhatsApp[href] < DEDUPE_WINDOW) {
            return false;
        }
        lastTrackedWhatsApp[href] = now;
        return true;
    }

    function isSameOrigin(href) {
        try {
            var u = new URL(href, window.location.href);
            return u.origin === origin;
        } catch (err) {
            return false;
        }
    }

    function resolveRedirectTarget(href, callback) {
        var cached = resolvedTargets[href];
        if (cached) {
            if (cached.done && callback) callback(cached.isWhatsApp, cached.number);
            return;
        }
        if (!isSameOrigin(href)) return;

        var entry = { done: false, isWhatsApp: false, number: '' };
        resolvedTargets[href] = entry;

        function finish(finalUrl) {
            entry.done = true;
            entry.isWhatsApp = isWhatsAppHref(finalUrl);
            if (entry.isWhatsApp) {
                var match = finalUrl.match(/[?&]phone=(\d+)/i) || finalUrl.match(/wa\.me\/(\d+)/i);
                if (match) entry.number = match[1];
            }
            debugLog('Redirect resolve', href, '->', finalUrl, 'isWhatsApp:', entry.isWhatsApp);
            if (callback) callback(entry.isWhatsApp, entry.number);
        }

        function probe(method) {
            try {
                fetch(href, {
                    method: method,
                    redirect: 'follow',
                    credentials: 'same-origin',
                    cache: 'no-store'
                }).then(function(res) {
                    var expectedUrl = new URL(href, window.location.href).href;
                    var redirected = res.url && res.url !== expectedUrl;
                    if (!redirected && method === 'HEAD') {
                        probe('GET');
                        return;
                    }
                    finish(res.url || href);
                }).catch(function() {
                    if (method === 'HEAD') {
                        probe('GET');
                    } else {
                        finish(href);
                    }
                });
            } catch (err) {
                if (method === 'HEAD') {
                    probe('GET');
                } else {
                    finish(href);
                }
            }
        }

        probe('HEAD');
    }

    function waitForInternalResolution(destination, callback) {
        var entry = resolvedTargets[destination];
        if (!entry) {
            resolveRedirectTarget(destination, function(isWa, number) {
                callback(isWa ? number : null);
            });
            return;
        }
        if (entry.done) {
            callback(entry.isWhatsApp ? entry.number : null);
            return;
        }
        var attempts = 0;
        (function poll() {
            attempts++;
            if (entry.done) {
                callback(entry.isWhatsApp ? entry.number : null);
                return;
            }
            if (attempts > 50) {
                callback(null);
                return;
            }
            setTimeout(poll, 50);
        })();
    }

    function preflightInternalLinks() {
        var links = document.querySelectorAll('a[href]');
        var candidates = [];
        var seen = {};
        for (var i = 0; i < links.length && candidates.length < 40; i++) {
            var link = links[i];
            var href = link.getAttribute('href') || '';
            var destination = resolveWhatsAppHref(link, href);
            if (!destination || destination === '#' || /^javascript:/i.test(destination)) continue;
            if (isWhatsAppHref(destination) || matchesInternalPatterns(destination)) continue;
            if (hasWhatsAppDataAttr(link) || hasWhatsAppTextSignal(link)) continue;
            if (!isSameOrigin(destination) || seen[destination]) continue;
            seen[destination] = true;
            candidates.push(destination);
        }
        var idx = 0;
        function worker() {
            if (idx >= candidates.length) return;
            resolveRedirectTarget(candidates[idx], null);
            idx++;
            setTimeout(worker, 20);
        }
        for (var w = 0; w < 4; w++) worker();
    }

    function findWhatsAppWidget(target) {
        var el = target;
        for (var i = 0; el && i < 5; i++) {
            var label = el.getAttribute && (el.getAttribute('aria-label') || el.getAttribute('title'));
            if (closestWhatsAppAttr(el, WHATSAPP_DATA_ATTRS, 1) !== null || (label && /whatsapp|واتساب/i.test(label))) {
                return el;
            }
            el = el.parentElement;
        }
        return null;
    }

    function dispatchToProviders(payload) {
        var providers = [
            {
                name: 'GTM',
                enabled: function() {
                    return !!config.gtmId && typeof window.dataLayer !== 'undefined';
                },
                track: function(p) {
                    window.dataLayer.push({
                        event: 'whatsapp_click',
                        waWhatsappNumber: p.whatsapp_number,
                        waLinkUrl: p.link_url,
                        waLinkText: p.link_text
                    });
                }
            },
            {
                name: 'GA4',
                enabled: function() {
                    return !!config.ga4Id && typeof window.gtag === 'function';
                },
                track: function(p) {
                    window.gtag('event', 'whatsapp_click', {
                        send_to: config.ga4Id,
                        event_category: 'WhatsApp',
                        event_label: p.whatsapp_number,
                        wa_link_url: p.link_url
                    });
                }
            },
            {
                name: 'Google Ads',
                enabled: function() {
                    return !!config.googleAdsId && typeof window.gtag === 'function';
                },
                track: function(p) {
                    window.gtag('event', 'whatsapp_click', {
                        send_to: config.googleAdsId,
                        event_category: 'WhatsApp',
                        event_label: p.whatsapp_number
                    });
                }
            },
            {
                name: 'Meta Pixel',
                enabled: function() {
                    return !!config.metaPixelId && typeof window.fbq === 'function';
                },
                track: function(p) {
                    window.fbq('track', config.metaEventName || 'Lead', {
                        content_name: 'WhatsApp Click',
                        content_category: 'WhatsApp'
                    });
                }
            },
            {
                name: 'TikTok',
                enabled: function() {
                    return !!config.tiktokPixelId && typeof window.ttq !== 'undefined' && typeof window.ttq.track === 'function';
                },
                track: function(p) {
                    window.ttq.track('Lead', {
                        content_name: 'WhatsApp Click',
                        content_id: p.whatsapp_number
                    });
                }
            },
            {
                name: 'LinkedIn',
                enabled: function() {
                    return !!config.linkedinInsightId && typeof window.lintrk === 'function';
                },
                track: function() {
                    window.lintrk('track', { conversion_id: config.linkedinInsightId });
                }
            },
            {
                name: 'Snapchat',
                enabled: function() {
                    return !!config.snapchatPixelId && typeof window.snaptr === 'function';
                },
                track: function(p) {
                    window.snaptr('track', 'LEAD', {});
                }
            },
            {
                name: 'Pinterest',
                enabled: function() {
                    return !!config.pinterestTagId && typeof window.pintrk === 'function';
                },
                track: function(p) {
                    window.pintrk('track', 'lead', {});
                }
            },
            {
                name: 'Twitter/X',
                enabled: function() {
                    return !!config.twitterPixelId && typeof window.twq === 'function';
                },
                track: function(p) {
                    window.twq('event', config.twitterPixelId, {
                        waNumber: p.whatsapp_number
                    });
                }
            },
            {
                name: 'Microsoft UET',
                enabled: function() {
                    return !!config.bingUetId && typeof window.uetq !== 'undefined';
                },
                track: function(p) {
                    window.uetq.push('event', '', {
                        event_category: 'WhatsApp',
                        event_action: 'click',
                        event_label: p.whatsapp_number
                    });
                }
            },
            {
                name: 'Microsoft Clarity',
                enabled: function() {
                    return !!config.clarityProjectId && typeof window.clarity === 'function';
                },
                track: function() {
                    window.clarity('event', 'whatsapp_click');
                }
            },
            {
                name: 'Reddit',
                enabled: function() {
                    return !!config.redditPixelId && typeof window.rdt === 'function';
                },
                track: function(p) {
                    window.rdt('track', 'Lead', {});
                }
            },
            {
                name: 'Quora',
                enabled: function() {
                    return !!config.quoraPixelId && typeof window.qp === 'function';
                },
                track: function() {
                    window.qp('track', 'Lead', { event_name: 'WhatsApp Click' });
                }
            },
            {
                name: 'Yandex Metrika',
                enabled: function() {
                    return !!config.yandexMetrikaId && typeof window.ym === 'function';
                },
                track: function(p) {
                    window.ym(config.yandexMetrikaId, 'reachGoal', 'whatsapp_click', {
                        waNumber: p.whatsapp_number
                    });
                }
            },
            {
                name: 'HubSpot',
                enabled: function() {
                    return !!config.hubspotId && typeof window._hsq !== 'undefined';
                },
                track: function(p) {
                    window._hsq.push(['trackCustomEvent', {
                        name: 'whatsapp_click',
                        properties: {
                            whatsapp_number: p.whatsapp_number,
                            whatsapp_url: p.link_url
                        }
                    }]);
                }
            },
            {
                name: 'Hotjar',
                enabled: function() {
                    return !!config.hotjarId && typeof window.hj === 'function';
                },
                track: function() {
                    window.hj('event', 'whatsapp_click');
                }
            }
        ];

        for (var i = 0; i < providers.length; i++) {
            try {
                if (providers[i].enabled()) {
                    providers[i].track(payload);
                }
            } catch (err) {
                debugLog('Provider ' + providers[i].name + ' failed', String(err));
            }
        }
    }

    function interceptWhatsAppClick(link, href, resolvedNumber) {
        if (!href || !markTracked(href)) return false;

        var payload = {
            event_type: 'whatsapp_click',
            whatsapp_number: resolvedNumber || extractWhatsAppNumber(link, href),
            page_url: window.location.href,
            link_url: href,
            link_text: (link.textContent || '').trim().slice(0, 120)
        };

        debugLog('WhatsApp click', payload);

        dispatchToProviders(payload);
        sendBeaconRequest('rt_wa_track_event', payload);

        return true;
    }

    function trackWhatsAppWidget(widget) {
        if (widget.getAttribute('data-rt-wa-tracked')) return;
        widget.setAttribute('data-rt-wa-tracked', '1');

        var href = widget.getAttribute('data-whatsapp-url') || widget.getAttribute('data-whatsapp-link') || '';
        var payload = {
            event_type: 'whatsapp_click',
            whatsapp_number: extractWhatsAppNumber(widget, href),
            page_url: window.location.href,
            link_url: href,
            link_text: (widget.textContent || '').trim().slice(0, 120)
        };

        debugLog('WhatsApp widget click', payload);

        dispatchToProviders(payload);
        sendBeaconRequest('rt_wa_track_event', payload);
    }

    function startTracking() {
        if (config.cookieLifetime && (!getCookie('rt_wa_visitor') || !UUID_RE.test(getCookie('rt_wa_visitor')))) {
            setCookie('rt_wa_visitor', uuid, config.cookieLifetime);
        }

        initSession();
        trackPageView();
        preflightInternalLinks();

        setTimeout(function() {
            sendRequest('rt_wa_track_event', {
                event_type: 'session_ping'
            });
        }, 30000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            ensureFreshNonce(startTracking);
        });
    } else {
        ensureFreshNonce(startTracking);
    }

    document.addEventListener('visibilitychange', function() {
        if (document.visibilityState === 'visible' && Date.now() - nonceRefreshedAt > NONCE_TTL) {
            refreshNonce();
        }
    });

    document.addEventListener('click', function(e) {
        if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

        var target = e.target.closest ? e.target.closest('a[href]') : null;
        if (target) {
            var href = target.getAttribute('href') || '';
            var destination = resolveWhatsAppHref(target, href);
            var opensNewTab = !!(target.target && target.target !== '_self');

            if (isWhatsAppLink(target, destination)) {
                if (interceptWhatsAppClick(target, destination)) {
                    if (opensNewTab) {
                        return;
                    }
                    e.preventDefault();
                    setTimeout(function() {
                        window.location.href = destination;
                    }, REDIRECT_DELAY);
                }
                return;
            }

            if (destination !== '#' && !/^javascript:/i.test(destination) && isSameOrigin(destination)) {
                if (opensNewTab) {
                    waitForInternalResolution(destination, function(number) {
                        if (number !== null) {
                            interceptWhatsAppClick(target, destination, number);
                        }
                    });
                    return;
                }
                e.preventDefault();
                waitForInternalResolution(destination, function(number) {
                    if (number !== null) {
                        interceptWhatsAppClick(target, destination, number);
                    }
                    setTimeout(function() {
                        window.location.href = destination;
                    }, number !== null ? REDIRECT_DELAY : 0);
                });
                return;
            }
            return;
        }

        var widget = findWhatsAppWidget(e.target);
        if (widget) {
            trackWhatsAppWidget(widget);
        }
    });

    if ('onpagehide' in window) {
        window.addEventListener('pagehide', endSessionBeacon);
    } else {
        window.addEventListener('beforeunload', endSessionBeacon);
    }

    window.rtWaAnalytics = {
        trackEvent: function(eventType, extraData) {
            sendRequest('rt_wa_track_event', Object.assign({
                event_type: eventType
            }, extraData || {}));
        },
        trackWhatsAppClick: function(href) {
            var link = document.createElement('a');
            link.setAttribute('href', href);
            if (!interceptWhatsAppClick(link, href)) return;
            setTimeout(function() {
                window.location.href = href;
            }, REDIRECT_DELAY);
        },
        getVisitorId: function() {
            return uuid;
        },
        getSessionId: function() {
            return sessionId;
        }
    };
})();
