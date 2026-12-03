(function () {
    function validPin(value) {
        var digits = String(value || '').replace(/\D/g, '');
        return /^\d{6}$/.test(digits) ? digits : '';
    }

    window.ewChatHelpChoose = {
        mount: function (ctx) {
            var wrap = document.createElement('div');
            wrap.className = 'ew-chat__form-panel';
            wrap.setAttribute('data-ew-help-choose', '1');

            var fields = [
                { id: 'origin_pin', label: 'Pickup PIN code', type: 'text', max: 6 },
                { id: 'destination_pin', label: 'Delivery PIN code', type: 'text', max: 6 },
                { id: 'weight_kg', label: 'Cargo weight (kg)', type: 'number', max: 12 },
                { id: 'package_length', label: 'Largest package length (ft)', type: 'number', max: 8 },
                { id: 'package_width', label: 'Width (ft)', type: 'number', max: 8 },
                { id: 'package_height', label: 'Height (ft)', type: 'number', max: 8 }
            ];

            fields.forEach(function (f) {
                var block = document.createElement('div');
                block.className = 'ew-chat__field';
                var label = document.createElement('label');
                label.textContent = f.label;
                label.setAttribute('for', 'ewhc_' + f.id);
                var input = document.createElement('input');
                input.id = 'ewhc_' + f.id;
                input.type = f.type;
                input.maxLength = f.max;
                if (f.type === 'number') {
                    input.step = '0.01';
                    input.min = '0';
                }
                var err = document.createElement('div');
                err.className = 'ew-chat__field-error';
                err.hidden = true;
                block.appendChild(label);
                block.appendChild(input);
                block.appendChild(err);
                wrap.appendChild(block);
            });

            var actions = document.createElement('div');
            actions.className = 'ew-chat__form-actions';
            actions.innerHTML = '<button type="button" class="ew-chat__btn ew-chat__btn--primary" data-ew-help-suggest>Suggest vehicles</button>';
            wrap.appendChild(actions);

            var results = document.createElement('div');
            results.className = 'ew-chat__help-results';
            results.hidden = true;
            wrap.appendChild(results);

            var row = document.createElement('div');
            row.className = 'ew-chat__row ew-chat__row--bot';
            var bubble = document.createElement('div');
            bubble.className = 'ew-chat__bubble ew-chat__bubble--rich';
            bubble.appendChild(wrap);
            row.appendChild(bubble);
            ctx.messages.appendChild(row);
            ctx.scrollMessages();

            function showError(id, message) {
                var input = wrap.querySelector('#ewhc_' + id);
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

            function renderSuggestions(list, shipment) {
                results.textContent = '';
                if (!list.length) {
                    results.innerHTML = '<p class="ew-chat__field-hint">No matching vehicle types for this load. Try adjusting weight or dimensions, or browse the full catalog.</p>';
                    results.hidden = false;
                    ctx.scrollMessages();
                    return;
                }
                var title = document.createElement('p');
                title.className = 'ew-chat__field-hint';
                title.textContent = 'Suggested vehicle types (tap to request a quote):';
                results.appendChild(title);
                list.forEach(function (vehicle) {
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'ew-chat__choice';
                    btn.style.width = '100%';
                    btn.style.marginTop = '8px';
                    btn.textContent = vehicle.type_name + ' · ' + (vehicle.payload || vehicle.dimensions || vehicle.type_code);
                    btn.addEventListener('click', function () {
                        row.remove();
                        if (ctx.onSelectVehicle) {
                            ctx.onSelectVehicle(vehicle, shipment);
                        }
                    });
                    results.appendChild(btn);
                });
                results.hidden = false;
                ctx.scrollMessages();
            }

            wrap.querySelector('[data-ew-help-suggest]').addEventListener('click', function () {
                var shipment = {
                    origin_pin: validPin(wrap.querySelector('#ewhc_origin_pin').value),
                    destination_pin: validPin(wrap.querySelector('#ewhc_destination_pin').value),
                    weight_kg: parseFloat(wrap.querySelector('#ewhc_weight_kg').value || '0'),
                    package_length: parseFloat(wrap.querySelector('#ewhc_package_length').value || '0') || null,
                    package_width: parseFloat(wrap.querySelector('#ewhc_package_width').value || '0') || null,
                    package_height: parseFloat(wrap.querySelector('#ewhc_package_height').value || '0') || null,
                    package_dim_uom: 'FT',
                    weight: parseFloat(wrap.querySelector('#ewhc_weight_kg').value || '0')
                };

                var ok = true;
                fields.forEach(function (f) {
                    showError(f.id, '');
                });
                if (!shipment.origin_pin) {
                    showError('origin_pin', 'Enter a 6-digit PIN.');
                    ok = false;
                }
                if (!shipment.destination_pin) {
                    showError('destination_pin', 'Enter a 6-digit PIN.');
                    ok = false;
                }
                if (!(shipment.weight_kg > 0)) {
                    showError('weight_kg', 'Enter cargo weight in kg.');
                    ok = false;
                }
                if (!ok) {
                    return;
                }

                if (window.ewVehicleCatalog && window.ewVehicleCatalog.writeDraft) {
                    window.ewVehicleCatalog.writeDraft(shipment);
                }

                var headers = {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': ctx.csrf || ''
                };
                ctx.setLoading && ctx.setLoading(true);
                fetch(ctx.vehiclesSuggestUrl, {
                    method: 'POST',
                    headers: headers,
                    credentials: 'same-origin',
                    body: JSON.stringify(shipment)
                }).then(function (res) {
                    return res.json().then(function (payload) {
                        return { ok: res.ok, payload: payload };
                    });
                }).then(function (res) {
                    ctx.setLoading && ctx.setLoading(false);
                    if (!res.ok || res.payload.status !== 'success') {
                        ctx.addMessage('bot', (res.payload && res.payload.message) || 'Could not load suggestions.');
                        return;
                    }
                    if (res.payload.road_mode && window.ewVehicleCatalog && window.ewVehicleCatalog.writeDraft) {
                        window.ewVehicleCatalog.writeDraft({
                            mode_id: res.payload.road_mode.id,
                            mode_label: res.payload.road_mode.name,
                            transport_kind: 'road'
                        });
                    }
                    renderSuggestions(res.payload.suggestions || [], shipment);
                }).catch(function () {
                    ctx.setLoading && ctx.setLoading(false);
                    ctx.addMessage('bot', 'Could not load suggestions. Please try again.');
                });
            });
        }
    };
})();