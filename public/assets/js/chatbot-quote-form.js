(function () {
    function validGst(value) {
        return /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/.test(String(value || '').toUpperCase());
    }

    window.ewChatQuoteForm = {
        mount: function (ctx) {
            var wrap = document.createElement('div');
            wrap.className = 'ew-chat__form-panel';
            wrap.setAttribute('data-ew-quote-form', '1');

            var fields = [
                { id: 'email', label: 'Email ID', type: 'email', max: 120 },
                { id: 'contact_mobile', label: 'Contact Number', type: 'tel', max: 10 },
                { id: 'gst_no', label: 'GST Number (optional)', type: 'text', max: 15 },
                { id: 'company_name', label: 'Company Name (optional)', type: 'text', max: 255 },
                { id: 'origin_text', label: 'Origin', type: 'text', max: 255, city: true, key: 'origin' },
                { id: 'destination_text', label: 'Destination', type: 'text', max: 255, city: true, key: 'destination' },
                { id: 'weight', label: 'Weight (kg)', type: 'number', max: 12 },
            ];

            fields.forEach(function (f) {
                var block = document.createElement('div');
                block.className = 'ew-chat__field';
                var label = document.createElement('label');
                label.textContent = f.label;
                label.setAttribute('for', 'ewqf_' + f.id);
                var input = document.createElement('input');
                input.id = 'ewqf_' + f.id;
                input.type = f.type;
                input.maxLength = f.max;
                if (f.type === 'number') {
                    input.step = '0.001';
                    input.min = '0';
                }
                if (f.city) {
                    input.setAttribute('data-city-key', f.key);
                    input.setAttribute('list', 'ewqf_city_' + f.key);
                    var dl = document.createElement('datalist');
                    dl.id = 'ewqf_city_' + f.key;
                    block.appendChild(dl);
                }
                var err = document.createElement('div');
                err.className = 'ew-chat__field-error';
                err.hidden = true;
                block.appendChild(label);
                block.appendChild(input);
                block.appendChild(err);
                wrap.appendChild(block);
            });

            var typeField = document.createElement('div');
            typeField.className = 'ew-chat__field';
            typeField.innerHTML = '<label for="ewqf_transhipment_type">Type of Transhipment</label>' +
                '<select id="ewqf_transhipment_type"><option value="single_location">Single Location</option>' +
                '<option value="multiple_location">Multiple Location</option></select>';
            wrap.appendChild(typeField);

            var extraWrap = document.createElement('div');
            extraWrap.className = 'ew-chat__field ew-chat__field--extras';
            extraWrap.hidden = true;
            extraWrap.innerHTML = '<label>Additional destinations</label>' +
                '<p class="ew-chat__field-hint">Use Destination for the first stop, then add more cities below (pick from suggestions).</p>' +
                '<div data-ew-extra-locations></div>' +
                '<div class="ew-chat__field-error" data-ew-extra-error hidden></div>' +
                '<button type="button" class="ew-chat__btn ew-chat__btn--ghost" data-ew-add-location>Add Location</button>';
            wrap.appendChild(extraWrap);

            var modeField = document.createElement('div');
            modeField.className = 'ew-chat__field';
            modeField.innerHTML = '<label for="ewqf_mode">Mode of Transport</label><select id="ewqf_mode"></select>';
            wrap.appendChild(modeField);

            var actions = document.createElement('div');
            actions.className = 'ew-chat__form-actions';
            actions.innerHTML = '<button type="button" class="ew-chat__btn ew-chat__btn--primary" data-ew-send-quote>Send Request</button>' +
                '<button type="button" class="ew-chat__btn ew-chat__btn--ghost" data-ew-quote-back>Back</button>';
            wrap.appendChild(actions);

            var row = document.createElement('div');
            row.className = 'ew-chat__row ew-chat__row--bot';
            var bubble = document.createElement('div');
            bubble.className = 'ew-chat__bubble ew-chat__bubble--rich';
            bubble.appendChild(wrap);
            row.appendChild(bubble);
            ctx.messages.appendChild(row);
            ctx.scrollMessages();

            wrap.addEventListener('click', function (event) {
                if (event.target.closest('button')) {
                    event.stopPropagation();
                }
            });

            var cityMap = { origin: { id: 0, text: '' }, destination: { id: 0, text: '' } };
            var modeSelect = wrap.querySelector('#ewqf_mode');
            (ctx.catalog.modes || []).forEach(function (mode) {
                var opt = document.createElement('option');
                opt.value = String(mode.id);
                opt.textContent = mode.name;
                modeSelect.appendChild(opt);
            });

            function bindCityInput(input) {
                var key = input.getAttribute('data-city-key');
                var debounce;
                input.addEventListener('input', function () {
                    cityMap[key] = { id: 0, text: input.value.trim() };
                    window.clearTimeout(debounce);
                    var q = input.value.trim();
                    if (q.length < 2) {
                        return;
                    }
                    debounce = window.setTimeout(function () {
                        var joiner = ctx.quoteOptionsUrl.indexOf('?') === -1 ? '?' : '&';
                        ctx.requestJson(ctx.quoteOptionsUrl + joiner + 'q=' + encodeURIComponent(q)).then(function (res) {
                            var list = wrap.querySelector('#ewqf_city_' + key);
                            if (!list) {
                                return;
                            }
                            list.textContent = '';
                            var cities = res.payload && res.payload.cities ? res.payload.cities : [];
                            cities.forEach(function (city) {
                                var opt = document.createElement('option');
                                opt.value = city.name;
                                opt.setAttribute('data-id', city.id);
                                list.appendChild(opt);
                            });
                        });
                    }, 280);
                });
                input.addEventListener('change', function () {
                    var list = wrap.querySelector('#ewqf_city_' + key);
                    var match = list ? Array.prototype.find.call(list.options, function (opt) {
                        return opt.value === input.value;
                    }) : null;
                    cityMap[key] = {
                        id: match ? parseInt(match.getAttribute('data-id'), 10) : 0,
                        text: input.value.trim()
                    };
                });
            }

            wrap.querySelectorAll('[data-city-key]').forEach(bindCityInput);

            var extraLocations = [];
            var extraBox = wrap.querySelector('[data-ew-extra-locations]');
            var extraError = wrap.querySelector('[data-ew-extra-error]');

            function resolveExtraCity(input, index) {
                var list = wrap.querySelector('#ewqf_extra_city_' + index);
                var match = list ? Array.prototype.find.call(list.options, function (opt) {
                    return opt.value === input.value;
                }) : null;
                extraLocations[index] = {
                    city_id: match ? parseInt(match.getAttribute('data-id'), 10) : 0,
                    label: input.value.trim()
                };
            }

            function bindExtraCityInput(input, index) {
                var debounce;
                input.addEventListener('input', function () {
                    extraLocations[index] = { city_id: 0, label: input.value.trim() };
                    window.clearTimeout(debounce);
                    var q = input.value.trim();
                    if (q.length < 2) {
                        return;
                    }
                    debounce = window.setTimeout(function () {
                        var joiner = ctx.quoteOptionsUrl.indexOf('?') === -1 ? '?' : '&';
                        ctx.requestJson(ctx.quoteOptionsUrl + joiner + 'q=' + encodeURIComponent(q)).then(function (res) {
                            var list = wrap.querySelector('#ewqf_extra_city_' + index);
                            if (!list) {
                                return;
                            }
                            list.textContent = '';
                            var cities = res.payload && res.payload.cities ? res.payload.cities : [];
                            cities.forEach(function (city) {
                                var opt = document.createElement('option');
                                opt.value = city.name;
                                opt.setAttribute('data-id', city.id);
                                list.appendChild(opt);
                            });
                        });
                    }, 280);
                });
                input.addEventListener('change', function () {
                    resolveExtraCity(input, index);
                });
            }

            function renderExtra() {
                extraBox.textContent = '';
                extraLocations.forEach(function (loc, index) {
                    var line = document.createElement('div');
                    line.className = 'ew-chat__extra-loc-row';

                    var row = document.createElement('div');
                    row.className = 'ew-chat__extra-loc-row__main';

                    var input = document.createElement('input');
                    input.type = 'text';
                    input.className = 'ewqf-extra';
                    input.maxLength = 255;
                    input.placeholder = 'City name';
                    input.value = loc.label;
                    input.setAttribute('data-index', String(index));
                    input.setAttribute('list', 'ewqf_extra_city_' + index);
                    input.setAttribute('aria-label', 'Additional destination ' + (index + 1));

                    var removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'ew-chat__btn ew-chat__btn--icon';
                    removeBtn.setAttribute('data-remove-index', String(index));
                    removeBtn.setAttribute('aria-label', 'Remove destination ' + (index + 1));
                    removeBtn.title = 'Remove';
                    removeBtn.innerHTML = '<i class="fas fa-times" aria-hidden="true"></i>';

                    var dl = document.createElement('datalist');
                    dl.id = 'ewqf_extra_city_' + index;

                    var err = document.createElement('div');
                    err.className = 'ew-chat__field-error';
                    err.hidden = true;
                    err.setAttribute('data-extra-row-error', String(index));

                    row.appendChild(input);
                    row.appendChild(removeBtn);
                    line.appendChild(row);
                    line.appendChild(dl);
                    line.appendChild(err);
                    extraBox.appendChild(line);

                    bindExtraCityInput(input, index);
                });
            }

            function showExtraError(message) {
                if (!extraError) {
                    return;
                }
                extraError.textContent = message || '';
                extraError.hidden = !message;
            }

            function clearExtraRowErrors() {
                showExtraError('');
                extraBox.querySelectorAll('[data-extra-row-error]').forEach(function (el) {
                    el.textContent = '';
                    el.hidden = true;
                });
            }

            wrap.querySelector('#ewqf_transhipment_type').addEventListener('change', function (event) {
                var isMulti = event.target.value === 'multiple_location';
                extraWrap.hidden = !isMulti;
                clearExtraRowErrors();
                if (isMulti) {
                    if (extraLocations.length === 0) {
                        extraLocations.push({ city_id: 0, label: '' });
                    }
                    renderExtra();
                } else {
                    extraLocations = [];
                    renderExtra();
                }
            });

            wrap.querySelector('[data-ew-add-location]').addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();
                extraLocations.push({ city_id: 0, label: '' });
                renderExtra();
            });

            extraBox.addEventListener('click', function (event) {
                var btn = event.target.closest('[data-remove-index]');
                if (!btn) {
                    return;
                }
                event.preventDefault();
                event.stopPropagation();
                var idx = parseInt(btn.getAttribute('data-remove-index'), 10);
                if (isNaN(idx)) {
                    return;
                }
                extraLocations.splice(idx, 1);
                renderExtra();
            });

            function syncExtraLocationsFromDom() {
                extraBox.querySelectorAll('.ewqf-extra').forEach(function (input) {
                    var idx = parseInt(input.getAttribute('data-index'), 10);
                    resolveExtraCity(input, idx);
                });
            }

            function showError(id, message) {
                var input = wrap.querySelector('#ewqf_' + id);
                if (!input || !input.parentElement) {
                    return;
                }
                var err = input.parentElement.querySelector('.ew-chat__field-error');
                if (!err) {
                    return;
                }
                err.textContent = message;
                err.hidden = !message;
            }

            wrap.querySelector('[data-ew-quote-back]').addEventListener('click', function () {
                row.remove();
                ctx.showServiceHome();
            });

            wrap.querySelector('[data-ew-send-quote]').addEventListener('click', function () {
                syncExtraLocationsFromDom();

                var transhipmentType = wrap.querySelector('#ewqf_transhipment_type').value;
                var locations = [];
                if (transhipmentType === 'multiple_location') {
                    locations = extraLocations.filter(function (loc) {
                        return loc.label !== '' || loc.city_id > 0;
                    });
                }

                var data = {
                    email: wrap.querySelector('#ewqf_email').value.trim(),
                    contact_mobile: wrap.querySelector('#ewqf_contact_mobile').value.replace(/\D/g, ''),
                    gst_no: wrap.querySelector('#ewqf_gst_no').value.trim().toUpperCase(),
                    company_name: wrap.querySelector('#ewqf_company_name').value.trim(),
                    origin_text: cityMap.origin.text,
                    origin_city_id: cityMap.origin.id,
                    destination_text: cityMap.destination.text,
                    destination_city_id: cityMap.destination.id,
                    transhipment_type: transhipmentType,
                    mode_id: parseInt(modeSelect.value, 10) || 0,
                    mode_label: modeSelect.options[modeSelect.selectedIndex] ? modeSelect.options[modeSelect.selectedIndex].textContent : '',
                    weight: parseFloat(wrap.querySelector('#ewqf_weight').value || '0'),
                    locations: locations
                };

                var ok = true;
                ['email', 'contact_mobile', 'gst_no', 'company_name', 'origin_text', 'destination_text', 'weight'].forEach(function (id) {
                    showError(id, '');
                });
                clearExtraRowErrors();

                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.email)) {
                    showError('email', 'Valid email required.');
                    ok = false;
                }
                if (!/^\d{10}$/.test(data.contact_mobile)) {
                    showError('contact_mobile', 'Valid 10-digit mobile required.');
                    ok = false;
                }
                if (data.gst_no && !validGst(data.gst_no)) {
                    showError('gst_no', 'Enter a valid 15-character GST number.');
                    ok = false;
                }
                if (!data.origin_text || data.origin_city_id <= 0) {
                    showError('origin_text', 'Select origin from suggestions.');
                    ok = false;
                }
                if (!data.destination_text || data.destination_city_id <= 0) {
                    showError('destination_text', 'Select destination from suggestions.');
                    ok = false;
                }
                if (!data.mode_id) {
                    ok = false;
                    ctx.addMessage('bot', 'Select a mode of transport.');
                }
                if (!(data.weight > 0)) {
                    showError('weight', 'Must be greater than zero.');
                    ok = false;
                }

                if (data.transhipment_type === 'multiple_location') {
                    if (data.locations.length < 1) {
                        showExtraError('Add at least one additional destination and select it from suggestions.');
                        ok = false;
                    } else {
                        var rowInvalid = false;
                        extraBox.querySelectorAll('.ewqf-extra').forEach(function (input) {
                            var idx = parseInt(input.getAttribute('data-index'), 10);
                            var loc = extraLocations[idx];
                            var errEl = extraBox.querySelector('[data-extra-row-error="' + idx + '"]');
                            if (!loc || !loc.label) {
                                if (errEl) {
                                    errEl.textContent = 'Enter a city name.';
                                    errEl.hidden = false;
                                }
                                rowInvalid = true;
                                return;
                            }
                            if (loc.city_id <= 0) {
                                if (errEl) {
                                    errEl.textContent = 'Select this location from suggestions.';
                                    errEl.hidden = false;
                                }
                                rowInvalid = true;
                            }
                        });
                        if (rowInvalid) {
                            ok = false;
                        }
                        data.locations = extraLocations.filter(function (loc) {
                            return loc.city_id > 0 && loc.label;
                        });
                        if (ok && data.locations.length < 1) {
                            showExtraError('Add at least one additional destination and select it from suggestions.');
                            ok = false;
                        }
                    }
                } else {
                    data.locations = [];
                }

                if (!ok) {
                    return;
                }

                var token = ctx.newToken();
                ctx.setLoading(true);
                ctx.requestJson(ctx.quoteRequestUrl, Object.assign({ client_token: token }, data)).then(function (res) {
                    ctx.setLoading(false);
                    if (res.ok && res.payload && res.payload.status === 'success') {
                        row.remove();
                        var refNo = (res.payload.request_no || '').trim();
                        var signOff = 'Thank you for choosing EliteWave360!\n\n'
                            + 'We have received your quote request. Our logistics team will review your shipment details and get in touch with you shortly.\n\n';
                        if (refNo) {
                            signOff += 'Please keep this reference handy:\n' + refNo + '\n\n';
                        }
                        signOff += 'We are here whenever you need tracking, quotations, or support.\nWishing you smooth deliveries!';
                        ctx.finishWithMenu(signOff);
                        return;
                    }
                    ctx.addMessage('bot', (res.payload && res.payload.message) || 'Submission failed. Please try again.');
                }).catch(function () {
                    ctx.setLoading(false);
                    ctx.addMessage('bot', 'Submission failed. Please try again.');
                });
            });
        }
    };
})();