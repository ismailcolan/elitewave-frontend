(function () {
    var DRAFT_KEY = 'ewQuoteDraft';
    var FALLBACK_IMG = '/assets/images/shapes/new_truck_3.png';

    function readDraft() {
        try {
            return JSON.parse(sessionStorage.getItem(DRAFT_KEY) || '{}') || {};
        } catch (e) {
            return {};
        }
    }

    function writeDraft(partial) {
        var next = Object.assign({}, readDraft(), partial || {});
        if (partial && (partial.source === 'vehicle_catalog' || partial.freshForm === true)) {
            next = Object.assign(stripShipmentFromDraft(next), partial);
        }
        sessionStorage.setItem(DRAFT_KEY, JSON.stringify(next));
        return next;
    }

    var shipmentDraftKeys = [
        'email', 'contact_mobile', 'gst_no', 'company_name',
        'origin_text', 'destination_text', 'origin_city_id', 'destination_city_id',
        'weight', 'weight_kg', 'origin_pin', 'destination_pin',
        'package_length', 'package_width', 'package_height', 'package_dim_uom',
        'transhipment_type', 'locations'
    ];

    function clearFormDraft() {
        var keep = readDraft();
        var next = {
            vehicle_type_code: keep.vehicle_type_code || '',
            vehicle_type_name: keep.vehicle_type_name || '',
            mode_id: keep.mode_id || 0,
            mode_label: keep.mode_label || '',
            transport_kind: keep.transport_kind || '',
            catalog_slug: keep.catalog_slug || ''
        };
        sessionStorage.setItem(DRAFT_KEY, JSON.stringify(next));
        return next;
    }

    function stripShipmentFromDraft(partial) {
        partial = Object.assign({}, partial || {});
        shipmentDraftKeys.forEach(function (key) {
            delete partial[key];
        });
        return partial;
    }

    function openChatAssistant() {
        document.dispatchEvent(new CustomEvent('ew:chat-open'));
        if (typeof window.ewChatOpen === 'function') {
            window.ewChatOpen();
        } else {
            var panel = document.getElementById('ewChatPanel');
            var hidden = !panel || panel.getAttribute('aria-hidden') !== 'false';
            if (hidden) {
                var toggle = document.querySelector('[data-ew-chat-toggle]');
                if (toggle) {
                    toggle.click();
                }
            }
        }
        pulseChatAttention();
    }

    function vehicleImageUrl(code) {
        var c = String(code || '').trim().toUpperCase();
        if (!c) {
            return FALLBACK_IMG;
        }
        return '/assets/images/vehicles/' + encodeURIComponent(c) + '.webp';
    }

    function bindImageFallback(img) {
        if (!img || img.getAttribute('data-ew-fallback-bound')) {
            return;
        }
        img.setAttribute('data-ew-fallback-bound', '1');
        img.addEventListener('error', function () {
            if (img.src.indexOf(FALLBACK_IMG) === -1) {
                img.src = FALLBACK_IMG;
            }
        });
    }

    function catalogImageUrl(card) {
        if (!card) {
            return FALLBACK_IMG;
        }
        var folder = card.getAttribute('data-image-folder') || 'vehicles';
        var slug = card.getAttribute('data-image-slug') || card.getAttribute('data-code') || '';
        if (!slug) {
            return FALLBACK_IMG;
        }
        return '/assets/images/' + encodeURIComponent(folder) + '/' + encodeURIComponent(slug) + '.webp';
    }

    function parseNum(value) {
        var n = parseFloat(String(value || '').replace(/,/g, ''));
        return isNaN(n) ? null : n;
    }

    function vehicleMatchesFilters(card, filters) {
        if (filters.q) {
            var hay = (
                (card.getAttribute('data-name') || '') + ' ' +
                (card.getAttribute('data-code') || '')
            ).toLowerCase();
            if (hay.indexOf(filters.q) === -1) {
                return false;
            }
        }
        if (filters.body && card.getAttribute('data-body') !== filters.body) {
            return false;
        }
        if (filters.minLength !== null) {
            var len = parseNum(card.getAttribute('data-length'));
            if (len !== null && len < filters.minLength) {
                return false;
            }
        }
        if (filters.minPayload !== null) {
            var cap = parseNum(card.getAttribute('data-capacity-kg'));
            if (cap !== null && cap < filters.minPayload) {
                return false;
            }
        }
        return true;
    }

    function applyCatalogFilters(root) {
        var grid = root.querySelector('[data-ew-vcatalog-grid]');
        var empty = root.querySelector('[data-ew-vcatalog-empty]');
        if (!grid) {
            return;
        }
        var filters = {
            q: (root.querySelector('[data-ew-filter-search]')?.value || '').trim().toLowerCase(),
            body: root.querySelector('[data-ew-filter-body]')?.value || '',
            minLength: parseNum(root.querySelector('[data-ew-filter-length]')?.value),
            minPayload: parseNum(root.querySelector('[data-ew-filter-payload]')?.value)
        };
        var visible = 0;
        grid.querySelectorAll('[data-ew-vcatalog-card]').forEach(function (card) {
            var show = vehicleMatchesFilters(card, filters);
            card.hidden = !show;
            if (show) {
                visible += 1;
            }
        });
        if (empty) {
            empty.hidden = visible > 0;
        }
    }

    var quoteToastTimer = null;

    function getQuoteToastEl() {
        var el = document.getElementById('ew-vcatalog-quote-toast');
        if (!el) {
            el = document.createElement('div');
            el.id = 'ew-vcatalog-quote-toast';
            el.className = 'ew-vcatalog-quote-toast';
            el.setAttribute('role', 'status');
            el.setAttribute('aria-live', 'polite');
            el.hidden = true;
            document.body.appendChild(el);
        }
        return el;
    }

    function showQuoteToast(title, message) {
        var el = getQuoteToastEl();
        el.innerHTML = '<strong class="ew-vcatalog-quote-toast__title"></strong>' +
            '<span class="ew-vcatalog-quote-toast__text"></span>' +
            '<button type="button" class="ew-vcatalog-quote-toast__action" data-ew-toast-open-chat>Open assistant</button>';
        el.querySelector('.ew-vcatalog-quote-toast__title').textContent = title || '';
        el.querySelector('.ew-vcatalog-quote-toast__text').textContent = message || '';
        el.hidden = false;
        el.classList.add('is-visible');
        var action = el.querySelector('[data-ew-toast-open-chat]');
        if (action && !action.getAttribute('data-ew-bound')) {
            action.setAttribute('data-ew-bound', '1');
            action.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();
                openChatAssistant();
            });
        }
        if (quoteToastTimer) {
            clearTimeout(quoteToastTimer);
        }
        quoteToastTimer = setTimeout(function () {
            el.classList.remove('is-visible');
            el.hidden = true;
        }, 10000);
    }

    function pulseChatAttention() {
        var chat = document.getElementById('ewChat');
        if (chat) {
            chat.classList.add('ew-chat--attention');
            window.setTimeout(function () {
                chat.classList.remove('ew-chat--attention');
            }, 4500);
        }
        var launcher = document.querySelector('[data-ew-chat-toggle]');
        if (launcher && typeof launcher.scrollIntoView === 'function') {
            try {
                launcher.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } catch (e) {
                launcher.scrollIntoView(false);
            }
        }
    }

    function clearQuoteVisualState(root) {
        var scope = root || document;
        scope.querySelectorAll('.ew-vcatalog-card--quote-active, .ew-vcatalog-card--quote-pending').forEach(function (node) {
            node.classList.remove('ew-vcatalog-card--quote-active', 'ew-vcatalog-card--quote-pending');
        });
        scope.querySelectorAll('[data-ew-vcatalog-quote].is-opening, [data-ew-vcatalog-quote].is-ready').forEach(function (quoteBtn) {
            quoteBtn.classList.remove('is-opening', 'is-ready');
            quoteBtn.disabled = false;
            quoteBtn.innerHTML = 'Get Quote <i class="icon-right-arrow-up" aria-hidden="true"></i>';
            quoteBtn.removeAttribute('aria-label');
        });
    }

    function markQuoteButtonReady(btn, serviceName) {
        btn.classList.remove('is-opening');
        btn.classList.add('is-ready');
        btn.disabled = false;
        btn.innerHTML = 'Continue in chat <i class="icon-right-arrow-up" aria-hidden="true"></i>';
        btn.setAttribute('aria-label', 'Quote form opened for ' + serviceName + '. Open the assistant to continue.');
    }

    function openQuoteFromCard(btn) {
        var card = btn.closest('[data-ew-vcatalog-card]');
        if (!card) {
            return;
        }
        var serviceName = card.getAttribute('data-name') || 'this option';
        if (btn.classList.contains('is-ready')) {
            openChatAssistant();
            showQuoteToast('Quote in progress', 'Your quote form for ' + serviceName + ' is in ELWA360 Assistant (bottom right).');
            return;
        }
        var root = btn.closest('[data-ew-vcatalog]') || document;
        clearQuoteVisualState(root);
        var requestId = 'vcq_' + String(Date.now()) + '_' + Math.random().toString(36).slice(2, 8);
        var draft = writeDraft({
            vehicle_type_code: (card.getAttribute('data-code') || '').toUpperCase().replace(/-/g, '_'),
            vehicle_type_name: serviceName,
            mode_id: parseInt(card.getAttribute('data-mode-id') || '0', 10) || 0,
            mode_label: card.getAttribute('data-mode-label') || 'Road Transport',
            transport_kind: card.getAttribute('data-transport-kind') || 'road',
            catalog_slug: card.getAttribute('data-image-slug') || card.getAttribute('data-code') || ''
        });
        var payload = Object.assign({}, draft, {
            source: 'vehicle_catalog',
            freshForm: true,
            open: true,
            request_id: requestId
        });
        btn.classList.add('is-opening');
        btn.disabled = true;
        card.classList.add('ew-vcatalog-card--quote-pending');
        showQuoteToast(
            'Opening quote form',
            'We are loading your quote for ' + serviceName + '. Complete the form in ELWA360 Assistant.'
        );
        pulseChatAttention();

        function onReady(event) {
            var detail = (event && event.detail) || {};
            if (detail.request_id && detail.request_id !== requestId) {
                return;
            }
            document.removeEventListener('ew:quote-request-ready', onReady);
            document.removeEventListener('ew:quote-request-failed', onFail);
            card.classList.remove('ew-vcatalog-card--quote-pending');
            card.classList.add('ew-vcatalog-card--quote-active');
            markQuoteButtonReady(btn, serviceName);
            showQuoteToast(
                'Quote form ready',
                'Fill in origin, destination, and weight for ' + serviceName + ', then tap Send Request.'
            );
        }

        function onFail(event) {
            var detail = (event && event.detail) || {};
            if (detail.request_id && detail.request_id !== requestId) {
                return;
            }
            document.removeEventListener('ew:quote-request-ready', onReady);
            document.removeEventListener('ew:quote-request-failed', onFail);
            btn.classList.remove('is-opening');
            btn.disabled = false;
            card.classList.remove('ew-vcatalog-card--quote-pending');
            showQuoteToast('Could not open quote', 'Please try again or use the chat assistant.');
        }

        document.addEventListener('ew:quote-request-ready', onReady);
        document.addEventListener('ew:quote-request-failed', onFail);
        window.setTimeout(function () {
            if (!btn.classList.contains('is-opening')) {
                return;
            }
            document.removeEventListener('ew:quote-request-ready', onReady);
            document.removeEventListener('ew:quote-request-failed', onFail);
            card.classList.remove('ew-vcatalog-card--quote-pending');
            card.classList.add('ew-vcatalog-card--quote-active');
            markQuoteButtonReady(btn, serviceName);
        }, 15000);

        if (typeof window.ewOpenQuoteRequest === 'function') {
            window.ewOpenQuoteRequest(payload);
        } else {
            document.dispatchEvent(new CustomEvent('ew:open-quote-request', { detail: payload }));
        }
    }

    function initCatalog(root) {
        if (!root || root.getAttribute('data-ew-vcatalog-ready')) {
            return;
        }
        root.setAttribute('data-ew-vcatalog-ready', '1');
        root.querySelectorAll('[data-ew-vcatalog-img]').forEach(bindImageFallback);
        root.querySelectorAll('[data-ew-vcatalog-quote]').forEach(function (btn) {
            btn.addEventListener('click', function (event) {
                event.preventDefault();
                openQuoteFromCard(btn);
            });
        });
        var helpBtn = root.querySelector('[data-ew-help-choose]');
        if (helpBtn) {
            helpBtn.addEventListener('click', function (event) {
                event.preventDefault();
                if (typeof window.ewChatStartHelpMeChoose === 'function') {
                    window.ewChatStartHelpMeChoose();
                } else {
                    document.dispatchEvent(new CustomEvent('ew:start-help-choose'));
                }
            });
        }
        ['input', 'change'].forEach(function (evt) {
            root.addEventListener(evt, function (event) {
                if (event.target && event.target.matches('[data-ew-filter-search], [data-ew-filter-body], [data-ew-filter-length], [data-ew-filter-payload]')) {
                    applyCatalogFilters(root);
                }
            });
        });
        applyCatalogFilters(root);
    }

    window.ewVehicleCatalog = {
        readDraft: readDraft,
        writeDraft: writeDraft,
        clearFormDraft: clearFormDraft,
        stripShipmentFromDraft: stripShipmentFromDraft,
        openChatAssistant: openChatAssistant,
        vehicleImageUrl: vehicleImageUrl,
        bindImageFallback: bindImageFallback
    };

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-ew-vcatalog]').forEach(initCatalog);
    });
})();