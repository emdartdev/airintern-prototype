/* PROTOTYPE ONLY. Stands in for the server in the static demo. Nothing is sent anywhere. */
(() => {
    const { base, role, lang, path, add } = window.demo;

    // The real site picks the language from the country of the IP address. A static host cannot, so the demo uses the time zone.
    try {
        const inside = document.referrer.startsWith(location.origin + base);
        const zone = Intl.DateTimeFormat().resolvedOptions().timeZone;
        const first = /^Asia\/(Dhaka|Dacca)$/.test(zone) ? '/bn' : /^(Asia\/(Riyadh|Dubai|Qatar|Kuwait|Muscat|Bahrain|Amman|Beirut|Baghdad|Damascus|Aden|Gaza|Hebron)|Africa\/(Cairo|Khartoum|Tripoli|Tunis|Algiers|Casablanca|Nouakchott))$/.test(zone) ? '/ar' : /^Asia\/(Shanghai|Urumqi|Taipei|Hong_Kong|Macau)$/.test(zone) ? '/zh' : '';
        if (inside) localStorage.setItem('tka_language', lang || 'en');
        else if (!lang && role === 'guest' && !location.search && !/^\/(prototype|design-system)/.test(path)) {
            const want = localStorage.getItem('tka_language') ?? (first || '/en');
            if (['/bn', '/ar', '/zh'].includes(want)) { location.replace(`${base}${want}${path === '/' ? '/' : `${path}/`}`); return; }
        }
    } catch { /* storage is off */ }
    const say = {
        '': 'Online demo: changes are not saved here.', '/bn': 'অনলাইন ডেমো: এখানে পরিবর্তন সেভ হয় না।',
        '/ar': 'عرض تجريبي: لا تُحفظ التغييرات هنا.', '/zh': '在线演示：此处不会保存更改。',
    }[lang];
    const need = { '': 'Some fields need attention.', '/bn': 'কয়েকটি ঘর ঠিক করতে হবে।', '/ar': 'بعض الحقول تحتاج إلى تصحيح.', '/zh': '有些字段需要修改。' }[lang];

    /** Same rule as folder() in export.mjs. */
    const address = (to, query = {}, as = role) => {
        if (/\/(cart|checkout|order\/)/.test(to) && ['completed', 'affiliate'].includes(as)) as = 'student';
        const q = new URLSearchParams(Object.entries(query).filter(([, v]) => v));
        const slug = [...q].sort().map(([k, v]) => `${k}-${v}`).join('_').replace(/[^\w.-]/g, '-');
        const parts = [as === 'guest' ? '' : `as-${as}`, to.replace(/^\/|\/$/g, ''), slug && `q/${slug}`].filter(Boolean).join('/');
        return `${base}/${parts}${parts && '/'}${q.size ? `?${q}` : ''}`;
    };
    const go = (url) => { location.href = url; };
    const goOr = (url, other) => fetch(url, { method: 'HEAD' }).then((r) => go(r.ok ? url : other), () => go(other));

    function toast(text) {
        document.getElementById('demo-toast')?.remove();
        const box = Object.assign(document.createElement('p'), { id: 'demo-toast', textContent: text });
        box.setAttribute('role', 'status');
        box.style.cssText = 'position:fixed;inset-inline:1rem;bottom:5rem;z-index:100;margin:auto;width:fit-content;max-width:30rem;padding:.75rem 1.25rem;border-radius:.375rem;background:#0E1B2C;color:#fff;font-weight:700;box-shadow:0 8px 24px rgb(14 27 44/.3)';
        document.body.append(box);
        setTimeout(() => box.remove(), 5000);
    }
    function toastNext(url) { sessionStorage.setItem('demo-toast', say); go(url); }

    function filterRows(form) {
        const q = form.elements.q.value.trim().toLowerCase();
        let left = 0;
        document.querySelectorAll('main tbody tr').forEach((row) => { row.hidden = !row.textContent.toLowerCase().includes(q); row.style.display = row.hidden ? 'none' : ''; left += !row.hidden; });
        if (!left) go(address(path, { q: 'zzz' }));
    }

    function handle(form, button) {
        const to = new URL(form.action, location.href).pathname.slice(base.length);
        const data = new FormData(form);
        if (button?.name) data.set(button.name, button.value);
        dispatchEvent(new Event('pageshow')); // clears the "Saving" state of the forms
        if (form.method !== 'post') {
            if (form.getAttribute('role') === 'search') return filterRows(form);
            const query = Object.fromEntries(data);
            const as = query.as || role;
            delete query.as;
            if (add && /\/order\//.test(to)) query.add = add;
            return go(address(to, query, as));
        }
        if (to === '/prototype/state') {
            const as = data.get('role');
            if (as) return goOr(address(path, {}, as), address(as === 'admin' ? `${lang}/admin` : as === 'guest' ? `${lang}/` : `${lang}/student`, {}, as));
            const query = {};
            if (data.get('notices')) document.cookie = 'tka_closed_notices=; path=/; max-age=0';
            if (data.get('campaign') === 'off') query.campaign = 'off';
            if (['popup', 'bar', 'off'].includes(data.get('notices'))) query.notices = data.get('notices');
            return go(address(`${lang}/`, query, 'guest'));
        }
        if (to.endsWith('/logout')) return go(address(`${lang}/`, {}, 'guest'));
        if (to.endsWith('/cart/remove')) return go(address(`${lang}/cart`));
        const lesson = to.match(/(.*\/learning\/[^/]+)\/(\d+)\/watched$/);
        if (lesson) return goOr(address(`${lesson[1]}/${+lesson[2] + 1}`), address(`${lesson[1]}/certificate`));
        if (/\/student\/assignments\//.test(to)) return go(address(to, { state: 'submitted' }));
        const section = to.match(/(.*\/admin\/[^/]+)/);
        const deletes = data.get('_method') === 'DELETE';
        if (section && !deletes && form.id !== 'confirm' && form.querySelector('input:not([type=hidden]), textarea, select')) {
            const empty = [...form.querySelectorAll('[required]')].filter((el) => !el.value.trim() && el.closest('div')?.offsetParent);
            form.querySelectorAll('[aria-invalid]').forEach((el) => el.removeAttribute('aria-invalid'));
            empty.forEach((el) => el.setAttribute('aria-invalid', 'true'));
            if (empty.length) { empty[0].focus(); return toast(need); }
            if (!/\/settings$/.test(to)) return toastNext(address(section[1]));
        }
        form.closest('dialog')?.close();
        toast(say);
    }

    HTMLFormElement.prototype.submit = function () { handle(this); };
    addEventListener('submit', (event) => { // after Alpine: forms it handles itself are already prevented
        if (event.defaultPrevented) return;
        event.preventDefault();
        handle(event.target, event.submitter);
    });

    const waiting = sessionStorage.getItem('demo-toast');
    if (waiting) { sessionStorage.removeItem('demo-toast'); toast(waiting); }

    const code = new URLSearchParams(location.search).get('code');
    if (code && /^TKA-[A-Z0-9]{4}-[A-Z0-9]{4}$/.test(code)) {
        const walk = document.createTreeWalker(document.querySelector('main'), NodeFilter.SHOW_TEXT);
        while (walk.nextNode()) walk.currentNode.nodeValue = walk.currentNode.nodeValue.replace('TKA-0000-0000', code);
    }
})();
