(function () {
    'use strict';

    var root = document.getElementById('booking-form');
    if (!root) {
        return;
    }

    var slotsRoot = document.getElementById('booking-slots');
    var serviceSelect = document.getElementById('booking-service');
    var masterSelect = document.getElementById('booking-master');
    var daysRoot = document.getElementById('days');
    var slotList = document.getElementById('slot-list');
    var slotsEmpty = document.getElementById('slots-empty');
    var weekLabel = document.getElementById('week-label');
    var weekPrev = document.getElementById('week-prev');
    var weekNext = document.getElementById('week-next');
    var slotInput = document.getElementById('booking-slot-id');
    var message = document.getElementById('booking-message');
    var submit = document.getElementById('booking-submit');
    var success = document.getElementById('booking-success');
    var again = document.getElementById('booking-again');
    var nameInput = document.getElementById('booking-name');
    var phoneInput = document.getElementById('booking-phone');
    var consentInput = document.getElementById('booking-consent');
    var apiList = slotsRoot ? slotsRoot.getAttribute('data-api-list') : '';
    var apiCreate = '/bitrix/services/main/ajax.php?action=bxmax:booking.Api.Bookings.create';

    var state = {
        weekStart: mondayOf(new Date()),
        slots: [],
        byDay: {},
        selectedDay: '',
        selectedSlot: null,
        loading: false
    };

    function pad(n) {
        return n < 10 ? '0' + n : String(n);
    }

    function dateKey(date) {
        return date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate());
    }

    function isoDate(date) {
        return dateKey(date);
    }

    function mondayOf(date) {
        var copy = new Date(date.getFullYear(), date.getMonth(), date.getDate());
        var day = copy.getDay() || 7;
        copy.setDate(copy.getDate() - day + 1);
        return copy;
    }

    function addDays(date, days) {
        var copy = new Date(date.getFullYear(), date.getMonth(), date.getDate());
        copy.setDate(copy.getDate() + days);
        return copy;
    }

    function formatDate(date) {
        try {
            return new Intl.DateTimeFormat('ru-RU', { day: 'numeric', month: 'long' }).format(date);
        } catch (e) {
            return pad(date.getDate()) + '.' + pad(date.getMonth() + 1);
        }
    }

    function formatWeekday(date) {
        try {
            return new Intl.DateTimeFormat('ru-RU', { weekday: 'short' }).format(date);
        } catch (e) {
            return '';
        }
    }

    function formatTime(iso) {
        var date = new Date(iso);
        return pad(date.getHours()) + ':' + pad(date.getMinutes());
    }

    function formatSlotDate(iso) {
        var date = new Date(iso);
        try {
            return new Intl.DateTimeFormat('ru-RU', {
                weekday: 'long',
                day: 'numeric',
                month: 'long'
            }).format(date) + ', ' + formatTime(iso);
        } catch (e) {
            return dateKey(date) + ', ' + formatTime(iso);
        }
    }

    function setMessage(text, isSuccess) {
        if (!message) {
            return;
        }
        message.textContent = text || '';
        message.classList.toggle('is-success', !!isSuccess);
    }

    function setLoading(loading) {
        state.loading = loading;
        if (slotsRoot) {
            slotsRoot.setAttribute('aria-busy', loading ? 'true' : 'false');
        }
        if (weekPrev) {
            weekPrev.disabled = loading;
        }
        if (weekNext) {
            weekNext.disabled = loading;
        }
    }

    function request(url, params) {
        var body = new URLSearchParams();
        Object.keys(params).forEach(function (key) {
            body.append(key, params[key]);
        });
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
            body: body.toString()
        }).then(function (response) {
            return response.json();
        }).then(function (payload) {
            if (!payload || payload.status !== 'success') {
                var errors = (payload && payload.errors) || [];
                var error = new Error((errors[0] && errors[0].message) || 'Ошибка запроса');
                error.code = (errors[0] && errors[0].code) || 'ERROR';
                error.errors = errors;
                throw error;
            }
            return payload.data;
        });
    }

    function clearSelection() {
        state.selectedSlot = null;
        if (slotInput) {
            slotInput.value = '';
        }
        if (slotList) {
            slotList.querySelectorAll('.slot[aria-selected="true"]').forEach(function (button) {
                button.setAttribute('aria-selected', 'false');
            });
        }
    }

    function renderWeek() {
        if (!daysRoot) {
            return;
        }
        daysRoot.innerHTML = '';
        var first = state.weekStart;
        var last = addDays(first, 6);
        if (weekLabel) {
            weekLabel.textContent = formatDate(first) + ' — ' + formatDate(last);
        }

        for (var i = 0; i < 7; i++) {
            var date = addDays(first, i);
            var key = dateKey(date);
            var daySlots = state.byDay[key] || [];
            var freeCount = daySlots.filter(function (slot) { return slot.status === 'free'; }).length;
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'day';
            button.setAttribute('aria-pressed', key === state.selectedDay ? 'true' : 'false');
            button.setAttribute('data-day', key);
            button.setAttribute('data-free', String(freeCount));
            button.setAttribute('aria-label', formatWeekday(date) + ', ' + formatDate(date) + ': свободно ' + freeCount);
            var weekday = document.createElement('span');
            weekday.textContent = formatWeekday(date);
            var dayNumber = document.createElement('b');
            dayNumber.textContent = date.getDate();
            button.appendChild(weekday);
            button.appendChild(dayNumber);
            daysRoot.appendChild(button);
        }
    }

    function renderDaySlots() {
        if (!slotList) {
            return;
        }
        slotList.innerHTML = '';
        var daySlots = state.byDay[state.selectedDay] || [];
        if (slotsEmpty) {
            slotsEmpty.hidden = daySlots.length > 0;
            slotsEmpty.textContent = daySlots.length > 0 ? '' : 'В этот день нет доступного времени.';
        }

        daySlots.forEach(function (slot) {
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'slot';
            button.setAttribute('role', 'option');
            button.setAttribute('data-id', String(slot.id));
            button.setAttribute('aria-selected', state.selectedSlot && state.selectedSlot.id === slot.id ? 'true' : 'false');
            var isTaken = slot.status !== 'free';
            if (isTaken) {
                button.setAttribute('aria-disabled', 'true');
            } else {
                button.setAttribute('aria-disabled', 'false');
            }
            var time = formatTime(slot.startsAt);
            var label = formatSlotDate(slot.startsAt) + (isTaken ? ', занято' : ', свободно');
            button.setAttribute('aria-label', label);
            button.textContent = time;
            if (isTaken) {
                var hidden = document.createElement('span');
                hidden.className = 'visually-hidden';
                hidden.textContent = ' занято';
                button.appendChild(hidden);
            }
            slotList.appendChild(button);
        });
    }

    function renderAll() {
        renderWeek();
        renderDaySlots();
    }

    function pickDefaultDay() {
        var firstDay = dateKey(state.weekStart);
        var keys = [];
        for (var i = 0; i < 7; i++) {
            keys.push(dateKey(addDays(state.weekStart, i)));
        }
        if (state.selectedDay && keys.indexOf(state.selectedDay) !== -1) {
            return;
        }
        state.selectedDay = keys[0];
        for (var j = 0; j < keys.length; j++) {
            var slots = state.byDay[keys[j]] || [];
            if (slots.some(function (slot) { return slot.status === 'free'; })) {
                state.selectedDay = keys[j];
                return;
            }
        }
        state.selectedDay = keys[0] || firstDay;
    }

    function loadWeek(weekStart) {
        var masterId = masterSelect ? masterSelect.value : '';
        state.weekStart = weekStart;
        state.slots = [];
        state.byDay = {};
        clearSelection();
        if (!masterId) {
            state.selectedDay = dateKey(weekStart);
            renderAll();
            return Promise.resolve();
        }
        setLoading(true);
        setMessage('');
        return request(apiList, {
            masterId: masterId,
            weekStart: isoDate(weekStart)
        }).then(function (data) {
            var slots = (data && data.slots) || [];
            state.slots = slots;
            state.byDay = {};
            slots.forEach(function (slot) {
                var key = dateKey(new Date(slot.startsAt));
                if (!state.byDay[key]) {
                    state.byDay[key] = [];
                }
                state.byDay[key].push(slot);
            });
            state.selectedDay = '';
            pickDefaultDay();
            renderAll();
        }).catch(function (error) {
            state.slots = [];
            state.byDay = {};
            state.selectedDay = dateKey(weekStart);
            renderAll();
            setMessage(error.message || 'Не удалось загрузить расписание');
        }).finally(function () {
            setLoading(false);
        });
    }

    function selectDay(key) {
        state.selectedDay = key;
        clearSelection();
        renderAll();
    }

    function selectSlot(button) {
        if (button.getAttribute('aria-disabled') === 'true') {
            setMessage('Это время уже занято. Выберите другой слот.');
            return;
        }
        var id = parseInt(button.getAttribute('data-id'), 10);
        var found = state.slots.filter(function (slot) { return slot.id === id; })[0];
        if (!found) {
            return;
        }
        clearSelection();
        state.selectedSlot = found;
        if (slotInput) {
            slotInput.value = String(found.id);
        }
        button.setAttribute('aria-selected', 'true');
        setMessage('');
    }

    function selectedService() {
        if (!serviceSelect || !serviceSelect.value) {
            return null;
        }
        var option = serviceSelect.options[serviceSelect.selectedIndex];
        return { id: serviceSelect.value, label: option ? option.textContent.trim() : '' };
    }

    function selectedMaster() {
        if (!masterSelect || !masterSelect.value) {
            return null;
        }
        var option = masterSelect.options[masterSelect.selectedIndex];
        return { id: masterSelect.value, label: option ? option.textContent.trim() : '' };
    }

    function markInvalid(element, invalid) {
        if (!element) {
            return;
        }
        if (invalid) {
            element.setAttribute('aria-invalid', 'true');
            element.setAttribute('aria-describedby', 'booking-message');
        } else {
            element.removeAttribute('aria-invalid');
            element.removeAttribute('aria-describedby');
        }
    }

    function validateForm() {
        var service = selectedService();
        var master = selectedMaster();
        var name = nameInput ? nameInput.value.trim() : '';
        var phone = phoneInput ? phoneInput.value.trim() : '';
        var digits = phone.replace(/\D+/g, '');
        var consent = !!(consentInput && consentInput.checked);

        markInvalid(serviceSelect, !service);
        markInvalid(masterSelect, !master);
        markInvalid(nameInput, !name);
        markInvalid(phoneInput, digits.length < 10 || digits.length > 15);
        markInvalid(consentInput, !consent);

        if (!service) {
            setMessage('Выберите услугу.');
            serviceSelect.focus();
            return false;
        }
        if (!master) {
            setMessage('Выберите мастера.');
            masterSelect.focus();
            return false;
        }
        if (!state.selectedSlot) {
            setMessage('Выберите свободное время.');
            var firstFree = slotList && slotList.querySelector('.slot[aria-disabled="false"]');
            if (firstFree) {
                firstFree.focus();
            }
            return false;
        }
        if (!name) {
            setMessage('Укажите имя.');
            nameInput.focus();
            return false;
        }
        if (digits.length < 10 || digits.length > 15) {
            setMessage('Укажите корректный телефон.');
            phoneInput.focus();
            return false;
        }
        if (!consent) {
            setMessage('Нужно согласие на обработку персональных данных.');
            consentInput.focus();
            return false;
        }
        return true;
    }

    function showSuccess(data) {
        var service = selectedService();
        var master = selectedMaster();
        var slot = state.selectedSlot;
        if (success) {
            document.getElementById('success-name').textContent = nameInput ? nameInput.value.trim() : '';
            document.getElementById('success-service').textContent = service ? service.label : '';
            document.getElementById('success-master').textContent = master ? master.label : '';
            document.getElementById('success-time').textContent = slot ? formatSlotDate(slot.startsAt) : '';
            document.getElementById('success-phone').textContent = phoneInput ? phoneInput.value.trim() : '';
            document.getElementById('success-id').textContent = String(data.bookingId || '');
            success.hidden = false;
            root.hidden = true;
            setMessage('');
            success.focus();
        }
        if (slot) {
            slot.status = 'taken';
        }
        clearSelection();
        loadWeek(state.weekStart).then(renderAll);
    }

    function submitForm(event) {
        event.preventDefault();
        setMessage('');
        if (!validateForm()) {
            return;
        }
        var service = selectedService();
        var master = selectedMaster();
        var buttonText = submit ? submit.textContent : '';
        if (submit) {
            submit.disabled = true;
            submit.textContent = 'Отправляем…';
        }
        request(apiCreate, {
            slotId: state.selectedSlot.id,
            serviceId: service ? service.id : '',
            name: nameInput ? nameInput.value.trim() : '',
            phone: phoneInput ? phoneInput.value.trim() : '',
            consent: consentInput && consentInput.checked ? '1' : '0'
        }).then(function (data) {
            showSuccess(data);
        }).catch(function (error) {
            var code = error.code || '';
            if (code === 'SLOT_TAKEN') {
                setMessage('Это время только что заняли. Мы обновили расписание — выберите другой слот.');
                if (state.selectedSlot) {
                    state.selectedSlot.status = 'taken';
                }
                clearSelection();
                loadWeek(state.weekStart);
            } else if (code === 'CONSENT_REQUIRED') {
                setMessage('Нужно согласие на обработку персональных данных.');
            } else if (code === 'SLOT_NOT_FOUND') {
                setMessage('Слот больше не существует. Выберите другое время.');
                loadWeek(state.weekStart);
            } else {
                setMessage(error.message || 'Не удалось отправить заявку. Попробуйте ещё раз.');
            }
        }).finally(function () {
            if (submit) {
                submit.disabled = false;
                submit.textContent = buttonText || 'Записаться';
            }
        });
    }

    if (daysRoot) {
        daysRoot.addEventListener('click', function (event) {
            var button = event.target.closest('.day');
            if (button) {
                selectDay(button.getAttribute('data-day'));
            }
        });
    }
    if (slotList) {
        slotList.addEventListener('click', function (event) {
            var button = event.target.closest('.slot');
            if (button) {
                selectSlot(button);
            }
        });
    }
    if (weekPrev) {
        weekPrev.addEventListener('click', function () {
            loadWeek(addDays(state.weekStart, -7));
        });
    }
    if (weekNext) {
        weekNext.addEventListener('click', function () {
            loadWeek(addDays(state.weekStart, 7));
        });
    }
    if (masterSelect) {
        masterSelect.addEventListener('change', function () {
            loadWeek(mondayOf(new Date()));
        });
    }
    root.addEventListener('submit', submitForm);
    if (again) {
        again.addEventListener('click', function () {
            if (success) {
                success.hidden = true;
            }
            root.hidden = false;
            root.reset();
            clearSelection();
            if (masterSelect && masterSelect.options.length > 1) {
                masterSelect.selectedIndex = 1;
            }
            loadWeek(state.weekStart);
            if (serviceSelect) {
                serviceSelect.focus();
            }
        });
    }

    if (masterSelect && masterSelect.value) {
        loadWeek(state.weekStart);
    } else {
        state.selectedDay = dateKey(state.weekStart);
        renderAll();
    }
})();
