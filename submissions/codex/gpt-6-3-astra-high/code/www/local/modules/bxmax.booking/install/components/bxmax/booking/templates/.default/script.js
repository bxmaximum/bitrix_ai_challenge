document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('.reservation');
    if (!form) return;
    const $ = s => form.querySelector(s);
    const success = document.querySelector('.confirmed');
    const days = $('.days'), hours = $('.hours'), status = $('.feedback');
    const [prev, next] = form.querySelectorAll('.week button');
    const master = $('#masterId'), service = $('#serviceId');
    const today = form.dataset.today;
    const shift = (iso, n) => {
        const date = new Date(iso + 'T12:00:00Z');
        date.setUTCDate(date.getUTCDate() + n);
        return date.toISOString().slice(0, 10);
    };
    const label = (iso, options) => new Date(iso + 'T12:00:00Z').toLocaleDateString('ru', {...options, timeZone:'UTC'});
    const short = day => label(day, {day:'numeric',month:'short'});
    const end = shift(today, 13);
    const monday = shift(today, -((new Date(today).getUTCDay() + 6) % 7));
    let start = monday, day = today, slots = [], selected, version = 0, sending = false;

    async function call(action, data) {
        const response = await fetch('/bitrix/services/main/ajax.php?action=bxmax:booking.Api.' + action, {
            method:'POST', body:new URLSearchParams({...data, sessid:form.elements.sessid.value}),
            cache:'no-store'
        });
        if (!response.ok) throw {};
        const result = await response.json();
        if (result.status !== 'success') throw result.errors[0];
        return result.data;
    }
    function message(text) {
        status.textContent = text;
        if (text) status.focus();
    }
    function renderHours() {
        selected = null;
        hours.replaceChildren();
        const times = slots.filter(s => s.startsAt.startsWith(day));
        const first = Math.max(0, times.findIndex(s => s.status === 'free'));
        const focus = index => {
            [...hours.children].forEach((el, i) => el.tabIndex = i === index ? 0 : -1);
            hours.children[index].focus();
        };
        times.forEach((slot, i) => {
            const option = document.createElement('div');
            option.setAttribute('role','option');
            option.setAttribute('aria-disabled',String(slot.status !== 'free'));
            option.setAttribute('aria-selected','false');
            option.textContent = slot.startsAt.slice(11,16);
            option.tabIndex = i === first ? 0 : -1;
            option.onclick = () => {
                if (slot.status !== 'free' || sending) return;
                selected = slot;
                focus(i);
                for (const el of hours.children) el.setAttribute('aria-selected', String(el === option));
                message('');
            };
            option.onkeydown = e => {
                const moves = {ArrowRight:i+1, ArrowLeft:i-1, ArrowDown:i+5, ArrowUp:i-5, Home:0, End:times.length-1};
                if (Object.hasOwn(moves,e.key)) {
                    e.preventDefault();
                    focus(Math.max(0, Math.min(times.length-1, moves[e.key])));
                } else if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    option.click();
                }
            };
            hours.append(option);
        });
        if (!times.some(s => s.status === 'free')) status.textContent = 'На этот день свободного времени нет. Выберите другой день.';
    }
    async function load(preserve = false) {
        const current = ++version;
        selected = null;
        slots = [];
        hours.replaceChildren();
        days.replaceChildren();
        status.textContent = '';
        prev.disabled = start === monday;
        next.disabled = shift(start,7) > end;
        $('.week strong').textContent = short(start) + ' — ' + short(shift(start,6));
        hours.setAttribute('aria-busy','true');
        try {
            const result = await call('Slots.list',{masterId:master.value, weekStart:start});
            if (current !== version) return;
            slots = result.slots.filter(s => s.startsAt.slice(0,10) >= today && s.startsAt.slice(0,10) <= end);
            if (!preserve || day < start || day > shift(start,6)) {
                const first = slots.find(s => s.status === 'free') || slots[0];
                day = first ? first.startsAt.slice(0,10) : start;
            }
            for (let i=0; i<7; i++) {
                const iso = shift(start,i), button = document.createElement('button');
                button.type = 'button';
                button.textContent = label(iso,{weekday:'short'}) + '\n' + iso.slice(-2);
                button.setAttribute('aria-label', label(iso,{weekday:'long',day:'numeric',month:'long'}));
                button.setAttribute('aria-pressed', String(day === iso));
                button.disabled = !slots.some(s => s.startsAt.startsWith(iso));
                button.onclick = () => {
                    day = iso;
                    for (const el of days.children) el.setAttribute('aria-pressed', String(el === button));
                    message('');
                    renderHours();
                };
                days.append(button);
            }
            renderHours();
        } catch {
            if (current === version) message('Не удалось загрузить расписание. Повторите выбор мастера.');
        } finally {
            if (current === version) hours.removeAttribute('aria-busy');
        }
    }
    prev.onclick = () => {start = shift(start,-7); load();};
    next.onclick = () => {start = shift(start,7); load();};
    master.onchange = () => load(true);
    function reset() {
        success.hidden = true;
        form.hidden = false;
        start = monday;
        load();
    }
    success.querySelector('button').onclick = () => { reset(); service.focus(); };
    document.querySelectorAll('.card').forEach(link => link.onclick = () => {
        if (sending) return;
        form.elements[link.dataset.field].value = link.dataset.id;
        reset();
    });
    form.addEventListener('invalid', e => {status.textContent = e.target.validationMessage;}, true);
    form.onsubmit = async e => {
        e.preventDefault();
        if (sending) return;
        if (!selected) return message('Выберите свободное время.');
        const inputs = Object.fromEntries(new FormData(form));
        const slot = selected;
        const detail = [service.selectedOptions[0].text,master.selectedOptions[0].text,
            short(day) + ', ' + slot.startsAt.slice(11,16) + ' — ' + slot.endsAt.slice(11,16) + ' мск'];
        sending = form.inert = true;
        try {
            const result = await call('Bookings.create',{...inputs,slotId:slot.id});
            slot.status = 'taken';
            renderHours();
            form.reset();
            form.hidden = true;
            success.hidden = false;
            success.querySelector('p').textContent = ['Запись №' + result.bookingId, ...detail].join('\n');
            success.focus();
        } catch (error) {
            if (error.code === 'SLOT_TAKEN') await load(true);
            form.inert = false;
            message(['VALIDATION','CONSENT_REQUIRED','SLOT_TAKEN','SLOT_NOT_FOUND'].includes(error.code)
                ? error.message : 'Не удалось подтвердить запись. Обновите страницу и проверьте время.');
        } finally {
            sending = form.inert = false;
        }
    };
    load();
});
