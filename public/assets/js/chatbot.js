(function () {
    if (window.__ewChatInit) {
        return;
    }
    window.__ewChatInit = true;

    var root = document.getElementById('ewChat');
    if (!root) {
        return;
    }

    var endpoint = root.getAttribute('data-endpoint');
    var trackingPage = root.getAttribute('data-page') || '/track-shipment';
    var csrf = root.getAttribute('data-csrf') || '';
    var panel = document.getElementById('ewChatPanel');
    var messages = root.querySelector('[data-ew-chat-messages]');
    var form = root.querySelector('[data-ew-chat-form]');
    var input = document.getElementById('ewChatInput');
    var sendButton = root.querySelector('[data-ew-chat-send]');
    var toggleButton = root.querySelector('[data-ew-chat-toggle]');

    var quoteOptionsUrl = root.getAttribute('data-quote-options') || '';
    var quoteUrl = root.getAttribute('data-quote') || '';
    var enquiryUrl = root.getAttribute('data-enquiry') || '';
    var customerUrl = root.getAttribute('data-customer') || '';
    var logUrl = root.getAttribute('data-log') || '';
    var trackVerifyUrl = root.getAttribute('data-track-verify') || '';
    var quoteRequestUrl = root.getAttribute('data-quote-request') || '';
    var vehiclesSuggestUrl = root.getAttribute('data-vehicles-suggest') || '';
    var contactUrl = root.getAttribute('data-contact-url') || '/contact';

    var state = {
        open: false,
        loading: false,
        step: 'home',
        trackAuth: { verified: false, mobile: '' },
        trackingLookups: 0,
        visitor: { name: '', mobile: '', customerMode: 'new', client: null },
        quote: null,
        catalog: null,
        quoteRequestPrefill: null,
        pendingQuestion: '',
        enquiryToken: '',
        abortController: null,
        generation: 0
    };

    var MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    function plain(value) {
        return String(value == null ? '' : value).replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
    }

    function placeName(value) {
        var text = plain(value);
        if (!text || /^\d+$/.test(text)) {
            return '';
        }
        return text;
    }

    function formatClock(date) {
        var hours = date.getHours();
        var minutes = String(date.getMinutes()).padStart(2, '0');
        var suffix = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12 || 12;
        return hours + ':' + minutes + ' ' + suffix;
    }

    function formatTime(time) {
        var raw = plain(time);
        if (!raw) {
            return '';
        }
        var match = raw.match(/^(\d{1,2}):(\d{2})(?::\d{2})?\s*(AM|PM)?$/i);
        if (!match) {
            return raw;
        }
        var hours = parseInt(match[1], 10);
        var suffix = match[3];
        if (!suffix) {
            suffix = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12 || 12;
        }
        return hours + ':' + match[2] + ' ' + suffix.toUpperCase();
    }

    function formatWhen(date, time) {
        var rawDate = plain(date);
        if (!rawDate) {
            return '';
        }
        var parts = rawDate.split(/[\/.\-]/);
        var datePart = rawDate;
        if (parts.length === 3) {
            var day;
            var monthIndex;
            var year;
            if (parts[0].length === 4) {
                year = parts[0];
                monthIndex = parseInt(parts[1], 10) - 1;
                day = parts[2];
            } else {
                day = parts[0];
                monthIndex = parseInt(parts[1], 10) - 1;
                year = parts[2];
            }
            if (MONTHS[monthIndex]) {
                datePart = String(parseInt(day, 10)) + ' ' + MONTHS[monthIndex] + ' ' + year;
            }
        }
        var clock = formatTime(time);
        return clock ? datePart + ', ' + clock : datePart;
    }

    function scrollMessages() {
        messages.scrollTop = messages.scrollHeight;
    }

    function addMessage(role, content, rich) {
        var row = document.createElement('div');
        row.className = 'ew-chat__row ew-chat__row--' + role;

        var bubble = document.createElement('div');
        bubble.className = 'ew-chat__bubble' + (rich ? ' ew-chat__bubble--rich' : '');

        if (typeof content === 'string') {
            bubble.appendChild(document.createTextNode(content));
        } else if (content) {
            bubble.appendChild(content);
        }

        var time = document.createElement('time');
        time.className = 'ew-chat__time';
        time.dateTime = new Date().toISOString();
        time.textContent = formatClock(new Date());
        bubble.appendChild(time);

        row.appendChild(bubble);
        messages.appendChild(row);
        scrollMessages();
        return row;
    }

    function showTyping() {
        removeTyping();
        var row = document.createElement('div');
        row.className = 'ew-chat__row ew-chat__row--bot';
        row.setAttribute('data-ew-typing', '1');
        var bubble = document.createElement('div');
        bubble.className = 'ew-chat__bubble';
        bubble.innerHTML = '<span class="ew-chat__typing" aria-label="Checking shipment"><span></span><span></span><span></span></span>';
        row.appendChild(bubble);
        messages.appendChild(row);
        scrollMessages();
    }

    function removeTyping() {
        var node = messages.querySelector('[data-ew-typing]');
        if (node) {
            node.remove();
        }
    }

    function setOpen(next) {
        state.open = next;
        root.classList.toggle('is-open', next);
        panel.setAttribute('aria-hidden', next ? 'false' : 'true');
        toggleButton.setAttribute('aria-expanded', next ? 'true' : 'false');
        toggleButton.querySelector('.ew-chat__sr').textContent = next ? 'Close ELWA360 Assistant' : 'Open ELWA360 Assistant';
        if (next) {
            window.setTimeout(function () {
                input.focus();
            }, 180);
            scrollMessages();
        }
    }

    function syncSendButton() {
        sendButton.disabled = state.loading || input.value.trim() === '';
    }

    function resetConversation() {
        if (state.abortController) {
            state.abortController.abort();
            state.abortController = null;
        }
        state.generation += 1;
        state.loading = false;
        state.step = 'home';
        state.trackAuth = { verified: false, mobile: '' };
        state.trackingLookups = 0;
        state.visitor = { name: '', mobile: '', customerMode: 'new', client: null };
        state.quote = null;
        state.catalog = null;
        state.quoteRequestPrefill = null;
        state.pendingQuestion = '';
        state.enquiryToken = '';
        messages.textContent = '';
        input.value = '';
        input.placeholder = 'Type your message';
        input.maxLength = 500;
        syncSendButton();
        showServiceHome();
    }

    var serviceMenuItems = [
        {
            value: 'Track the Consignment',
            icon: 'fa-box',
            title: 'Track your shipments and consignments',
            desc: 'Track your shipment and get the latest delivery updates.'
        },
        {
            value: 'Support',
            icon: 'fa-headset',
            title: 'Raise enquiries or register complaints',
            desc: 'Get in touch with our support team.'
        },
        {
            value: 'Request for Quote',
            icon: 'fa-file-alt',
            title: 'Request quotations for your logistics requirements',
            desc: 'Submit your shipment requirements and receive a quotation.'
        }
    ];

    function buildServiceMenu(inBubble) {
        var row = document.createElement('div');
        row.className = 'ew-chat__choices ew-chat__choices--menu' + (inBubble ? ' ew-chat__choices--in-bubble' : '');
        serviceMenuItems.forEach(function (item) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'ew-chat__choice ew-chat__choice--menu';
            btn.setAttribute('data-ew-choice', item.value);
            btn.setAttribute('data-ew-label', item.title);
            btn.setAttribute('title', item.desc);
            btn.innerHTML =
                '<span class="ew-chat__choice-icon"><i class="fas ' + item.icon + '" aria-hidden="true"></i></span>' +
                '<span class="ew-chat__choice-title">' + item.title + '</span>';
            row.appendChild(btn);
        });
        return row;
    }

    function showServiceHome() {
        state.step = 'home';
        state.trackAuth.verified = false;
        state.trackAuth.mobile = '';

        var row = document.createElement('div');
        row.className = 'ew-chat__row ew-chat__row--bot';
        var bubble = document.createElement('div');
        bubble.className = 'ew-chat__bubble ew-chat__bubble--rich ew-chat__bubble--welcome';

        var intro = document.createElement('div');
        intro.className = 'ew-chat__welcome-copy';
        intro.textContent = '👋 Hello! I\'m ELWA, your EliteWave360 Logistics AI Assistant.\n'
            + 'I\'m here to make your logistics experience simpler, faster and more convenient.\n\n'
            + 'You can chat with me to:';
        bubble.appendChild(intro);
        bubble.appendChild(buildServiceMenu(true));

        var outro = document.createElement('div');
        outro.className = 'ew-chat__welcome-copy ew-chat__welcome-copy--outro';
        outro.textContent = 'I\'m available to assist you anytime. How can I help you today?\n'
            + 'Let\'s make logistics effortless with ELWA! 🚀';
        bubble.appendChild(outro);

        var time = document.createElement('time');
        time.className = 'ew-chat__time';
        time.dateTime = new Date().toISOString();
        time.textContent = formatClock(new Date());
        bubble.appendChild(time);

        row.appendChild(bubble);
        messages.appendChild(row);
        scrollMessages();

        input.placeholder = 'Choose a service below';
        input.maxLength = 80;
    }

    function addServiceCards() {
        messages.appendChild(buildServiceMenu(false));
        scrollMessages();
    }

    function openSupport() {
        addMessage('bot', 'Opening Contact Us...');
        setOpen(false);
        window.location.href = contactUrl;
    }

    async function verifyTrackMobile(mobile) {
        if (!trackVerifyUrl) {
            addMessage('bot', 'Verification is unavailable right now. Please try again.');
            return false;
        }
        state.loading = true;
        syncSendButton();
        showTyping();
        try {
            var result = await requestJson(trackVerifyUrl, { mobile: mobile });
            removeTyping();
            if (!result.ok || !result.payload || result.payload.status !== 'success' || !result.payload.verified) {
                addMessage('bot', 'We couldn\'t find a customer associated with this mobile number. Please check your number or contact our support team.');
                addChoices([
                    { label: 'Try Again', value: 'Try Again' },
                    { label: 'Support', value: 'Support' }
                ]);
                state.step = 'track_mobile_failed';
                return false;
            }
            state.trackAuth.verified = true;
            state.trackAuth.mobile = mobile;
            state.visitor.mobile = mobile;
            addMessage('bot', 'Your mobile number has been verified successfully. Please enter your AWB / Consignment Number.');
            state.step = 'tracking';
            input.placeholder = '12-digit tracking number';
            input.maxLength = 20;
            return true;
        } catch (error) {
            removeTyping();
            addMessage('bot', 'Verification failed. Please try again.');
            return false;
        } finally {
            state.loading = false;
            syncSendButton();
        }
    }

    var quoteShipmentFieldKeys = [
        'email', 'contact_mobile', 'gst_no', 'company_name',
        'origin_text', 'destination_text', 'origin_city_id', 'destination_city_id',
        'weight', 'weight_kg', 'origin_pin', 'destination_pin',
        'package_length', 'package_width', 'package_height', 'package_dim_uom',
        'transhipment_type', 'locations'
    ];

    function withoutSavedShipmentFields(obj) {
        var out = Object.assign({}, obj || {});
        quoteShipmentFieldKeys.forEach(function (key) {
            delete out[key];
        });
        return out;
    }

    function mergeQuotePrefill(base) {
        base = base || {};
        var draft = {};
        if (window.ewVehicleCatalog && window.ewVehicleCatalog.readDraft) {
            draft = window.ewVehicleCatalog.readDraft() || {};
        }
        var resumeShipment = !!base.resumeShipment;
        var freshCatalog = base.source === 'vehicle_catalog' || base.freshForm === true;
        if (!resumeShipment) {
            draft = withoutSavedShipmentFields(draft);
        }
        var stale = (!resumeShipment || freshCatalog) ? null : state.quoteRequestPrefill;
        if (stale && !resumeShipment) {
            stale = withoutSavedShipmentFields(stale);
        }
        return Object.assign({}, draft, stale || {}, base);
    }

    async function startQuoteRequestFlow(prefill) {
        prefill = mergeQuotePrefill(prefill);
        state.quoteRequestPrefill = prefill;
        var intro = 'Please share your shipment details in the form below.\nOur team will review your requirements and get back to you with a quotation.';
        if (prefill.vehicle_type_name) {
            intro = 'Selected vehicle: ' + prefill.vehicle_type_name + ' (' + (prefill.vehicle_type_code || '') + ').\n' +
                'Confirm the details below and complete any missing fields.';
        } else if (prefill.mode_label) {
            intro = 'Mode: ' + prefill.mode_label + '.\nComplete the quotation form below.';
        }
        addMessage('bot', intro);
        state.loading = true;
        syncSendButton();
        showTyping();
        try {
            var result = await requestJson(quoteOptionsUrl);
            removeTyping();
            var modes = result.payload && result.payload.modes ? result.payload.modes : [];
            if (!result.ok || !modes.length) {
                addMessage('bot', 'Quote form is unavailable right now. Please try again.');
                showServiceHome();
                document.dispatchEvent(new CustomEvent('ew:quote-request-failed', {
                    detail: { request_id: prefill.request_id || '' }
                }));
                return;
            }
            state.catalog = { modes: modes, days: result.payload.delivery_days || [] };
            state.step = 'quote_request_form';
            if (window.ewChatQuoteForm && window.ewChatQuoteForm.mount) {
                window.ewChatQuoteForm.mount({
                    messages: messages,
                    scrollMessages: scrollMessages,
                    addMessage: addMessage,
                    showServiceHome: showServiceHome,
                    finishWithMenu: finishWithMenu,
                    requestJson: requestJson,
                    newToken: newToken,
                    quoteOptionsUrl: quoteOptionsUrl,
                    quoteRequestUrl: quoteRequestUrl,
                    catalog: state.catalog,
                    prefill: prefill,
                    setLoading: function (next) {
                        state.loading = next;
                        syncSendButton();
                    },
                    onDraftChange: function (partial) {
                        if (window.ewVehicleCatalog && window.ewVehicleCatalog.writeDraft) {
                            window.ewVehicleCatalog.writeDraft(partial);
                        }
                    },
                    onQuoteSubmitted: function () {
                        state.quoteRequestPrefill = withoutSavedShipmentFields(state.quoteRequestPrefill);
                        state.step = 'done';
                        if (window.ewVehicleCatalog && window.ewVehicleCatalog.clearFormDraft) {
                            window.ewVehicleCatalog.clearFormDraft();
                        }
                        messages.querySelectorAll('[data-ew-quote-form]').forEach(function (node) {
                            var staleRow = node.closest('.ew-chat__row');
                            if (staleRow) {
                                staleRow.remove();
                            }
                        });
                    }
                });
                document.dispatchEvent(new CustomEvent('ew:quote-request-ready', {
                    detail: {
                        request_id: prefill.request_id || '',
                        vehicle_type_name: prefill.vehicle_type_name || '',
                        catalog_slug: prefill.catalog_slug || ''
                    }
                }));
            } else {
                addMessage('bot', 'Quote form failed to load. Please refresh and try again.');
                showServiceHome();
                document.dispatchEvent(new CustomEvent('ew:quote-request-failed', {
                    detail: { request_id: prefill.request_id || '' }
                }));
            }
        } catch (error) {
            removeTyping();
            addMessage('bot', 'Quote form is unavailable right now. Please try again.');
            showServiceHome();
            document.dispatchEvent(new CustomEvent('ew:quote-request-failed', {
                detail: { request_id: (prefill && prefill.request_id) || '' }
            }));
        } finally {
            state.loading = false;
            syncSendButton();
        }
    }

    function customerTypeChoices() {
        return [
            { label: 'New client (not in system)', value: 'new' },
            { label: 'Existing client', value: 'existing' }
        ];
    }

    function customerTypeFrom(text) {
        var value = String(text || '').toLowerCase();
        if (value === 'new' || value === 'new client' || value === 'new client (not in system)') {
            return 'new';
        }
        if (value === 'existing' || value === 'existing client') {
            return 'existing';
        }
        return '';
    }

    function showNewWelcome() {
        addMessage('bot', 'Welcome to EliteWave360! 🌟✨\n\n' +
            'We\'re glad you\'re here. With ELWA360 you can:\n' +
            '📦 Track consignments\n' +
            '📝 Request quotations\n' +
            '💬 Ask questions anytime\n\n' +
            'Pick an option below. Choose Request a Quote when you\'re ready for a quotation. 🚀');
    }

    function showExistingWelcome(client) {
        var company = client.party_name || 'your account';
        addMessage('bot', 'Welcome back, ' + state.visitor.name + '! 🤝\n\n' +
            'We found your EliteWave360 client profile:\n' +
            '🏢 ' + company + '\n\n' +
            'You can track shipments, request a new quote, or ask us anything. What would you like to do?');
    }

    async function lookupExistingClient() {
        if (!customerUrl) {
            addMessage('bot', 'I couldn\'t verify existing clients right now. Please try again shortly.');
            ask('customer_type', 'Are you a new or existing customer?', customerTypeChoices(), 'Choose customer type', 40);
            return;
        }

        var gen = state.generation;
        state.loading = true;
        syncSendButton();
        showTyping();
        try {
            var url = customerUrl + (customerUrl.indexOf('?') === -1 ? '?' : '&') + 'mobile=' + encodeURIComponent(state.visitor.mobile);
            var result = await requestJson(url);
            removeTyping();
            if (gen !== state.generation) {
                return;
            }
            if (!result.ok || !result.payload || result.payload.status !== 'success') {
                addMessage('bot', 'I couldn\'t check our client records. Please try again.');
                ask('customer_type', 'Are you a new or existing customer?', customerTypeChoices(), 'Choose customer type', 40);
                return;
            }
            if (!result.payload.found) {
                state.visitor.customerMode = 'new';
                state.visitor.client = null;
                addMessage('bot', 'We couldn\'t find mobile ' + state.visitor.mobile + ' in our client records.\n\n' +
                    'You can continue as a new client, or contact us if you think this is an error.');
                addChoices([
                    { label: 'New client (not in system)', value: 'new' },
                    { label: 'Ask a Question', value: 'Ask a Question' }
                ]);
                state.step = 'customer_not_found';
                return;
            }
            state.visitor.customerMode = 'existing';
            state.visitor.client = {
                client_id: result.payload.client_id,
                party_name: result.payload.party_name || '',
                contact_person: result.payload.contact_person || '',
                email: result.payload.email || ''
            };
            showExistingWelcome(state.visitor.client);
            showMenu();
        } catch (error) {
            removeTyping();
            addMessage('bot', 'I couldn\'t check our client records. Please try again.');
            ask('customer_type', 'Are you a new or existing customer?', customerTypeChoices(), 'Choose customer type', 40);
        } finally {
            if (gen === state.generation) {
                state.loading = false;
                syncSendButton();
            }
        }
    }

    function beginNewClient() {
        state.visitor.customerMode = 'new';
        state.visitor.client = null;
        showNewWelcome();
        showMenu();
    }

    function afterQuoteTypeSelected() {
        if (state.visitor.client && state.visitor.client.client_id) {
            state.quote.party_name = state.visitor.client.party_name || '';
            var attnHint = state.visitor.client.contact_person || state.visitor.name;
            ask('quote_attn', 'Kind Attn. for this quote is ' + attnHint + '. Type a different name, or send Yes to keep this one.', null, 'Kind Attn.', 150);
            return;
        }
        ask('quote_company', 'What is the company or customer name?', null, 'Company or customer name', 255);
    }

    function extractCodes(text) {
        var found = [];
        var seen = {};
        var blobs = String(text).match(/\d[\d\s-]{10,}\d/g) || [];
        blobs.forEach(function (blob) {
            var digits = blob.replace(/\D/g, '');
            if (digits.length === 12 && !seen[digits]) {
                seen[digits] = true;
                found.push(digits);
            }
        });
        return found;
    }

    function hasWrongLengthNumber(text) {
        var chunks = String(text).split(/[^\d\s-]+/);
        return chunks.some(function (chunk) {
            var digits = chunk.replace(/\D/g, '');
            return digits.length >= 5 && digits.length !== 12;
        });
    }

    function eventStamp(event) {
        var date = plain(event.date);
        var parts = date.split('-');
        if (parts.length !== 3) {
            return 0;
        }
        var iso = parts[0].length === 4
            ? parts.join('-') + 'T' + (event.time || '00:00:00')
            : parts[2] + '-' + parts[1] + '-' + parts[0] + 'T' + (event.time || '00:00:00');
        var stamp = new Date(iso).getTime();
        return isNaN(stamp) ? 0 : stamp;
    }

    function statusIcon(statusId, name) {
        var label = (name || '').toLowerCase();
        if (label.indexOf('partial') !== -1) {
            return 'fa-boxes';
        }
        if (statusId >= 8 || label.indexOf('deliver') !== -1) {
            return 'fa-check-circle';
        }
        if (statusId === 7 || label.indexOf('out for') !== -1) {
            return 'fa-shipping-fast';
        }
        if (statusId >= 3) {
            return 'fa-truck';
        }
        if (statusId === 2) {
            return 'fa-box-open';
        }
        return 'fa-clipboard-check';
    }

    function milestoneRank(statusId) {
        var id = parseInt(statusId, 10) || 1;
        if (id >= 8) return 8;
        if (id === 7) return 7;
        if (id >= 3) return 3;
        if (id === 2) return 2;
        return 1;
    }

    function eventLocation(event) {
        return placeName(event.origin) || placeName(event.destination);
    }

    function eventPlace(event) {
        var origin = placeName(event.origin);
        var destination = placeName(event.destination);
        if (origin && destination && origin !== destination) {
            return origin + ' → ' + destination;
        }
        return origin || destination;
    }

    function formatDateTime(value) {
        var text = plain(value);
        if (!text) {
            return '';
        }
        var bits = text.split(' ');
        if (bits.length === 1) {
            return formatWhen(bits[0], '');
        }
        return formatWhen(bits[0], bits.slice(1).join(' '));
    }

    function formatExpectedDelivery(details) {
        var raw = plain(details && details.expected_delivery);
        if (!raw || /^to be updated$/i.test(raw)) {
            return '';
        }
        var formatted = formatDateTime(raw);
        return formatted || raw;
    }

    function buildTrackingFollowUp(statusId, isPartial, expected) {
        var follow = 'Your consignment is booked.';
        if (isPartial) {
            follow = 'Your consignment is partially delivered.';
        } else if (statusId >= 8) {
            follow = 'Your consignment has been delivered.';
        } else if (statusId === 7) {
            follow = 'Your consignment is out for delivery.';
        } else if (statusId >= 3) {
            follow = 'Your consignment is in transit.';
        } else if (statusId === 2) {
            follow = 'Your consignment has been picked up.';
        }
        if (expected) {
            follow += '\n\nExpected delivery: ' + expected + '.';
        } else if (statusId < 8 && !isPartial) {
            follow += '\n\nExpected delivery: To be updated.';
        }
        follow += '\n\nWould you like to track another consignment?';
        return follow;
    }

    function signOffFromTracking() {
        var count = state.trackingLookups || 0;
        var lines = [
            'Thank you for using ELWA360 Logistics Assistant.',
            count > 1
                ? 'You have checked ' + count + ' consignment' + (count === 1 ? '' : 's') + ' today.'
                : '',
            'We are here whenever you need tracking, quotations, or support.',
            'Wishing you smooth deliveries!'
        ].filter(function (line) { return line; });
        addMessage('bot', lines.join('\n\n'));
        state.step = 'signoff_done';
        input.placeholder = 'Close the chat or clear to start again';
        input.maxLength = 80;
    }

    function buildBookedDetails(details) {
        var grn = plain(details.grn_no);
        var consignor = plain(details.consignor);
        var consignee = plain(details.consignee);
        var origin = placeName(details.origin);
        var destination = placeName(details.destination);
        var mode = plain(details.mode);
        if (!grn && !origin) {
            return '';
        }
        var message = 'Your consignment <strong style="color:#000;">' + grn + '</strong> from ' +
            '<strong style="color:#000;">' + consignor + '</strong> (' +
            '<strong style="color:#000;">' + origin + '</strong>) to ' +
            '<strong style="color:#000;">' + consignee + '</strong> (' +
            '<strong style="color:#000;">' + destination + '</strong>) has been booked successfully';
        if (mode) {
            message += ' via <strong style="color:#000;">' + mode + '</strong>';
        }
        message += '. Thank you for choosing EliteWave360 Logistics.';
        return message;
    }

    function appendTimelineMessage(parent, raw) {
        var html = String(raw || '').trim();
        if (!html) {
            return;
        }
        var block = document.createElement('div');
        block.className = 'ew-timeline__desc';
        if (/<[a-z][\s\S]*>/i.test(html)) {
            block.innerHTML = html;
        } else {
            block.textContent = plain(html);
        }
        parent.appendChild(block);
    }

    function prepareHistory(data) {
        var details = data.consignment_details || {};
        var history = (data.tracking_history || []).filter(function (event) {
            return parseInt(event.status_id, 10) !== 1;
        }).map(function (event) {
            return Object.assign({}, event);
        });

        if (details.grn_date || details.grn_no || details.origin) {
            history.unshift({
                status_id: 1,
                status: 'Consignment Booked',
                status_name: 'Consignment Booked',
                date: details.grn_date || '',
                time: details.booking_time || '',
                origin: details.origin || '',
                destination: details.destination || '',
                details: buildBookedDetails(details)
            });
        }

        history.sort(function (a, b) {
            var timeDiff = eventStamp(a) - eventStamp(b);
            if (timeDiff !== 0) {
                return timeDiff;
            }
            return (parseInt(a.status_id, 10) || 0) - (parseInt(b.status_id, 10) || 0);
        });

        return history;
    }

    function buildTimeline(history, currentStatusId, isComplete) {
        var items = history.map(function (event, index) {
            var when = formatWhen(event.date, event.time);
            return {
                state: index === history.length - 1 && isComplete ? 'done' : (index === history.length - 1 ? 'current' : 'done'),
                title: plain(event.status || event.status_name) || 'Status update',
                place: eventPlace(event),
                when: when,
                message: event.details || ''
            };
        });

        if (!isComplete) {
            var rank = milestoneRank(currentStatusId);
            var pending = [];
            if (rank < 2) pending.push('Picked Up');
            if (rank < 3) pending.push('In Transit');
            if (rank < 7) pending.push('Out for Delivery');
            if (rank < 8) pending.push('Delivered');
                pending.forEach(function (title) {
                items.push({ state: 'pending', title: title, place: '', when: 'Pending', message: '' });
            });
        }

        if (items.length && isComplete) {
            items[items.length - 1].state = 'current';
        }

        return items;
    }

    function addDefinition(list, label, value) {
        var text = plain(value);
        if (!text) {
            return;
        }
        var line = document.createElement('div');
        line.className = 'ew-card__line';
        var term = document.createElement('dt');
        term.textContent = label;
        var description = document.createElement('dd');
        description.textContent = text;
        line.appendChild(term);
        line.appendChild(description);
        list.appendChild(line);
    }

    function renderResult(data, code) {
        var details = data.consignment_details || {};
        var delivery = data.delivery_status || {};
        var history = prepareHistory(data);
        var isPartial = delivery.is_partial === true || details.is_partial_delivery === true;
        var isFull = delivery.is_full === true || details.is_full_delivery === true;
        var deliveredInHistory = history.some(function (event) {
            return parseInt(event.status_id, 10) === 8;
        });
        var statusId = parseInt(data.current_status_id, 10) || (history.length ? parseInt(history[history.length - 1].status_id, 10) : 1);
        var statusName = plain(data.current_status_name) || (history.length ? plain(history[history.length - 1].status || history[history.length - 1].status_name) : '');

        if (isPartial) {
            statusId = 7;
            if (!statusName || statusName.toLowerCase().indexOf('partial') === -1) {
                statusName = 'Partially Delivered';
            }
        } else if (isFull || deliveredInHistory || statusId >= 8) {
            statusId = 8;
            if (!statusName || statusName.toLowerCase().indexOf('deliver') === -1) {
                statusName = 'Delivered';
            }
        }

        if (!statusName) {
            statusName = 'Status unavailable';
        }

        var latest = null;
        for (var i = history.length - 1; i >= 0; i--) {
            if (parseInt(history[i].status_id, 10) !== 1 || history[i].date) {
                latest = history[i];
                break;
            }
        }

        var currentLocation = placeName(details.current_location) || (latest ? eventLocation(latest) : '') || placeName(details.origin);
        var expected = formatExpectedDelivery(details);
        var booking = formatWhen(details.grn_date, details.booking_time);
        var lastUpdated = latest ? formatWhen(latest.date, latest.time) : '';
        var awb = plain(details.tracking_code) || code;

        var wrap = document.createElement('div');
        var intro = document.createElement('div');
        intro.textContent = 'Here is your latest shipment information.';
        wrap.appendChild(intro);

        var statusCard = document.createElement('section');
        statusCard.className = 'ew-card ew-card--status';
        var statusHead = document.createElement('div');
        statusHead.className = 'ew-card__status';
        var icon = document.createElement('span');
        icon.className = 'ew-card__status-icon';
        icon.innerHTML = '<i class="fas ' + statusIcon(statusId, statusName) + '" aria-hidden="true"></i>';
        var statusCopy = document.createElement('div');
        var kicker = document.createElement('span');
        kicker.className = 'ew-card__kicker';
        kicker.textContent = 'Current status';
        var strong = document.createElement('strong');
        strong.textContent = statusName;
        statusCopy.appendChild(kicker);
        statusCopy.appendChild(strong);
        statusHead.appendChild(icon);
        statusHead.appendChild(statusCopy);
        statusCard.appendChild(statusHead);

        var statusRows = document.createElement('dl');
        statusRows.className = 'ew-card__rows';
        addDefinition(statusRows, 'Tracking number', awb);
        addDefinition(statusRows, 'Current location', currentLocation);
        addDefinition(statusRows, 'Expected delivery', expected || 'To be updated');
        if (isPartial) {
            var delivered = delivery.delivered_packages != null ? delivery.delivered_packages : details.delivered_packages;
            var pending = delivery.pending_packages != null ? delivery.pending_packages : details.pending_packages;
            var total = delivery.total_packages != null ? delivery.total_packages : details.no_of_packages;
            if (delivered != null && total != null) {
                addDefinition(statusRows, 'Packages', delivered + ' of ' + total + ' delivered');
            }
            if (pending != null && pending !== '') {
                addDefinition(statusRows, 'Still pending', pending + ' package' + (Number(pending) === 1 ? '' : 's'));
            }
        }
        statusCard.appendChild(statusRows);
        if (latest && latest.details) {
            var statusMessage = document.createElement('div');
            statusMessage.className = 'ew-card__status-message';
            appendTimelineMessage(statusMessage, latest.details);
            statusCard.appendChild(statusMessage);
        }
        wrap.appendChild(statusCard);

        var detailCard = document.createElement('section');
        detailCard.className = 'ew-card';
        var origin = placeName(details.origin);
        var destination = placeName(details.destination);
        if (origin || destination) {
            var route = document.createElement('div');
            route.className = 'ew-card__route';
            route.appendChild(document.createTextNode(origin || 'Origin'));
            var arrow = document.createElement('i');
            arrow.className = 'fas fa-arrow-right';
            arrow.setAttribute('aria-hidden', 'true');
            route.appendChild(arrow);
            route.appendChild(document.createTextNode(destination || 'Destination'));
            detailCard.appendChild(route);
        }
        var meta = document.createElement('dl');
        meta.className = 'ew-card__meta';
        addDefinition(meta, 'Booking date', booking);
        addDefinition(meta, 'Expected delivery', expected || 'To be updated');
        addDefinition(meta, 'Last updated', lastUpdated);
        addDefinition(meta, 'Consignor', details.consignor);
        if (plain(details.consignee)) {
            addDefinition(meta, 'Consignee', details.consignee);
        }
        if (meta.childNodes.length || origin || destination) {
            detailCard.appendChild(meta);
            wrap.appendChild(detailCard);
        }

        var timelineCard = document.createElement('section');
        timelineCard.className = 'ew-card';
        var timelineTitle = document.createElement('h3');
        timelineTitle.className = 'ew-timeline__title';
        timelineTitle.textContent = 'Tracking timeline';
        timelineCard.appendChild(timelineTitle);

        var isComplete = statusId >= 8 && !isPartial;
        var timeline = buildTimeline(history, statusId, isComplete);
        if (!timeline.length) {
            var empty = document.createElement('p');
            empty.className = 'ew-chat__empty';
            empty.textContent = 'This consignment does not have any tracking movements yet.';
            timelineCard.appendChild(empty);
        } else {
            var list = document.createElement('ol');
            list.className = 'ew-timeline';
            timeline.forEach(function (item) {
                var li = document.createElement('li');
                li.className = 'ew-timeline__item is-' + item.state;
                var marker = document.createElement('span');
                marker.className = 'ew-timeline__marker';
                var body = document.createElement('div');
                var name = document.createElement('div');
                name.className = 'ew-timeline__name';
                name.textContent = item.title;
                var badge = document.createElement('span');
                badge.className = 'ew-timeline__badge';
                badge.textContent = item.state === 'current' ? 'Current' : (item.state === 'pending' ? 'Pending' : 'Done');
                name.appendChild(badge);
                body.appendChild(name);
                var when = document.createElement('div');
                when.className = 'ew-timeline__meta';
                when.textContent = item.when || (item.state === 'pending' ? 'Pending' : '');
                if (when.textContent) {
                    body.appendChild(when);
                }
                if (item.place) {
                    var place = document.createElement('div');
                    place.className = 'ew-timeline__meta';
                    place.textContent = item.place;
                    body.appendChild(place);
                }
                appendTimelineMessage(body, item.message);
                li.appendChild(marker);
                li.appendChild(body);
                list.appendChild(li);
            });
            timelineCard.appendChild(list);
        }
        wrap.appendChild(timelineCard);

        var link = document.createElement('a');
        link.className = 'ew-card__link';
        link.href = trackingPage + '?code=' + encodeURIComponent(awb);
        link.textContent = 'Open full tracking page';
        wrap.appendChild(link);

        addMessage('bot', wrap, true);

        state.trackingLookups = (state.trackingLookups || 0) + 1;
        addMessage('bot', buildTrackingFollowUp(statusId, isPartial, expected));
        state.step = 'after_track';
        addChoices([
            { label: 'Track Another Consignment', value: 'Track Another Consignment' },
            { label: "I'm Done", value: "I'm Done" }
        ]);
    }

    function shipmentFound(data) {
        if (!data) {
            return false;
        }
        var details = data.consignment_details || {};
        var history = data.tracking_history || [];
        return !!(plain(details.tracking_code) || plain(details.grn_no) || plain(details.grn_date) || history.length || plain(data.current_status_name));
    }

    function clearChoices() {
        var nodes = messages.querySelectorAll('.ew-chat__choices');
        Array.prototype.forEach.call(nodes, function (node) {
            node.parentNode.removeChild(node);
        });
    }

    function addChoices(options) {
        var row = document.createElement('div');
        row.className = 'ew-chat__choices';
        options.forEach(function (opt) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'ew-chat__choice';
            btn.textContent = opt.label;
            btn.setAttribute('data-ew-choice', opt.value);
            row.appendChild(btn);
        });
        messages.appendChild(row);
        scrollMessages();
    }

    function ask(step, prompt, choices, placeholder, maxLength) {
        state.step = step;
        if (prompt) {
            addMessage('bot', prompt);
        }
        if (choices && choices.length) {
            addChoices(choices);
        }
        input.placeholder = placeholder || 'Type your message';
        input.maxLength = maxLength || 500;
    }

    function menuChoices() {
        return [
            { label: 'Track the Consignment', value: 'Track the Consignment' },
            { label: 'Request for Quote', value: 'Request for Quote' },
            { label: 'Support', value: 'Support' }
        ];
    }

    function showMenu() {
        showServiceHome();
    }

    function finishWithMenu(message) {
        addMessage('bot', message);
        state.step = 'done';
        input.placeholder = 'Choose an option';
        input.maxLength = 40;
        addChoices([{ label: 'Main Menu', value: 'Main Menu' }]);
    }

    function newToken() {
        return ('c' + Date.now().toString(36) + Math.random().toString(36).slice(2, 12)).slice(0, 64);
    }

    function yesText(text) {
        return /^(yes|y|yeah|yep|ok|okay|same)$/i.test(text);
    }

    function noText(text) {
        return /^(no|n|nope)$/i.test(text);
    }

    function knownAnswer(text) {
        var value = text.toLowerCase();
        if (/\b(tracking number|12[-\s]?digit)\b/.test(value)) {
            return 'A tracking number is 12 digits. Choose Track a Consignment and enter that number to see the live status and timeline.';
        }
        if (/\b(how (do|can|to) i track|how tracking works|track a consignment|track my)\b/.test(value)) {
            return 'Choose Track a Consignment, then enter the 12-digit tracking number. I look it up and show the live status and timeline.';
        }
        if (/\b(quote|quotation)\b/.test(value) && /\b(how|start|request|get)\b/.test(value)) {
            return 'Choose Request a Quote. I ask for the quotation type and only the fields that type needs, then save a draft for our team. The customer email is sent when an admin approves it.';
        }
        return '';
    }

    function visitorLogMeta() {
        var clientId = state.visitor.client && state.visitor.client.client_id ? state.visitor.client.client_id : 0;
        return {
            visitor_name: state.visitor.name,
            visitor_mobile: state.visitor.mobile,
            customer_mode: state.visitor.customerMode || 'new',
            client_id: clientId
        };
    }

    function logQa(payload) {
        if (!logUrl) {
            return Promise.resolve();
        }
        var body = Object.assign({}, visitorLogMeta(), payload);
        return requestJson(logUrl, body).catch(function () {
            return null;
        });
    }

    async function requestJson(url, body) {
        var headers = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        };
        var options = {
            method: body ? 'POST' : 'GET',
            headers: headers,
            credentials: 'same-origin'
        };
        if (body) {
            headers['Content-Type'] = 'application/json';
            headers['X-CSRF-TOKEN'] = csrf;
            options.body = JSON.stringify(body);
        }
        var response = await fetch(url, options);
        var payload = null;
        try {
            payload = await response.json();
        } catch (error) {
            payload = null;
        }
        return { ok: response.ok, status: response.status, payload: payload };
    }

    function startTrack() {
        state.trackAuth.verified = false;
        state.trackAuth.mobile = '';
        ask('tracking', 'Please enter your 12-digit consignment tracking number.', null, '12-digit tracking number', 20);
    }

    function missTrack(message) {
        addMessage('bot', message);
        state.step = 'after_miss';
        input.placeholder = 'Choose an option';
        addChoices([
            { label: 'Try Again', value: 'Try Again' },
            { label: 'Main Menu', value: 'Main Menu' }
        ]);
    }

    async function track(code) {
        var gen = state.generation;
        state.loading = true;
        state.step = 'tracking_wait';
        syncSendButton();
        addMessage('bot', 'Let me check your shipment status.');
        showTyping();

        var controller = new AbortController();
        state.abortController = controller;
        var timer = window.setTimeout(function () {
            controller.abort();
        }, 35000);

        try {
            var response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ tracking_code: code }),
                credentials: 'same-origin',
                signal: controller.signal
            });

            var payload = null;
            try {
                payload = await response.json();
            } catch (error) {
                payload = null;
            }

            removeTyping();

            if (gen !== state.generation || (controller.signal.aborted && state.abortController !== controller)) {
                return;
            }

            if (!payload || typeof payload !== 'object') {
                missTrack('The tracking service returned an unexpected response. Please try again.');
                return;
            }

            if (response.status >= 500) {
                missTrack('The tracking service is unavailable right now. Please try again in a moment.');
                return;
            }

            if (!response.ok || payload.status !== 'success' || !shipmentFound(payload.data)) {
                missTrack('You\'ve entered a wrong tracking number. Please check it and try again.');
                return;
            }

            renderResult(payload.data, code);
        } catch (error) {
            removeTyping();
            if (gen !== state.generation) {
                return;
            }
            if (error && error.name === 'AbortError') {
                if (state.abortController === controller) {
                    missTrack('The tracking request timed out. Please try again.');
                }
            } else {
                missTrack('I couldn\'t reach the tracking service. Please check your connection and try again.');
            }
        } finally {
            window.clearTimeout(timer);
            if (state.abortController === controller && gen === state.generation) {
                state.abortController = null;
                state.loading = false;
                syncSendButton();
            }
        }
    }

    function blankQuote() {
        return {
            token: newToken(),
            type: '',
            party_name: '',
            attn_name: '',
            email: '',
            consignee: '',
            origin: null,
            destination: null,
            mode: null,
            days: '',
            freight: '',
            tempo: '',
            rows: [],
            cityField: ''
        };
    }

    function quoteTypeFrom(text) {
        var value = text.toLowerCase();
        if (value === 'door_to_door' || value === 'single' || value === 'single destination') {
            return 'door_to_door';
        }
        if (value === 'consignee_consignor_all_modes' || value === 'all modes') {
            return 'consignee_consignor_all_modes';
        }
        if (value === 'consignor_multi_destination' || value === 'multiple destinations' || value === 'multi destination') {
            return 'consignor_multi_destination';
        }
        return '';
    }

    async function startQuote() {
        var gen = state.generation;
        state.quote = blankQuote();
        state.loading = true;
        syncSendButton();
        addMessage('bot', 'One moment while I load the quotation options.');
        showTyping();
        try {
            var result = await requestJson(quoteOptionsUrl);
            removeTyping();
            if (gen !== state.generation) {
            return;
        }
            var modes = result.payload && result.payload.modes ? result.payload.modes : [];
            var days = result.payload && result.payload.delivery_days ? result.payload.delivery_days : [];
            if (!result.ok || !modes.length || !days.length) {
                addMessage('bot', 'I couldn\'t load the quotation options. Please try again.');
                state.step = 'menu';
                addChoices(menuChoices());
                return;
            }
            state.catalog = { modes: modes, days: days };
            ask('quote_type', 'Which quotation do you need?', [
                { label: 'Single destination', value: 'door_to_door' },
                { label: 'All modes', value: 'consignee_consignor_all_modes' },
                { label: 'Multiple destinations', value: 'consignor_multi_destination' }
            ], 'Quotation type', 40);
        } catch (error) {
            removeTyping();
            if (gen !== state.generation) {
                return;
            }
            addMessage('bot', 'I couldn\'t load the quotation options. Please try again.');
            state.step = 'menu';
            addChoices(menuChoices());
        } finally {
            if (gen === state.generation) {
                state.loading = false;
                syncSendButton();
            }
        }
    }

    function beginServiceQuestions() {
        if (state.quote.type === 'consignee_consignor_all_modes') {
            ask('quote_consignee', 'What is the consignee name?', null, 'Consignee name', 255);
            return;
        }
        askCity('origin');
    }

    function askCity(field) {
        state.quote.cityField = field;
        var label = field === 'origin' ? 'origin city' : 'destination city';
        ask('quote_city', 'Type the ' + label + '. Use at least 2 letters.', null, 'City name', 40);
    }

    function askMode() {
        state.step = 'quote_mode';
        addMessage('bot', 'Which mode of transport?');
        addChoices(state.catalog.modes.map(function (mode) {
            return { label: mode.name, value: 'mode:' + mode.id };
        }));
        input.placeholder = 'Mode of transport';
        input.maxLength = 80;
    }

    function askDays() {
        state.step = 'quote_days';
        addMessage('bot', 'How many delivery days?');
        addChoices(state.catalog.days.map(function (day) {
            return { label: day.label, value: 'day:' + day.code };
        }));
        input.placeholder = 'Delivery days';
        input.maxLength = 40;
    }

    function modeFrom(text) {
        var match = text.match(/^mode:(\d+)$/);
        var id = match ? match[1] : '';
        var found = null;
        state.catalog.modes.forEach(function (mode) {
            if ((id && String(mode.id) === id) || mode.name.toLowerCase() === text.toLowerCase()) {
                found = mode;
            }
        });
        return found;
    }

    function dayFrom(text) {
        var match = text.match(/^day:(.+)$/);
        var code = match ? match[1] : '';
        var found = '';
        state.catalog.days.forEach(function (day) {
            if (code === day.code || day.label.toLowerCase() === text.toLowerCase() || day.code === text) {
                found = day.code;
            }
        });
        return found;
    }

    function afterCity(city) {
        if (state.quote.cityField === 'origin') {
            state.quote.origin = city;
            askCity('destination');
            return;
        }
        state.quote.destination = city;
        if (state.quote.type === 'door_to_door') {
            ask('quote_consignee', 'What is the consignee name?', null, 'Consignee name', 255);
            return;
        }
        askMode();
    }

    function afterMode(mode) {
        state.quote.mode = mode;
        if (state.quote.type === 'door_to_door') {
            ask('quote_freight', 'What is the freight amount?', null, 'Freight amount', 20);
            return;
        }
        askDays();
    }

    function moneyValue(text, allowZero) {
        var value = String(text).replace(/,/g, '').trim();
        if (!/^\d+(\.\d{1,2})?$/.test(value)) {
            return '';
        }
        if (!allowZero && parseFloat(value) <= 0) {
            return '';
        }
        return value;
    }

    function rememberRow() {
        var quote = state.quote;
        if (quote.type === 'consignee_consignor_all_modes') {
            quote.rows.push({
                mode_id: quote.mode.id,
                delivery_days: quote.days,
                freight: quote.freight,
                tempo: quote.tempo
            });
            return;
        }
        quote.rows.push({
            origin_city_id: quote.origin.id,
            destination_city_id: quote.destination.id,
            mode_id: quote.mode.id,
            delivery_days: quote.days,
            freight: quote.freight,
            tempo: quote.tempo
        });
    }

    function rowsHaveCharge() {
        return state.quote.rows.some(function (row) {
            return (parseFloat(row.freight) || 0) + (parseFloat(row.tempo) || 0) > 0;
        });
    }

    function quoteBody() {
        var quote = state.quote;
        var body = {
            client_token: quote.token,
            quote_type: quote.type,
            party_name: quote.party_name,
            attn_name: quote.attn_name,
            party_email: quote.email,
            party_mobile: state.visitor.mobile,
            customer_mode: 'new',
            party_id: 0
        };
        if (state.visitor.customerMode === 'existing' && state.visitor.client && state.visitor.client.client_id) {
            body.customer_mode = 'existing';
            body.party_id = state.visitor.client.client_id;
            if (!body.party_name) {
                body.party_name = state.visitor.client.party_name || 'Existing client';
            }
        }
        if (quote.type === 'door_to_door') {
            body.origin_city_id = quote.origin.id;
            body.destination_city_id = quote.destination.id;
            body.destination_name = quote.consignee;
            body.mode_id = quote.mode.id;
            body.freight = quote.freight;
        } else if (quote.type === 'consignee_consignor_all_modes') {
            body.destination_name = quote.consignee;
            body.rows = quote.rows;
        } else {
            body.rows = quote.rows;
        }
        return body;
    }

    async function submitQuote() {
        var gen = state.generation;
        state.loading = true;
        state.step = 'quote_wait';
        syncSendButton();
        addMessage('bot', 'Saving your quote request.');
        showTyping();
        try {
            var result = await requestJson(quoteUrl, quoteBody());
            removeTyping();
            if (gen !== state.generation) {
                return;
            }
            if (result.ok && result.payload && result.payload.status === 'success') {
                state.quote = null;
                finishWithMenu('Thanks, ' + state.visitor.name + '. We\'ve received your quote request. Our team will follow up with you.');
                return;
            }
            addMessage('bot', 'I couldn\'t save the quote request. Please try again.');
            state.step = 'quote_failed';
            addChoices([
                { label: 'Try Again', value: 'Try Again' },
                { label: 'Main Menu', value: 'Main Menu' }
            ]);
        } catch (error) {
            removeTyping();
            if (gen !== state.generation) {
                return;
            }
            addMessage('bot', 'I couldn\'t save the quote request. Please try again.');
            state.step = 'quote_failed';
            addChoices([
                { label: 'Try Again', value: 'Try Again' },
                { label: 'Main Menu', value: 'Main Menu' }
            ]);
        } finally {
            if (gen === state.generation) {
                state.loading = false;
                syncSendButton();
            }
        }
    }

    function startQuestion() {
        state.pendingQuestion = '';
        state.enquiryToken = '';
        ask('question', 'What would you like to ask?', null, 'Your question', 5000);
    }

    async function submitEnquiry() {
        var gen = state.generation;
        state.loading = true;
        state.step = 'enquiry_wait';
        syncSendButton();
        addMessage('bot', 'Sending your question to our support team.');
        showTyping();
        try {
            var clientId = state.visitor.client && state.visitor.client.client_id ? state.visitor.client.client_id : 0;
            var result = await requestJson(enquiryUrl, {
                client_token: state.enquiryToken,
                name: state.visitor.name,
                mobile: state.visitor.mobile,
                question: state.pendingQuestion,
                customer_mode: state.visitor.customerMode || 'new',
                client_id: clientId
            });
            removeTyping();
            if (gen !== state.generation) {
                return;
            }
            if (result.ok && result.payload && result.payload.status === 'success') {
                finishWithMenu('Thanks, ' + state.visitor.name + '. Your question has been sent to our support team.');
                return;
            }
            addMessage('bot', 'Your question could not be sent. Please try again.');
            state.step = 'enquiry_failed';
            addChoices([
                { label: 'Try Again', value: 'Try Again' },
                { label: 'Main Menu', value: 'Main Menu' }
            ]);
        } catch (error) {
            removeTyping();
            if (gen !== state.generation) {
                return;
            }
            addMessage('bot', 'Your question could not be sent. Please try again.');
            state.step = 'enquiry_failed';
            addChoices([
                { label: 'Try Again', value: 'Try Again' },
                { label: 'Main Menu', value: 'Main Menu' }
            ]);
        } finally {
            if (gen === state.generation) {
                state.loading = false;
                syncSendButton();
            }
        }
    }

    function answerQuestion(text) {
        state.pendingQuestion = text;
        state.enquiryToken = newToken();
        var answer = knownAnswer(text);
        if (answer) {
            addMessage('bot', answer);
            logQa({
                session_token: state.enquiryToken,
                question: text,
                answer: answer,
                channel: 'auto'
            });
            ask('question_follow', 'Did that answer your question, ' + state.visitor.name + '?', [
                { label: 'Yes', value: 'yes' },
                { label: 'No', value: 'no' }
            ], 'Yes or no', 5000);
            return;
        }
        logQa({
            session_token: state.enquiryToken,
            question: text,
            answer: '',
            channel: 'support'
        });
        submitEnquiry();
    }

    function validEmail(value) {
        return value.length <= 120 && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    }

    async function searchCity(query) {
        if (query.length < 2) {
            addMessage('bot', 'Please type at least 2 letters of the city name.');
            return;
        }
        var gen = state.generation;
        state.loading = true;
        syncSendButton();
        showTyping();
        try {
            var joiner = quoteOptionsUrl.indexOf('?') === -1 ? '?' : '&';
            var result = await requestJson(quoteOptionsUrl + joiner + 'q=' + encodeURIComponent(query));
            removeTyping();
            if (gen !== state.generation) {
                return;
            }
            var cities = result.payload && result.payload.cities ? result.payload.cities : [];
            if (!result.ok || !cities.length) {
                addMessage('bot', 'I couldn\'t find that city. Please try another spelling.');
                return;
            }
            addMessage('bot', 'Select a city.');
            addChoices(cities.map(function (city) {
                return { label: city.name, value: 'city:' + city.id };
            }));
        } catch (error) {
            removeTyping();
            if (gen !== state.generation) {
                return;
            }
            addMessage('bot', 'I couldn\'t search cities just now. Please try the name again.');
        } finally {
            if (gen === state.generation) {
                state.loading = false;
                syncSendButton();
            }
        }
    }

    function nextRow() {
        if (state.quote.type === 'consignee_consignor_all_modes') {
            askMode();
            return;
        }
        askCity('origin');
    }

    async function handleMessage(raw, displayLabel) {
        var text = String(raw || '').trim();
        if (!text || state.loading) {
            return;
        }

        clearChoices();
        addMessage('user', displayLabel || text);
        input.value = '';
        syncSendButton();

        var key = text.toLowerCase();
        if (key === 'main menu') {
            state.quote = null;
            messages.querySelectorAll('[data-ew-quote-form]').forEach(function (node) {
                var row = node.closest('.ew-chat__row');
                if (row) {
                    row.remove();
                }
            });
            showMenu();
            return;
        }
        if (key === 'support') {
            openSupport();
            return;
        }
        if (key === 'try again' && (state.step === 'after_miss' || state.step === 'tracking')) {
            startTrack();
            return;
        }
        if (key === 'try again' && state.step === 'quote_failed') {
            submitQuote();
            return;
        }
        if (key === 'try again' && state.step === 'enquiry_failed') {
            submitEnquiry();
            return;
        }
        if (key === 'track another consignment' && (state.step === 'after_track' || state.step === 'done')) {
            startTrack();
            return;
        }
        if ((key === "i'm done" || key === 'im done' || key === 'done') && state.step === 'after_track') {
            signOffFromTracking();
            return;
        }

        if (state.step === 'name') {
            if (/^\d+$/.test(text)) {
                addMessage('bot', 'A name can\'t be only numbers. Please enter your name.');
                return;
            }
            if (text.length > 150) {
                addMessage('bot', 'Please keep your name to 150 characters.');
                return;
            }
            state.visitor.name = text;
            ask('mobile', 'Please enter your 10-digit mobile number.', null, '10-digit mobile number', 16);
            return;
        }

        if (state.step === 'mobile') {
            var mobile = text.replace(/[\s-]/g, '');
            if (!/^\d{10}$/.test(mobile)) {
                addMessage('bot', 'Please enter a 10-digit mobile number.');
                return;
            }
            state.visitor.mobile = mobile;
            ask('customer_type', 'Are you a new or existing customer?', customerTypeChoices(), 'Choose customer type', 40);
            return;
        }

        if (state.step === 'customer_type') {
            var customerType = customerTypeFrom(text);
            if (!customerType) {
                addMessage('bot', 'Please choose New client or Existing client.');
                addChoices(customerTypeChoices());
                return;
            }
            if (customerType === 'new') {
                beginNewClient();
                return;
            }
            state.visitor.customerMode = 'existing';
            lookupExistingClient();
            return;
        }

        if (state.step === 'customer_not_found') {
            if (customerTypeFrom(text) === 'new' || key === 'new client (not in system)') {
                beginNewClient();
                return;
            }
            if (key === 'ask a question' || key === 'question') {
                beginNewClient();
                startQuestion();
                return;
            }
            addMessage('bot', 'Please choose New client (not in system) or Ask a Question.');
            addChoices([
                { label: 'New client (not in system)', value: 'new' },
                { label: 'Ask a Question', value: 'Ask a Question' }
            ]);
            return;
        }

        if (state.step === 'home' || state.step === 'menu' || state.step === 'done') {
            if (key === 'track the consignment' || key === 'track a consignment' || key === 'track') {
                startTrack();
                return;
            }
            if (key === 'request for quote' || key === 'request a quote' || key === 'quote') {
                startQuoteRequestFlow(state.quoteRequestPrefill);
                return;
            }
            if (key === 'support' || key === 'ask a question' || key === 'question') {
                openSupport();
                return;
            }
            addMessage('bot', 'Please choose Track the Consignment, Request for Quote, or Support.');
            addServiceCards();
            state.step = 'home';
            return;
        }

        if (state.step === 'quote_request_form') {
            addMessage('bot', 'Please complete the form above or choose Back / Main Menu.');
            return;
        }

        if (state.step === 'tracking') {
            var compact = text.replace(/[\s-]/g, '');
            if (!/^\d{12}$/.test(compact)) {
                addMessage('bot', 'You\'ve entered a wrong tracking number. It must be 12 digits.');
                return;
            }
            track(compact);
            return;
        }

        if (state.step === 'signoff_done') {
            addMessage('bot', 'You can close the chat window anytime. Tap the trash icon to start a new conversation.');
            return;
        }

        if (state.step === 'after_track' || state.step === 'after_miss' || state.step === 'quote_failed' || state.step === 'enquiry_failed') {
            addMessage('bot', 'Please choose Track Another Consignment or I\'m Done, or clear the chat to start over.');
            return;
        }

        if (state.step === 'question') {
            if (text.length > 5000) {
                addMessage('bot', 'Please keep your question to 5000 characters.');
                return;
            }
            answerQuestion(text);
            return;
        }

        if (state.step === 'question_follow') {
            if (yesText(text)) {
                logQa({
                    session_token: state.enquiryToken,
                    follow_up: 'yes'
                });
                showMenu();
                return;
            }
            if (noText(text)) {
                logQa({
                    session_token: state.enquiryToken,
                    follow_up: 'no'
                });
                submitEnquiry();
                return;
            }
            if (text.length > 5000) {
                addMessage('bot', 'Please keep your question to 5000 characters.');
                return;
            }
            answerQuestion(text);
            return;
        }

        if (!state.quote) {
            showMenu();
            return;
        }

        if (state.step === 'quote_type') {
            var quoteType = quoteTypeFrom(text);
            if (!quoteType) {
                addMessage('bot', 'Please choose Single destination, All modes, or Multiple destinations.');
                addChoices([
                    { label: 'Single destination', value: 'door_to_door' },
                    { label: 'All modes', value: 'consignee_consignor_all_modes' },
                    { label: 'Multiple destinations', value: 'consignor_multi_destination' }
                ]);
                return;
            }
            state.quote.type = quoteType;
            afterQuoteTypeSelected();
            return;
        }

        if (state.step === 'quote_company') {
            if (text.length > 255) {
                addMessage('bot', 'Please keep the company or customer name to 255 characters.');
                return;
            }
            state.quote.party_name = text;
            ask('quote_attn', 'Kind Attn. is ' + state.visitor.name + '. Type a different name, or send Yes to keep this one.', null, 'Kind Attn.', 150);
            return;
        }

        if (state.step === 'quote_attn') {
            var defaultAttn = state.visitor.client && state.visitor.client.contact_person
                ? state.visitor.client.contact_person
                : state.visitor.name;
            var attn = yesText(text) ? defaultAttn : text;
            if (/^\d+$/.test(attn) || attn.length > 150) {
                addMessage('bot', 'Kind Attn. needs a name of up to 150 characters, and it can\'t be only numbers.');
                return;
            }
            state.quote.attn_name = attn;
            if (state.visitor.client && state.visitor.client.email) {
                ask('quote_email', 'We have ' + state.visitor.client.email + ' on file. Send Yes to use it, or type another email.', null, 'Email address', 120);
            } else {
                ask('quote_email', 'What email should we use for this quotation?', null, 'Email address', 120);
            }
            return;
        }

        if (state.step === 'quote_email') {
            var email = yesText(text) && state.visitor.client && state.visitor.client.email
                ? state.visitor.client.email
                : text;
            if (!validEmail(email)) {
                addMessage('bot', 'That email doesn\'t look valid. Please enter it again.');
                return;
            }
            state.quote.email = email;
            beginServiceQuestions();
            return;
        }

        if (state.step === 'quote_consignee') {
            if (text.length > 255) {
                addMessage('bot', 'Please keep the consignee name to 255 characters.');
                return;
            }
            state.quote.consignee = text;
            askMode();
            return;
        }

        if (state.step === 'quote_city') {
            var cityMatch = text.match(/^city:(\d+)$/);
            if (cityMatch) {
                var cityLabel = displayLabel || text;
                afterCity({ id: parseInt(cityMatch[1], 10), name: cityLabel });
                return;
            }
            searchCity(text);
            return;
        }

        if (state.step === 'quote_mode') {
            var mode = modeFrom(text);
            if (!mode) {
                addMessage('bot', 'Please choose a mode of transport.');
                askMode();
                return;
            }
            afterMode(mode);
            return;
        }

        if (state.step === 'quote_days') {
            var day = dayFrom(text);
            if (!day) {
                addMessage('bot', 'Please choose the delivery days.');
                askDays();
                return;
            }
            state.quote.days = day;
            ask('quote_freight', 'What is the freight amount for this row?', null, 'Freight amount', 20);
            return;
        }

        if (state.step === 'quote_freight') {
            var freight = moneyValue(text, state.quote.type !== 'door_to_door');
            if (!freight) {
                addMessage('bot', state.quote.type === 'door_to_door'
                    ? 'Enter a freight amount greater than zero.'
                    : 'Enter the freight amount. Use 0 if there is none.');
                return;
            }
            state.quote.freight = freight;
            if (state.quote.type === 'door_to_door') {
                submitQuote();
                return;
            }
            ask('quote_tempo', 'What are the pickup and delivery charges? Enter 0 if none.', null, 'Pickup and delivery', 20);
            return;
        }

        if (state.step === 'quote_tempo') {
            var tempo = moneyValue(text, true);
            if (!tempo) {
                addMessage('bot', 'Enter the pickup and delivery charges. Use 0 if none.');
                return;
            }
            state.quote.tempo = tempo;
            rememberRow();
            ask('quote_more', 'Add another row?', [
                { label: 'Yes', value: 'yes' },
                { label: 'No', value: 'no' }
            ], 'Yes or no', 10);
            return;
        }

        if (state.step === 'quote_more') {
            if (yesText(text)) {
                nextRow();
                return;
            }
            if (!noText(text)) {
                addMessage('bot', 'Please choose Yes or No.');
                addChoices([
                    { label: 'Yes', value: 'yes' },
                    { label: 'No', value: 'no' }
                ]);
                return;
            }
            if (state.quote.type === 'consignee_consignor_all_modes' && !rowsHaveCharge()) {
                addMessage('bot', 'Enter freight charges for at least one mode of transport.');
                nextRow();
                return;
            }
            submitQuote();
        }
    }

    toggleButton.addEventListener('click', function () {
        setOpen(!state.open);
    });

    root.querySelector('[data-ew-chat-close]').addEventListener('click', function () {
        setOpen(false);
        toggleButton.focus();
    });

    root.querySelector('[data-ew-chat-clear]').addEventListener('click', function () {
        resetConversation();
        input.focus();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && state.open) {
            setOpen(false);
            toggleButton.focus();
        }
    });

    document.addEventListener('click', function (event) {
        if (!state.open) {
            return;
        }
        var target = event.target;
        if (target && typeof target.closest === 'function' && target.closest('[data-ew-quote-form]')) {
            return;
        }
        if (target && root.contains(target)) {
            return;
        }
        setOpen(false);
    });

    input.addEventListener('input', syncSendButton);

    messages.addEventListener('click', function (event) {
        var btn = event.target.closest('[data-ew-choice]');
        if (!btn || state.loading) {
            return;
        }
        event.preventDefault();
        event.stopPropagation();
        var displayLabel = btn.getAttribute('data-ew-label') || btn.getAttribute('data-ew-choice') || btn.textContent;
        handleMessage(btn.getAttribute('data-ew-choice'), displayLabel);
    });

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        handleMessage(input.value);
    });

    function ensureChatReadyForQuote(prefill) {
        if (!state.visitor.name) {
            state.visitor.name = 'Guest';
        }
        if (!state.visitor.mobile) {
            state.visitor.mobile = '';
        }
        setOpen(true);
        clearChoices();
        return mergeQuotePrefill(prefill);
    }

    window.ewChatOpen = function () {
        setOpen(true);
    };

    window.ewOpenQuoteRequest = function (prefill) {
        prefill = ensureChatReadyForQuote(prefill);
        messages.querySelectorAll('[data-ew-quote-form]').forEach(function (node) {
            var row = node.closest('.ew-chat__row');
            if (row) {
                row.remove();
            }
        });
        startQuoteRequestFlow(prefill);
    };

    function mountHelpMeChoose() {
        if (!vehiclesSuggestUrl) {
            addMessage('bot', 'Vehicle suggestions are unavailable right now. Browse the road catalog instead.');
            return;
        }
        setOpen(true);
        clearChoices();
        addMessage('bot', 'Tell us about your shipment. We will suggest vehicle types that fit your load (based on weight and dimensions).');
        state.step = 'help_choose_form';
        if (window.ewChatHelpChoose && window.ewChatHelpChoose.mount) {
            window.ewChatHelpChoose.mount({
                messages: messages,
                scrollMessages: scrollMessages,
                addMessage: addMessage,
                vehiclesSuggestUrl: vehiclesSuggestUrl,
                csrf: csrf,
                requestJson: requestJson,
                setLoading: function (next) {
                    state.loading = next;
                    syncSendButton();
                },
                onSelectVehicle: function (vehicle, shipment) {
                    var draft = window.ewVehicleCatalog && window.ewVehicleCatalog.readDraft
                        ? window.ewVehicleCatalog.readDraft() : {};
                    var prefill = Object.assign({}, draft, shipment, {
                        vehicle_type_code: vehicle.type_code,
                        vehicle_type_name: vehicle.type_name,
                        transport_kind: 'road',
                        mode_id: draft.mode_id || 0,
                        mode_label: draft.mode_label || 'Road Transport',
                        weight: shipment.weight_kg || shipment.weight || 0,
                        resumeShipment: true
                    });
                    if (window.ewVehicleCatalog && window.ewVehicleCatalog.writeDraft) {
                        window.ewVehicleCatalog.writeDraft(prefill);
                    }
                    startQuoteRequestFlow(prefill);
                }
            });
        }
    }

    window.ewChatStartHelpMeChoose = mountHelpMeChoose;

    document.addEventListener('ew:open-quote-request', function (event) {
        window.ewOpenQuoteRequest((event && event.detail) || {});
    });
    document.addEventListener('ew:start-help-choose', mountHelpMeChoose);
    document.addEventListener('ew:chat-open', function () {
        setOpen(true);
    });

    resetConversation();
})();
