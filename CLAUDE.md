# Tiketo Academy

Website UI and clickable prototype for an online travel and aviation academy in Bangladesh. It becomes the production Laravel site, and the design system guides a Flutter app. Current state and page list: `design/PLAN.md`. Read it first when resuming.

## Rules
- Spell the brand exactly "Tiketo Academy". Code and comments in English. Talk to the owner in simple Bangla.
- UI only: no database, real login, payment or AI calls. Never store, log or send an API key.
- Laravel, Blade components, Tailwind, Alpine, Vite. No React, Vue or paid UI kits.
- Phone first: design at 360px, then 768, 1024, 1440. No sideways page scroll. WCAG 2.2 AA, touch targets 44px or more.
- Look at every page in a real browser at 360 and 1440, plus one Arabic page, before calling it done.

## Where things live
- Tokens: `resources/css/tokens.css` only. Then run `npm run tokens` to refresh `design/tokens.json`.
- Sample content: `resources/prototype/*.php`, read only through `App\Prototype\Content` (`$content` in every view). Prices only in `prices.php`.
- Words: edit `lang/source/*.txt`, then `composer lang`. Older files (`ui`, `home`, `course`, `courses`, `pages`) are edited in `lang/{en,bn,ar,zh}`. All four must have the same keys (a test checks this).
- Links: `lroute('name')`, never `route()`. Numbers `num()`, counts `tcount()`, dates `ldate()`.
- Text in content files: `t4(en, bn, ar, zh)`. Price inside a sentence: `taka()`.
- Student progress: `App\Prototype\Learner`. Admin changes (session): `AdminStore`; admin lists and forms: `AdminSections`.
- Every screen: `/prototype` (add new screens to `resources/prototype/screens.php`). Components: `/design-system`. Go-live notes: `design/HANDOFF.md`, `design/PLACEHOLDERS.md`.
- Navigation: `App\Prototype\Navigation`. Contact links and simulator addresses: `config/academy.php`.
- Role, campaign and notice state: `App\Prototype\State` (`$state` in views).
- Thumbnails: `<x-thumb>` shows the uploaded image or a drawing from `resources/svg/thumbs` (made by `scripts/thumbs.py`, mapped in `resources/prototype/art.php`). Demo video: `<x-demo>`. Uploads go to `public/uploads` (not in git).
- Paid content sits inside `.protected`, with `<x-watermark>` on videos and one `<x-guard>` per page. Meeting and recording links are printed only on student pages of people who own the item.
- First-visit language by country: `ChooseLanguage` middleware and `config/academy.php`. Test with `?country=BD`.
- Icons: Lucide SVGs in `resources/svg/icons`, used with `<x-icon>`. Logo: `<x-logo>` (`reversed` on ink).

## Design
- The idea is airport wayfinding: strong contrast, direct labels, obvious next step, short codes. Not a travel-booking site.
- Yellow (`sign`) is for main buttons and key wayfinding only, always with ink text. Blue (`runway`) is links, focus, progress, selected.
- B612 Mono only for real codes and commands, always left-to-right (`.code`).
- Bangla text is Hind Siliguri only; Bangla digits use 'Bangla Digits' (Noto Sans Bengali, 10 glyphs) because Hind's ১ is hard to read.
- No letter spacing on Bangla or Arabic. Logical CSS (`ms-`, `ps-`, `start-`) so Arabic mirrors. Directional icons take `flip`.
- Avoid gradients, glass, blobs, rows of identical icon cards, uppercase labels above headings, emoji icons, stock clichés, vague copy.
- Each page type gets its own layout. A photo slot uses `<x-photo>` and says what belongs there.
- Never invent student numbers, ratings, placement rates, partners or awards. Use visible placeholders like "[Student count]". People are "Sample student".

## Commands
`composer setup` once, `php artisan serve` to run, `npm run build` after CSS or JS changes, `php artisan test`. Commit after each phase.
