/*
 * PROTOTYPE ONLY. Saves every page as plain HTML so the prototype runs on GitHub Pages, without PHP.
 *   node scripts/static/export.mjs https://user.github.io/repo [folder]
 * Each role gets its own copy: guest at /, the others at /as-student/, /as-admin/ and so on.
 * An address with a query is saved under /q/. static.js stands in for the server on form posts.
 */
import { spawn } from 'node:child_process';
import { cpSync, mkdirSync, readdirSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';

const site = process.argv[2].replace(/\/$/, '');
const out = process.argv[3] ?? 'static-demo';
const base = new URL(site).pathname.replace(/\/$/, '');
const roles = ['guest', 'student', 'completed', 'affiliate', 'admin'];
const langs = ['', '/bn', '/ar', '/zh'];
const isCart = (path) => /^(\/(bn|ar|zh))?\/(cart|checkout|order\/)/.test(path);

const ports = [8201, 8202, 8203, 8204];
const servers = ports.map((port) => spawn('php', ['-d', 'opcache.enable_cli=1', '-S', `127.0.0.1:${port}`, '../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php'], {
    cwd: 'public', stdio: 'ignore', env: { ...process.env, STATIC_URL: site, SESSION_DRIVER: 'cookie', APP_DEBUG: 'false' },
}));
process.on('exit', () => servers.forEach((s) => s.kill()));
await new Promise((r) => setTimeout(r, 1500));

/** Splits a site address into role, path and the query that changes the page. */
function read(url, role) {
    const u = new URL(url, site);
    let path = u.pathname.slice(base.length).replace(/\/$/, '') || '/';
    const query = new URLSearchParams(u.search);
    role = roles.includes(query.get('as')) ? query.get('as') : role;
    query.delete('as');
    if (query.get('notices') === 'image') query.delete('notices');
    const country = { BD: '/bn', SA: '/ar' }[query.get('country')] ?? '';
    if (country && !/^\/(bn|ar|zh)(\/|$)/.test(path)) path = country + (path === '/' ? '' : path);
    query.delete('country'); // the server would redirect to this language
    if (query.get('campaign') === 'on') query.delete('campaign');
    [...query].forEach(([k, v]) => v === '' && query.delete(k));
    // Buying looks the same for everyone who is signed in.
    if (isCart(path) && ['completed', 'affiliate'].includes(role)) role = 'student';
    return { role, path, query, hash: u.hash };
}
const slug = (query) => [...query].sort().map(([k, v]) => `${k}-${v}`).join('_').replace(/[^\w.-]/g, '-');
const folder = ({ role, path, query }) => [role === 'guest' ? '' : `as-${role}`, path.slice(1), query.size ? `q/${slug(query)}` : ''].filter(Boolean).join('/');
const href = (p) => `${base}/${folder(p)}${folder(p) ? '/' : ''}${p.query.size ? `?${p.query}` : ''}${p.hash}`;

const seen = new Set();
const queue = [];
function add(p) {
    const key = folder(p);
    if (!seen.has(key)) { seen.add(key); queue.push({ ...p, key }); }
}

async function get(port, target, jar) {
    for (let hop = 0; hop < 5; hop++) {
        const res = await fetch(`http://127.0.0.1:${port}${target}`, { redirect: 'manual', headers: { cookie: [...jar].map(([k, v]) => `${k}=${v}`).join('; ') } });
        res.headers.getSetCookie().forEach((c) => { const [k, v] = c.split(';')[0].split(/=(.*)/s); jar.set(k, v); });
        if (res.status < 300 || res.status > 399) return res;
        const to = new URL(res.headers.get('location'));
        target = to.pathname.slice(base.length) + to.search || '/';
    }
    throw new Error('too many redirects');
}

const decode = (s) => s.replace(/&amp;/g, '&').replace(/&#0?39;/g, "'").replace(/&quot;/g, '"');
const problems = [];

async function save(port, page) {
    const jar = new Map();
    const params = new URLSearchParams(page.query);
    params.set('as', page.role);
    const bought = isCart(page.path) && page.query.get('add');
    if (bought && page.path.includes('/order/')) await get(port, `${page.path.replace(/\/order\/.*/, '/checkout')}?add=${bought}&as=${page.role}`, jar);
    const res = await get(port, `${page.path}?${params}`, jar);
    let html = await res.text();
    if (res.status !== 200) return problems.push(`${res.status} ${page.key}`);

    html = html.replace(/<(a|form)\b[^>]*>/g, (tag) => tag.replace(/\s(href|action)="([^"]*)"/, (all, name, value) => {
        const url = decode(value);
        if (!url.startsWith(site)) return all;
        const link = read(url, page.role);
        if (bought && isCart(link.path) && !link.query.has('add') && !link.path.endsWith('/remove') && !link.path.endsWith('/coupon')) link.query.set('add', bought);
        if (name === 'action') return ` action="${base}${link.path}"`; // static.js works out the rest
        add(link);
        return ` href="${href(link).replace(/&/g, '&amp;')}"`;
    }));
    for (const [, key] of html.matchAll(/name="add" value="([^"]+)"/g)) add(read(`${site}${page.lang}/cart?add=${key}`, page.role));
    if (bought && page.path.endsWith('/checkout')) add(read(`${site}${page.lang}/order/success?add=${bought}`, page.role));
    if (html.includes('x-data="upload(')) add(read(`${site}${page.path}?state=submitted`, page.role));

    html = html.replace(/\n[ \t]+/g, '\n');
    const info = JSON.stringify({ base, role: page.role, lang: page.lang, path: page.path, add: bought || null });
    html = html
        .replace(/<link[^>]*rel="(alternate|canonical)"[^>]*>/g, '')
        .replace(/<input type="hidden" name="_token"[^>]*>/g, '')
        .replace(/(href|src)="\/(?=favicon)/g, `$1="${base}/`)
        .replace('</head>', `<meta name="robots" content="noindex"><script>window.demo=${info}</script><script src="${base}/static.js" defer></script></head>`);
    const file = join(out, page.key, 'index.html');
    mkdirSync(dirname(file), { recursive: true });
    writeFileSync(file, html);
}

rmSync(out, { recursive: true, force: true });
mkdirSync(out, { recursive: true });
for (const lang of langs) {
    for (const role of roles) {
        add(read(`${site}${lang}/`, role));
        if (role !== 'guest') add(read(`${site}${lang}/${role === 'admin' ? 'admin' : 'student'}`, role));
    }
    ['/verify/TKA-0000-0000', '/cart', '/cart?state=empty', '/student/orders?as=student', '/maintenance'].forEach((p) => add(read(`${site}${lang}${p}`, 'guest')));
    add(read(`${site}/prototype${lang ? `?lang=${lang.slice(1)}` : ''}`, 'guest'));
}

let done = 0;
await Promise.all(ports.flatMap((port) => [port, port]).map(async (port) => {
    let idle = 0;
    while (idle < 40) { // another worker may still find new links
        const page = queue.shift();
        if (!page) { idle++; await new Promise((r) => setTimeout(r, 50)); continue; }
        idle = 0;
        page.lang = page.path.match(/^\/(bn|ar|zh)(?=\/|$)/)?.[0] ?? '';
        try { await save(port, page); } catch (e) { problems.push(`${e.message} ${page.key}`); }
        if (++done % 500 === 0) console.log(done, 'saved,', queue.length, 'waiting');
    }
}));

for (const name of ['build', 'brand', 'demo', 'favicon.svg']) cpSync(join('public', name), join(out, name), { recursive: true });
for (const name of readdirSync(join(out, 'build/assets')).filter((f) => f.endsWith('.css'))) { // fonts sit under the site folder
    const file = join(out, 'build/assets', name);
    writeFileSync(file, readFileSync(file, 'utf8').replace(/url\((["']?)\/build\//g, `url($1${base}/build/`));
}
cpSync('scripts/static/static.js', join(out, 'static.js'));
writeFileSync(join(out, '.nojekyll'), '');
writeFileSync(join(out, 'robots.txt'), 'User-agent: *\nDisallow: /\n');
// GitHub Pages shows this for unknown addresses. A certificate code that does not exist gets the "not found" result.
const res = await get(ports[0], '/this-page-does-not-exist', new Map());
writeFileSync(join(out, '404.html'), (await res.text()).replace(/<head>/, `<head><script>(function(){var b=${JSON.stringify(base)},p=location.pathname,m=p.match(/(.*\\/verify)\\/(TKA-\\w{4}-\\w{4})\\/?$/);if(m&&m[2]!=='TKA-0000-0000')location.replace(m[1]+'/TKA-0000-0000/?code='+m[2]);else if(p.includes('/q/'))location.replace(p.split('/q/')[0]+'/')})()</script>`));

console.log(done, 'pages,', problems.length, 'problems');
problems.slice(0, 30).forEach((p) => console.log(' ', p));
process.exit(problems.length ? 1 : 0);
