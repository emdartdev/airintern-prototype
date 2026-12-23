import Alpine from 'alpinejs';

const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
const digits = new Intl.NumberFormat(document.documentElement.lang === 'bn' ? 'bn-BD' : 'en-US', { minimumIntegerDigits: 2 });

/** Counts down to a fixed moment sent by the server. It never restarts per visitor. */
Alpine.data('countdown', (endsAt) => ({
    left: Math.max(0, endsAt - Date.now()),
    init() {
        if (!this.left) return; // already over: a reload would only repeat
        const timer = setInterval(() => {
            this.left = Math.max(0, endsAt - Date.now());
            if (!this.left) { clearInterval(timer); location.reload(); }
        }, 1000);
    },
    part(unit) {
        const s = Math.floor(this.left / 1000);
        return digits.format({ d: Math.floor(s / 86400), h: Math.floor(s / 3600) % 24, m: Math.floor(s / 60) % 60, s: s % 60 }[unit]);
    },
}));

/** Closing a notice is remembered in a cookie so the server can leave it out. */
Alpine.data('notice', (id) => ({
    open: true,
    close() {
        const saved = document.cookie.match(/aia_closed_notices=([^;]*)/)?.[1] ?? '';
        document.cookie = `aia_closed_notices=${[saved, id].filter(Boolean).join('.')};path=/;max-age=2592000;samesite=lax`;
        this.open = false;
    },
}));

/** Certificate code field. Accepts pasted codes with or without dashes. */
Alpine.data('verifyForm', (base, messages) => ({
    code: '', error: '', busy: false,
    submit() {
        const raw = this.code.toUpperCase().replace(/[^A-Z0-9]/g, '');
        const match = raw.match(/^AIA([A-Z0-9]{4})([A-Z0-9]{4})$/);
        this.error = raw ? (match ? '' : messages.invalid) : messages.empty;
        if (this.error) return this.$refs.input.focus();
        this.busy = true;
        location.href = `${base}/AIA-${match[1]}-${match[2]}`;
    },
}));

/**
 * Prototype form: checks fields, shows loading, then success. Nothing is sent.
 * options: { messages, fail, go }. go = id of a real form to submit afterwards.
 */
Alpine.data('demoForm', ({ messages, fail = false, go = null }) => ({
    errors: {}, state: 'idle', fail,
    problem(el) {
        const value = el.type === 'checkbox' ? el.checked : el.type === 'radio' ? !!this.$refs.form.querySelector(`[name="${el.name}"]:checked`) : el.value.trim();
        if (el.required && !value) return { checkbox: messages.check, radio: messages.pick, 'select-one': messages.pick }[el.type] ?? messages.required;
        if (value && el.type === 'email' && !/^\S+@\S+\.\S{2,}$/.test(value)) return messages.email;
        if (value && el.type === 'tel' && value.replace(/\D/g, '').length < 8) return messages.phone;
        if (value && el.dataset.rule === 'password' && value.length < 8) return messages.password;
        return '';
    },
    check(el) { if (this.errors[el.name]) this.errors[el.name] = this.problem(el); },
    submit() {
        const fields = [...this.$refs.form.elements].filter((el) => el.name);
        this.errors = Object.fromEntries(fields.map((el) => [el.name, this.problem(el)]).filter(([, e]) => e));
        const first = fields.find((el) => this.errors[el.name]);
        if (first) return first.focus();
        this.state = 'busy';
        setTimeout(() => {
            if (this.fail) { this.fail = false; this.state = 'failed'; return; }
            if (go) return document.getElementById(go).submit();
            this.state = 'done';
            setTimeout(() => { this.$refs.done.focus({ preventScroll: true }); this.$refs.done.scrollIntoView({ block: 'center' }); }, 60);
        }, 700);
    },
    again() { this.state = 'idle'; this.$nextTick(() => this.$refs.form.reset()); },
}));

/** Course search and filters. Works on the rows already in the page and keeps the address in step. */
Alpine.data('courseFilter', () => ({
    f: { q: '', category: '', level: '', format: '', taught: '', price: '' }, count: 0,
    init() {
        const params = new URLSearchParams(location.search);
        for (const key in this.f) this.f[key] = params.get(key) ?? '';
        this.apply();
        this.$watch('f', () => this.apply());
    },
    get active() { return Object.entries(this.f).filter(([k, v]) => k !== 'q' && v).length; },
    apply() {
        const words = this.f.q.toLowerCase().split(/\s+/).filter(Boolean);
        this.count = 0;
        this.$root.querySelectorAll('[data-course]').forEach((row) => {
            const d = row.dataset;
            const show = words.every((w) => d.text.includes(w)) && ['category', 'level', 'format', 'taught', 'price'].every((k) => !this.f[k] || this.f[k] === d[k]);
            row.hidden = !show;
            this.count += show;
        });
        const params = new URLSearchParams(Object.entries(this.f).filter(([, v]) => v));
        history.replaceState(null, '', params.size ? `?${params}` : location.pathname);
    },
    clear() { for (const key in this.f) this.f[key] = ''; },
}));

/** Copy text to the clipboard and say so. */
Alpine.data('copy', (text) => ({
    done: false,
    async run() {
        try { await navigator.clipboard.writeText(text); } catch {
            const area = Object.assign(document.createElement('textarea'), { value: text });
            document.body.append(area); area.select(); document.execCommand('copy'); area.remove();
        }
        this.done = true;
        setTimeout(() => (this.done = false), 2000);
    },
}));

/** Assignment upload. Checks the file in the browser. The file itself is never sent. */
Alpine.data('upload', (messages) => ({
    file: null, error: '', busy: false, done: 0, over: false,
    take(file) {
        if (!file) return;
        this.error = !/\.(pdf|docx|jpe?g|png)$/i.test(file.name) ? messages.type : file.size > 10485760 ? messages.size : '';
        this.file = this.error ? null : file;
    },
    send() {
        if (!this.file) { this.error ||= messages.none; return; }
        this.busy = true;
        const timer = setInterval(() => {
            this.done += 20;
            if (this.done >= 100) { clearInterval(timer); this.$el.submit(); }
        }, 180);
    },
}));

/** Lesson page: a stand-in video with real controls, notes, tabs and the assistant sheet. */
Alpine.data('lesson', ({ key, length, start }) => ({
    length, time: start, playing: false, speed: 1, note: '', sheet: false, top: 0,
    side: new URLSearchParams(location.search).has('assistant') ? 'assistant' : 'lessons',
    tab: matchMedia('(min-width: 64rem)').matches ? 'notes' : 'lessons',
    init() {
        const saved = JSON.parse(sessionStorage.getItem(`lesson-${key}`) ?? 'null');
        if (saved) { this.time = saved.time; this.note = saved.note; }
        setInterval(() => {
            if (!this.playing) return;
            this.time = Math.min(this.length, this.time + this.speed);
            if (this.time >= this.length) this.playing = false;
            this.save();
        }, 1000);
        if (this.side === 'assistant' && matchMedia('(max-width: 63.99rem)').matches) this.$nextTick(() => this.openAssistant());
    },
    clock: (s) => `${Math.floor(s / 60)}:${String(Math.floor(s % 60)).padStart(2, '0')}`,
    toggle() { if (this.time >= this.length) this.time = 0; this.playing = !this.playing; },
    seek(t) { this.time = Math.max(0, Math.min(this.length, t)); this.save(); },
    save() { sessionStorage.setItem(`lesson-${key}`, JSON.stringify({ time: this.time, note: this.note })); },
    stamp() { this.note += `${this.note ? '\n' : ''}[${this.clock(this.time)}] `; this.save(); document.getElementById('note').focus(); },
    move(step) {
        const tabs = [...this.$el.querySelectorAll('[role=tab]')].filter((t) => t.offsetWidth);
        const next = tabs[(tabs.indexOf(document.activeElement) + (document.dir === 'rtl' ? -step : step) + tabs.length) % tabs.length];
        next.click(); next.focus();
    },
    openAssistant() {
        const gap = this.$refs.video.getBoundingClientRect().top - document.querySelector('header').offsetHeight;
        if (gap > 0) scrollBy({ top: gap, behavior: 'instant' }); // bring the video to the top first
        this.top = Math.min(this.$refs.video.getBoundingClientRect().bottom, innerHeight * 0.55);
        this.sheet = true;
        this.$nextTick(() => document.getElementById('shut-assistant').focus());
    },
    closeAssistant() { this.sheet = false; this.$refs.opener.focus(); },
}));

/** AI Learning Assistant. Scripted. The key is looked at once and thrown away. */
Alpine.data('assistant', ({ start, providers, q, a, other }) => ({
    providers, provider: Object.keys(providers)[0], problem: '', busy: false, asking: false, messages: [], thinking: false,
    view: { connected: 'chat', error: 'chat', invalid: 'invalid', credit: 'credit' }[start] ?? (sessionStorage.getItem('assistant-on') ? 'chat' : 'connect'),
    init() { if (start === 'error') this.messages.push({ q: q[0], a: '', failed: true }); },
    get left() { return q.filter((text) => !this.messages.some((m) => m.q === text)); },
    connect() {
        const typed = this.$refs.key.value.trim();
        this.$refs.key.value = '';
        this.problem = typed ? '' : this.$el.querySelector('[data-empty]').dataset.empty;
        if (!typed) return this.$refs.key.focus();
        const next = { bad: 'invalid', credit: 'credit' }[typed.toLowerCase()] ?? 'chat';
        this.busy = true;
        setTimeout(() => {
            this.busy = false; this.view = next;
            if (next === 'chat') sessionStorage.setItem('assistant-on', '1'); // only the fact that it is on
        }, 900);
    },
    reset() { sessionStorage.removeItem('assistant-on'); this.asking = false; this.messages = []; this.view = 'connect'; },
    send(text) {
        text = text.trim();
        if (!text || this.thinking) return;
        this.$refs.ask.value = '';
        this.messages.push({ q: text, a: '', failed: false });
        this.answer(this.messages.length - 1);
    },
    again(i) { this.messages[i].failed = false; this.answer(i); },
    answer(i) {
        this.thinking = true;
        const end = () => this.$nextTick(() => (this.$refs.log.scrollTop = this.$refs.log.scrollHeight));
        end();
        setTimeout(() => {
            this.thinking = false;
            this.messages[i].a = a[q.indexOf(this.messages[i].q)] ?? other;
            end();
        }, 1100);
    },
}));

/** Contact buttons step aside when they would cover a control. */
Alpine.data('contactButtons', () => ({
    clear: true,
    init() {
        let timer;
        const check = () => {
            const box = this.$el.getBoundingClientRect();
            this.clear = ![...document.querySelectorAll('main :is(.btn, input, select, textarea), [data-keep-clear]')].some((el) => {
                const r = el.getBoundingClientRect();
                return r.width && r.left < box.right && r.right > box.left && r.top < box.bottom && r.bottom > box.top;
            });
        };
        const soon = () => { clearTimeout(timer); timer = setTimeout(check, 80); };
        ['scroll', 'resize', 'load', 'click'].forEach((name) => addEventListener(name, soon, { passive: true }));
        new ResizeObserver(soon).observe(document.body); // content that opens or loads later
        soon();
    },
}));

/** Admin: modules and lessons of a course. The whole tree is sent as JSON on save. */
Alpine.data('curriculum', (start) => {
    let key = 0;
    const text = () => ({ en: '', bn: '', ar: '', zh: '' });
    const plain = new Intl.NumberFormat(document.documentElement.lang === 'bn' ? 'bn-BD' : 'en-US');
    return {
        lang: 'en', busy: false, text, count: (n) => plain.format(n),
        modules: start.map((m) => ({ ...m, key: ++key, lessons: m.lessons.map((l) => ({ ...l, key: ++key })) })),
        focusLast(root) { this.$nextTick(() => [...root.querySelectorAll('input.field')].at(-1)?.focus()); },
        addLesson(m) { m.lessons.push({ title: text(), free: false, key: ++key }); this.focusLast(this.$root.querySelector(`[data-module="${m.key}"] ul`)); },
        addModule() { this.modules.push({ title: text(), assignment: null, lessons: [], key: ++key }); this.focusLast(this.$root.querySelector('ol')); },
        move(list, i, by, button) { const [item] = list.splice(i, 1); list.splice(i + by, 0, item); this.$nextTick(() => button.focus()); },
    };
});

/** Split-flap effect: each code turns once when the page opens. */
function turnFlaps() {
    const letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    document.querySelectorAll('.flap').forEach((flap, i) => {
        const span = flap.firstElementChild;
        const final = span.textContent;
        let turns = 3 + (i % 3) + Math.floor(i / 6);
        const step = () => {
            span.textContent = turns ? letters[Math.floor(Math.random() * 26)] : final;
            flap.classList.remove('is-turning');
            void flap.offsetWidth;
            flap.classList.add('is-turning');
            if (turns--) setTimeout(step, 95);
        };
        step();
    });
}
if (!still) turnFlaps();

/* Native dialogs: data-dialog="id" opens, data-close closes, a click outside closes. */
document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-dialog]');
    const ask = event.target.closest('[data-confirm]');
    const tell = event.target.closest('[data-tell]');
    if (ask || tell) {
        const box = document.getElementById('confirm');
        const say = ask ? JSON.parse(ask.dataset.confirm) : { title: tell.dataset.tell, body: '' };
        const form = box.querySelector('form');
        box.querySelector('#confirm-title').textContent = say.title;
        box.querySelector('#confirm-body').textContent = say.body;
        box.querySelector('#confirm-ok').textContent = say.ok ?? '';
        box.querySelector('#confirm-ok').hidden = !ask;
        form.action = say.action ?? '';
        form.elements._method.value = say.method ?? 'POST';
        return box.showModal();
    }
    if (opener) document.getElementById(opener.dataset.dialog)?.showModal();
    if (event.target.closest('[data-close]') || event.target.matches('dialog')) event.target.closest('dialog')?.close();
});
document.querySelectorAll('dialog[data-autoopen]').forEach((dialog) => dialog.showModal());

Alpine.start();
