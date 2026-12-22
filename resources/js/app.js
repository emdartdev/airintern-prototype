import Alpine from 'alpinejs';

const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
const digits = new Intl.NumberFormat(document.documentElement.lang === 'bn' ? 'bn-BD' : 'en-US', { minimumIntegerDigits: 2 });

/** Counts down to a fixed moment sent by the server. It never restarts per visitor. */
Alpine.data('countdown', (endsAt) => ({
    left: Math.max(0, endsAt - Date.now()),
    init() {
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
            this.$nextTick(() => { this.$refs.done.focus({ preventScroll: true }); this.$refs.done.scrollIntoView({ block: 'center' }); });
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
        addEventListener('scroll', () => { clearTimeout(timer); timer = setTimeout(check, 80); }, { passive: true });
        addEventListener('resize', check);
        check();
    },
}));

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
    if (opener) document.getElementById(opener.dataset.dialog)?.showModal();
    if (event.target.closest('[data-close]') || event.target.matches('dialog')) event.target.closest('dialog')?.close();
});
document.querySelectorAll('dialog[data-autoopen]').forEach((dialog) => dialog.showModal());

Alpine.start();
