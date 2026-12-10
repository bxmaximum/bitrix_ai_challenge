(() => {
    'use strict';

    const root = document.querySelector('[data-booking-widget]');
    if (!root) return;

    let config;
    try {
        config = JSON.parse(root.getAttribute('data-booking-config') || '{}');
    } catch {
        return;
    }

    const state = {
        services: Array.isArray(config.services) ? config.services : [],
        masters: Array.isArray(config.masters) ? config.masters : [],
        serviceId: Number(config.selectedServiceId) || 0,
        masterId: Number(config.selectedMasterId) || 0,
        weekStart: String(config.weekStart || ''),
        baseWeekStart: String(config.weekStart || ''),
        slots: Array.isArray(config.initialSlots) ? config.initialSlots : [],
        selectedSlotId: null,
        sessid: String(config.sessid || ''),
        loadingSlots: false,
        submitting: false,
    };

    const slotsGrid = root.querySelector('[data-slots-grid]');
    const weekLabel = root.querySelector('[data-week-label]');
    const prevWeekBtn = root.querySelector('[data-week-prev]');
    const nextWeekBtn = root.querySelector('[data-week-next]');
    const form = root.querySelector('[data-booking-form]');
    const statusBox = root.querySelector('[data-booking-status]');
    const submitBtn = root.querySelector('[data-submit-btn]');
    const submitLabel = root.querySelector('[data-submit-label]');
    const formPanel = root.querySelector('[data-form-panel]');
    const successPanel = root.querySelector('[data-success-panel]');
    const successMessage = root.querySelector('[data-success-message]');
    const successDetails = root.querySelector('[data-success-details]');
    const resetBtn = root.querySelector('[data-booking-reset]');

    const summaryService = root.querySelector('[data-summary-service]');
    const summaryMaster = root.querySelector('[data-summary-master]');
    const summarySlot = root.querySelector('[data-summary-slot]');
    const summaryPrice = root.querySelector('[data-summary-price]');

    const DOW_SHORT = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
    const MONTHS_GEN = [
        'января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
        'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря',
    ];
    const MONTHS_SHORT = ['янв', 'фев', 'мар', 'апр', 'май', 'июн', 'июл', 'авг', 'сен', 'окт', 'ноя', 'дек'];

    const parseYmd = (ymd) => {
        const parts = String(ymd).split('-').map((n) => parseInt(n, 10));
        return new Date(parts[0], (parts[1] || 1) - 1, parts[2] || 1);
    };

    const formatYmd = (date) => {
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    };

    const addDays = (ymd, days) => {
        const dt = parseYmd(ymd);
        dt.setDate(dt.getDate() + days);
        return formatYmd(dt);
    };

    const formatPrice = (num) => `${Number(num || 0).toLocaleString('ru-RU')} ₽`;

    const extractSlotDateKey = (iso) => String(iso).slice(0, 10);
    const extractSlotTime = (iso) => String(iso).slice(11, 16);

    const formatSlotHuman = (slot) => {
        if (!slot) return 'Выберите слот';
        const dt = parseYmd(extractSlotDateKey(slot.startsAt));
        return `${dt.getDate()} ${MONTHS_GEN[dt.getMonth()]}, ${extractSlotTime(slot.startsAt)}–${extractSlotTime(slot.endsAt)}`;
    };

    const setStatus = (text, type) => {
        if (!statusBox) return;
        statusBox.textContent = text;
        statusBox.className = 'booking-status';
        if (text && type) {
            statusBox.classList.add(`booking-status--${type}`);
        }
    };

    const updateWeekControls = () => {
        const start = parseYmd(state.weekStart);
        const end = parseYmd(addDays(state.weekStart, 6));
        if (weekLabel) {
            weekLabel.textContent = `${start.getDate()} ${MONTHS_SHORT[start.getMonth()]} — ${end.getDate()} ${MONTHS_SHORT[end.getMonth()]}`;
        }
        if (prevWeekBtn) {
            prevWeekBtn.disabled = state.weekStart <= state.baseWeekStart;
        }
        const maxWeek = addDays(state.baseWeekStart, 21);
        if (nextWeekBtn) {
            nextWeekBtn.disabled = state.weekStart >= maxWeek;
        }
    };

    const updateSummary = () => {
        const service = state.services.find((s) => Number(s.id) === state.serviceId);
        const master = state.masters.find((m) => Number(m.id) === state.masterId);
        const slot = state.slots.find((s) => Number(s.id) === state.selectedSlotId);

        if (summaryService) summaryService.textContent = service ? service.name : '—';
        if (summaryMaster) summaryMaster.textContent = master ? master.name : '—';
        if (summaryPrice) summaryPrice.textContent = service ? formatPrice(service.price) : '—';
        if (summarySlot) summarySlot.textContent = slot ? formatSlotHuman(slot) : 'Выберите слот';
    };

    const syncButtons = () => {
        root.querySelectorAll('[data-service-id]').forEach((btn) => {
            const active = Number(btn.getAttribute('data-service-id')) === state.serviceId;
            btn.classList.toggle('is-selected', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        root.querySelectorAll('[data-master-id]').forEach((btn) => {
            const active = Number(btn.getAttribute('data-master-id')) === state.masterId;
            btn.classList.toggle('is-selected', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    };

    const renderSlots = () => {
        if (!slotsGrid) return;
        slotsGrid.innerHTML = '';

        if (state.loadingSlots) {
            const msg = document.createElement('div');
            msg.className = 'slots-empty';
            msg.textContent = 'Загружаем расписание мастера…';
            slotsGrid.appendChild(msg);
            updateSummary();
            return;
        }

        const byDay = new Map();
        for (let i = 0; i < 7; i++) {
            byDay.set(addDays(state.weekStart, i), []);
        }
        state.slots.forEach((slot) => {
            const key = extractSlotDateKey(slot.startsAt);
            if (byDay.has(key)) {
                byDay.get(key).push(slot);
            }
        });

        let totalRendered = 0;
        let firstInteractiveAssigned = false;

        byDay.forEach((daySlots, ymd) => {
            const dateObj = parseYmd(ymd);
            const dowIdx = (dateObj.getDay() + 6) % 7;

            const col = document.createElement('div');
            col.className = 'slots-day-col';
            col.setAttribute('data-day-col', ymd);

            const head = document.createElement('div');
            head.className = 'slots-day-head';
            head.innerHTML = `<span class="slots-day-dow">${DOW_SHORT[dowIdx]}</span><span class="slots-day-num">${dateObj.getDate()} ${MONTHS_SHORT[dateObj.getMonth()]}</span>`;
            col.appendChild(head);

            if (daySlots.length === 0) {
                const none = document.createElement('div');
                none.style.cssText = 'text-align:center;font-size:0.75rem;color:#a0a0a0;padding:0.6rem 0;';
                none.textContent = '—';
                col.appendChild(none);
            } else {
                daySlots.forEach((slot) => {
                    totalRendered++;
                    const isTaken = slot.status !== 'free';
                    const isSelected = !isTaken && Number(slot.id) === state.selectedSlotId;
                    const timeStr = extractSlotTime(slot.startsAt);

                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'slot-btn';
                    btn.setAttribute('role', 'option');
                    btn.setAttribute('data-slot-id', String(slot.id));
                    btn.setAttribute('data-day-key', ymd);
                    btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');

                    if (isTaken) {
                        btn.setAttribute('aria-disabled', 'true');
                        btn.setAttribute('aria-label', `${dateObj.getDate()} ${MONTHS_GEN[dateObj.getMonth()]}, ${timeStr} — занято`);
                    } else {
                        btn.setAttribute('aria-disabled', 'false');
                        btn.setAttribute('aria-label', `${dateObj.getDate()} ${MONTHS_GEN[dateObj.getMonth()]}, ${timeStr} — свободно`);
                    }

                    // Roving tabindex: selected slot or first slot gets tabindex="0"
                    if (isSelected || (!state.selectedSlotId && !firstInteractiveAssigned)) {
                        btn.tabIndex = 0;
                        firstInteractiveAssigned = true;
                    } else {
                        btn.tabIndex = -1;
                    }

                    btn.textContent = timeStr;
                    col.appendChild(btn);
                });
            }

            slotsGrid.appendChild(col);
        });

        if (totalRendered === 0) {
            const empty = document.createElement('div');
            empty.className = 'slots-empty';
            empty.textContent = 'На этой неделе нет доступных слотов. Попробуйте переключить неделю.';
            slotsGrid.appendChild(empty);
        } else if (!firstInteractiveAssigned) {
            const firstBtn = slotsGrid.querySelector('.slot-btn');
            if (firstBtn) firstBtn.tabIndex = 0;
        }

        updateSummary();
    };

    const fetchSlots = async () => {
        if (!state.masterId) return;
        state.loadingSlots = true;
        slotsGrid?.setAttribute('aria-busy', 'true');
        renderSlots();

        try {
            const url = new URL(config.apiSlotsUrl, window.location.origin);
            url.searchParams.set('masterId', String(state.masterId));
            url.searchParams.set('weekStart', state.weekStart);

            const response = await fetch(url.toString(), {
                method: 'GET',
                credentials: 'same-origin',
                headers: { Accept: 'application/json' },
            });
            const payload = await response.json();

            if (payload.status === 'success' && payload.data && Array.isArray(payload.data.slots)) {
                state.slots = payload.data.slots;
                const stillFree = state.slots.find(
                    (s) => Number(s.id) === state.selectedSlotId && s.status === 'free'
                );
                if (!stillFree) {
                    state.selectedSlotId = null;
                }
            } else {
                state.slots = [];
                state.selectedSlotId = null;
                const errMsg = payload.errors?.[0]?.message || 'Не удалось загрузить расписание.';
                setStatus(errMsg, 'error');
            }
        } catch {
            state.slots = [];
            setStatus('Ошибка сети при загрузке слотов. Попробуйте обновить страницу.', 'error');
        } finally {
            state.loadingSlots = false;
            slotsGrid?.setAttribute('aria-busy', 'false');
            updateWeekControls();
            renderSlots();
        }
    };

    const selectSlotButton = (btn) => {
        if (!btn) return;
        if (btn.getAttribute('aria-disabled') === 'true') {
            setStatus('Этот слот уже занят — выберите другое свободное время.', 'error');
            return;
        }
        const slotId = parseInt(btn.getAttribute('data-slot-id') || '0', 10);
        if (!slotId) return;

        state.selectedSlotId = slotId;
        setStatus('', '');
        slotsGrid?.querySelectorAll('.slot-btn').forEach((el) => {
            const isCurr = el === btn;
            el.setAttribute('aria-selected', isCurr ? 'true' : 'false');
            el.tabIndex = isCurr ? 0 : -1;
        });
        updateSummary();
    };

    // Keyboard navigation inside slots listbox (ArrowUp/Down/Left/Right, Home/End, Enter/Space)
    slotsGrid?.addEventListener('keydown', (event) => {
        const current = event.target.closest('.slot-btn');
        if (!current) return;

        const allButtons = Array.from(slotsGrid.querySelectorAll('.slot-btn'));
        if (allButtons.length === 0) return;

        const cols = Array.from(slotsGrid.querySelectorAll('.slots-day-col'));
        const currentCol = current.closest('.slots-day-col');
        const colIdx = cols.indexOf(currentCol);
        const colBtns = currentCol ? Array.from(currentCol.querySelectorAll('.slot-btn')) : [];
        const rowIdx = colBtns.indexOf(current);

        let target = null;

        if (event.key === 'ArrowDown') {
            target = colBtns[rowIdx + 1] || colBtns[0];
        } else if (event.key === 'ArrowUp') {
            target = colBtns[rowIdx - 1] || colBtns[colBtns.length - 1];
        } else if (event.key === 'ArrowRight') {
            for (let step = 1; step <= cols.length; step++) {
                const nextCol = cols[(colIdx + step) % cols.length];
                const btns = nextCol ? Array.from(nextCol.querySelectorAll('.slot-btn')) : [];
                if (btns.length > 0) {
                    target = btns[Math.min(rowIdx, btns.length - 1)];
                    break;
                }
            }
        } else if (event.key === 'ArrowLeft') {
            for (let step = 1; step <= cols.length; step++) {
                const prevCol = cols[(colIdx - step + cols.length) % cols.length];
                const btns = prevCol ? Array.from(prevCol.querySelectorAll('.slot-btn')) : [];
                if (btns.length > 0) {
                    target = btns[Math.min(rowIdx, btns.length - 1)];
                    break;
                }
            }
        } else if (event.key === 'Home') {
            target = allButtons[0];
        } else if (event.key === 'End') {
            target = allButtons[allButtons.length - 1];
        } else if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            selectSlotButton(current);
            return;
        }

        if (target) {
            event.preventDefault();
            allButtons.forEach((b) => {
                b.tabIndex = b === target ? 0 : -1;
            });
            target.focus();
        }
    });

    slotsGrid?.addEventListener('click', (event) => {
        const btn = event.target.closest('.slot-btn');
        if (btn) {
            selectSlotButton(btn);
        }
    });

    root.addEventListener('click', (event) => {
        const serviceBtn = event.target.closest('[data-service-id]');
        if (serviceBtn) {
            state.serviceId = parseInt(serviceBtn.getAttribute('data-service-id') || '0', 10);
            syncButtons();
            updateSummary();
            return;
        }

        const masterBtn = event.target.closest('[data-master-id]');
        if (masterBtn) {
            const newMasterId = parseInt(masterBtn.getAttribute('data-master-id') || '0', 10);
            if (newMasterId && newMasterId !== state.masterId) {
                state.masterId = newMasterId;
                state.selectedSlotId = null;
                syncButtons();
                fetchSlots();
            }
        }
    });

    prevWeekBtn?.addEventListener('click', () => {
        if (state.weekStart <= state.baseWeekStart) return;
        state.weekStart = addDays(state.weekStart, -7);
        state.selectedSlotId = null;
        fetchSlots();
    });

    nextWeekBtn?.addEventListener('click', () => {
        state.weekStart = addDays(state.weekStart, 7);
        state.selectedSlotId = null;
        fetchSlots();
    });

    // External preselect event from service/master cards on the landing
    window.addEventListener('bxmax:booking:preselect', (event) => {
        const detail = event.detail || {};
        if (detail.serviceId) {
            state.serviceId = Number(detail.serviceId);
            syncButtons();
            updateSummary();
        }
        if (detail.masterId && Number(detail.masterId) !== state.masterId) {
            state.masterId = Number(detail.masterId);
            state.selectedSlotId = null;
            syncButtons();
            fetchSlots();
        }
        if (successPanel && !successPanel.hidden) {
            successPanel.hidden = true;
            if (formPanel) formPanel.hidden = false;
        }
    });

    const postBooking = async (payload, allowRetry = true) => {
        const body = new URLSearchParams();
        body.set('slotId', String(payload.slotId));
        body.set('serviceId', String(payload.serviceId));
        body.set('name', payload.name);
        body.set('phone', payload.phone);
        body.set('consent', payload.consent ? '1' : '0');
        body.set('sessid', state.sessid);

        const response = await fetch(config.apiBookingUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                'X-Bitrix-Csrf-Token': state.sessid,
                Accept: 'application/json',
            },
            body: body.toString(),
        });

        const newCsrf = response.headers.get('X-Bitrix-New-Csrf');
        const json = await response.json();

        if (
            allowRetry &&
            json.status === 'error' &&
            json.errors?.[0]?.code === 'invalid_csrf' &&
            (newCsrf || json.errors?.[0]?.customData?.csrf)
        ) {
            state.sessid = newCsrf || json.errors[0].customData.csrf;
            return postBooking(payload, false);
        }

        return json;
    };

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (state.submitting) return;

        const nameInput = form.querySelector('#bxmax-booking-name');
        const phoneInput = form.querySelector('#bxmax-booking-phone');
        const consentInput = form.querySelector('#bxmax-booking-consent');

        const name = (nameInput?.value || '').trim();
        const phone = (phoneInput?.value || '').trim();
        const consent = Boolean(consentInput?.checked);

        if (!state.serviceId) {
            setStatus('Выберите услугу перед оформлением записи.', 'error');
            return;
        }
        if (!state.selectedSlotId) {
            setStatus('Выберите свободный слот в расписании.', 'error');
            return;
        }
        if (name.length < 2) {
            setStatus('Укажите ваше имя (минимум 2 символа).', 'error');
            nameInput?.focus();
            return;
        }
        if (phone.replace(/\D+/g, '').length < 10) {
            setStatus('Укажите корректный номер телефона (от 10 цифр).', 'error');
            phoneInput?.focus();
            return;
        }
        if (!consent) {
            setStatus('Необходимо согласие на обработку персональных данных.', 'error');
            consentInput?.focus();
            return;
        }

        state.submitting = true;
        if (submitBtn) submitBtn.disabled = true;
        if (submitLabel) submitLabel.textContent = 'Отправляем…';
        setStatus('', '');

        const chosenSlot = state.slots.find((s) => Number(s.id) === state.selectedSlotId);
        const chosenService = state.services.find((s) => Number(s.id) === state.serviceId);
        const chosenMaster = state.masters.find((m) => Number(m.id) === state.masterId);

        try {
            const result = await postBooking({
                slotId: state.selectedSlotId,
                serviceId: state.serviceId,
                name,
                phone,
                consent,
            });

            if (result.status === 'success' && result.data?.bookingId) {
                const bookingId = result.data.bookingId;

                // Immediately mark slot taken locally & refresh from server
                state.slots = state.slots.map((s) =>
                    Number(s.id) === state.selectedSlotId ? { ...s, status: 'taken' } : s
                );
                state.selectedSlotId = null;
                renderSlots();

                if (successMessage) {
                    successMessage.textContent = `Заявка №${bookingId} успешно создана. Администратор студии получил уведомление.`;
                }
                if (successDetails) {
                    const rows = [
                        ['Номер заявки', `#${bookingId}`],
                        ['Услуга', chosenService ? `${chosenService.name} (${formatPrice(chosenService.price)})` : '—'],
                        ['Мастер', chosenMaster ? chosenMaster.name : '—'],
                        ['Дата и время', formatSlotHuman(chosenSlot)],
                        ['Клиент', `${name}, ${phone}`],
                    ];
                    successDetails.innerHTML = '';
                    rows.forEach(([k, v]) => {
                        const li = document.createElement('li');
                        const strong = document.createElement('strong');
                        strong.textContent = `${k}: `;
                        li.appendChild(strong);
                        li.appendChild(document.createTextNode(v));
                        successDetails.appendChild(li);
                    });
                }

                form.reset();
                if (formPanel) formPanel.hidden = true;
                if (successPanel) successPanel.hidden = false;

                fetchSlots();
            } else {
                const err = result.errors?.[0];
                const code = err?.code || '';
                setStatus(err?.message || 'Не удалось оформить запись.', 'error');
                if (code === 'SLOT_TAKEN' || code === 'SLOT_NOT_FOUND') {
                    state.selectedSlotId = null;
                    fetchSlots();
                }
            }
        } catch {
            setStatus('Ошибка соединения с сервером. Повторите попытку.', 'error');
        } finally {
            state.submitting = false;
            if (submitBtn) submitBtn.disabled = false;
            if (submitLabel) submitLabel.textContent = 'Подтвердить запись';
        }
    });

    resetBtn?.addEventListener('click', () => {
        if (successPanel) successPanel.hidden = true;
        if (formPanel) formPanel.hidden = false;
        setStatus('', '');
        fetchSlots();
    });

    // Initial render from SSR data
    syncButtons();
    updateWeekControls();
    renderSlots();
})();
