# Handoff

How to turn this prototype into the live Laravel site, and how to reuse the design in Flutter.
Look at `/prototype` for every screen and state and `/design-system` for tokens and components.

## 1. From prototype to production

Views already get their data from a few classes. Replace what is inside each class and keep the array keys, and the views stay as they are.

| Prototype | Holds | In production |
|---|---|---|
| `App\Prototype\Content` | Courses, events, ebooks, prices, notices, campaign | Eloquent queries that return the same keys |
| `App\Prototype\Learner` | Progress, assignments, certificates of the sample student | Services that read the signed-in user |
| `App\Prototype\Cart` | Cart and coupon in the session | Keep the session cart, check prices again on the server |
| `App\Prototype\AdminStore` | Admin changes in the session | Delete it; each section saves to its model |
| `App\Prototype\AdminSections` | Columns, fields and actions of each admin list | Keep it, or move each section to its own controller |
| `App\Prototype\State` | Role, campaign and notice switches | Delete it; use `Auth`, roles and real dates |
| `RequireRole` middleware | Sends guests to log in | Laravel auth plus a role check |
| `x-form` (`demoForm`) | Shows loading, success and error without sending | Real form request with the same fields and messages. Admin forms already post and validate on the server |

Delete before launch: `views/components/prototype`, `views/prototype`, `PrototypeController`, `PrototypeParams`, `resources/prototype/screens.php`, the prototype routes at the end of `routes/web.php`, and `<x-prototype.bar />` in `layout.blade.php`. Also remove the `?state=`, `?assistant=` and `?form=` checks (search for `request('state')`, `query('state')`, `request('assistant')`, `request('form')`).

### Needs real work
- **Payments:** bKash, Nagad and card. Open a course only after the server confirms the payment. The result page has success, failed and pending.
- **AI Learning Assistant:** the student uses their own key. Encrypt it, never log it, never send it back to the browser, and call the provider from the server. The prototype keeps no key at all. Answers now are scripted samples in `lang/source/student.txt`.
- **Video:** protected streaming, with the watched share saved by the server. The certificate rule needs it.
- **Files:** virus scan, size and type check on the server, private storage.
- **Certificates:** codes must be hard to guess. `x-qr` already makes a real QR that opens the verify page.
- **Simulators:** separate sites on subdomains; needs single sign-on.

### Copy protection
A web page cannot stop every screenshot or recording. Use all four layers:
1. **DRM video host** for paid lessons and recordings (Widevine, FairPlay and PlayReady, for example VdoCipher, Mux or Bunny Stream with DRM). Recordings then come out black on most phones and many computers. YouTube links are for demo videos only: anyone with the link can watch and share them.
2. **Marks.** `<x-watermark>` shows the buyer on the page. Also let the video host burn the same text into the stream, and stamp name, email, mobile number and licence number into every ebook and file on the server when it is downloaded.
3. **Access.** Signed video and file URLs that end within minutes, one licence per person, the device limit in `config/academy.php`, and no second stream at the same time. Create a separate Zoom registrant for each student instead of one shared link.
4. **Evidence.** `POST /student/guard` gets each attempt. Store user, licence, device, IP address and time, tell people about it in the privacy policy, and lock an account after repeated attempts.

The Flutter app can block screenshots on Android (`FLAG_SECURE`) and detect recording on iPhone, so consider showing paid videos in the app only. The warning text and the terms need a lawyer in Bangladesh.

### Language by country
`ChooseLanguage` reads the header named in `COUNTRY_HEADER`. Cloudflare sends `CF-IPCountry` for free. Without a CDN, set the header in Nginx with a GeoIP database. Do not let visitors send this header themselves, and do not cache the redirect. The static demo uses the browser's time zone instead.

### Uploads
Images are checked (JPG, PNG, WebP, 4 MB) and get a random name in `public/uploads`. In production, use a storage disk, resize to WebP, and delete replaced files.

## 2. Suggested data models

Text shown in four languages: a JSON column (`{"en": "", "bn": "", "ar": "", "zh": ""}`), with English as fallback. `Content::localize()` already works this way.

| Model | Main fields | Belongs to / has |
|---|---|---|
| User | name, email, phone, language, role, status | enrolments, orders, certificates |
| Course | slug, code, title*, summary*, category, level, format, taught, weeks, price, status, certificate_min_percent | modules, instructors, related courses |
| Track | a Course with ordered courses | course_track (position) |
| Module | title*, position | course, lessons, assignment |
| Lesson | title*, position, video_id, minutes, is_free | module, resources |
| Enrolment | user, course, source (order, all-access), expires_at | lesson progress |
| LessonProgress | seconds, percent, watched_at | enrolment, lesson |
| LessonNote | body, second | user, lesson |
| Assignment | title*, instructions*, due_days | module |
| Submission | file, status (submitted, review, changes, approved), feedback, reviewed_by | assignment, user |
| Certificate | code, name, completed_at, issued_at, revoked_at, revoked_reason | user, course |
| MasterClass, Event | title*, starts_at, minutes, seats, price, type, recording_url | instructor, registrations |
| Ebook, Resource | title*, summary*, pages, file, price, status | |
| Plan | type (simulator, ebook bundle, all-access), system, months, price | subscriptions |
| Subscription | starts_at, ends_at, status | user, plan |
| Order, OrderItem | number, total, discount, method, status, provider_reference | user, coupon, item (polymorphic) |
| Coupon | code, percent, ends_at, enabled, limit | orders |
| Campaign | title*, starts_at, ends_at, enabled, prices | |
| Notice | type, style, title*, text*, link*, route, starts_at, ends_at, enabled, closable | |
| Affiliate | code, rate, payout_method, payout_account, status | clicks, commissions, payouts |
| Commission | amount, status (hold, confirmed, paid) | affiliate, order |
| Message | type (contact, consultation, quote, abroad), name, email, phone, body, status | |
| Post, Story, Person, Faq, Service | text fields*, status, position | |
| Setting | contact details, chat links, languages, simulator addresses | |

`*` = one text per language. Save times in UTC and show them in Asia/Dhaka.

Certificate rule: at least 95% of videos watched, every assignment submitted, every assignment approved. Every live class is recorded, and watching the recording counts as watching the lesson (owner's decision, 23 December 2026). In the prototype it is `Learner::PASS`.

All-Access rule: an active plan opens every published course, including courses added after the purchase, until the plan ends (owner's decision, 23 December 2026). So check the plan when a student opens a course; do not copy a fixed list of courses at purchase.

## 3. Components

All in `resources/views/components`. Each file starts with a comment that explains it.

| Group | Components |
|---|---|
| Page | `layout` (`bare` = no public header or footer), `site.header`, `site.menu`, `site.footer`, `site.languages`, `site.contact-buttons`, `site.notice-bar`, `site.notice-popup`, `auth`, `english-note` |
| Basics | `button`, `go`, `icon`, `logo`, `price`, `status`, `progress`, `photo`, `copy`, `sample` |
| Forms | `form`, `field`, `plan-choice`, `verify-form` |
| Academy | `code-tile`, `course-row`, `date-block`, `cover`, `countdown`, `buy-action`, `order-lines`, `certificate`, `certificate-sheet`, `qr` |
| Student | `student-layout`, `student-nav`, `lesson-list`, `requirements`, `work-status`, `assistant` |
| Admin | `admin.layout`, `admin.nav`, `admin.form`, `admin.input`, `admin.languages`, `admin.cell`, `admin.badge`, `admin.confirm`, `admin.doing` |

`<x-assistant>` works alone or beside a video. Alpine code for all of them is in `resources/js/app.js`.

To add an admin section: add it to `GROUPS`, `ICONS` and `get()` in `AdminSections`, and its names to `lang/source/admin.txt`.

## 4. Words

Edit `lang/source/*.txt` (one line: key, en, bn, ar, zh), then run `composer lang`. The older files `ui`, `home`, `course`, `courses`, `pages` and `course-sabre-master-class` in `lang/{locale}` are edited directly. A test checks that all four languages have the same keys.

## 5. Flutter

Read `design/tokens.json`. It is made from `resources/css/tokens.css` by `npm run tokens`, so change the CSS file, never the JSON.

| Token | Flutter |
|---|---|
| `color.*` | `ColorScheme`: primary = sign, onPrimary = ink, secondary = runway, surface = white, error = error. Put the rest in a `ThemeExtension` |
| `type_default`, `type_bn`, `type_ar`, `type_zh` | One `TextTheme` per language: font, line height, weight |
| `text.*` | rem × 16. For `clamp()` use the first value on phones and the last on tablets |
| `radius.*`, `spacing.*`, `duration.*` | Constants; 1rem = 16 |
| `shadow.float` | Two `BoxShadow`s, only for things that float |

| Web | Flutter |
|---|---|
| `button` primary / outline | `FilledButton` / `OutlinedButton`, minimum height 48 |
| `field`, `admin.input` | `TextFormField` with `helperText` and `errorText` |
| `form` states | `Form` with idle, busy, done, failed |
| `status`, `work-status` | Small `Container` with icon and text |
| `progress` | `LinearProgressIndicator` with a 95% mark drawn on top |
| `course-card` | `Card` with a 16:9 image, in a `GridView` on tablets |
| `watermark` | `AnimatedPositioned` texts in a `Stack` above the player |
| `course-row` | `ListTile` with the thumbnail as `leading` |
| `code-tile` | `Container` in B612 Mono inside `Directionality.ltr` |
| `plan-choice` | `RadioListTile` list and one button |
| `student-nav` | Bottom bar with Dashboard, Learning, Certificates, More |
| `assistant` on a phone | `DraggableScrollableSheet` under the video. Keep the player outside it so the position is kept |
| `notice-bar`, `notice-popup` | `MaterialBanner`, `AlertDialog` |
| `route` steps | `CustomPaint` line with circles, or `Stepper` with a custom look |
| `certificate` | Open the PDF made by the server |

Arabic: use `EdgeInsetsDirectional` and `AlignmentDirectional`, and mirror arrows. Codes, prices and phone numbers stay left to right. Do not add letter spacing to Bangla or Arabic. Bangla uses Bangla digits; Arabic and Chinese use Western digits.
