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
