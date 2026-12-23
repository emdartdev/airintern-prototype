# Air Intern Academy

Clickable website prototype. Needs PHP 8.3 or newer, Composer and Node 22 or newer. No database.

```bash
composer setup
```

```bash
php artisan serve
```

Open http://localhost:8000. Bangla is at `/bn`, Arabic at `/ar`, Chinese at `/zh`.
Start at `/prototype`: it links every screen and state. `/design-system` shows colors, type and components.
The "Prototype" button at the bottom of each page switches role, campaign and notices.

Before launch: `design/PLACEHOLDERS.md` and `design/HANDOFF.md`.

## Online demo

https://emdartdev.github.io/airintern-prototype/ (all screens: `/prototype/`)

GitHub Pages cannot run PHP, so the demo is a saved HTML copy of every page on the `gh-pages` branch. Changes made in it are not saved. To rebuild it into `static-demo/`:

```bash
npm run build && node scripts/static/export.mjs https://emdartdev.github.io/airintern-prototype
```

Then push the contents of `static-demo/` to `gh-pages`.
