# Replace before launch

Nothing here is a real fact. Text in `[brackets]` is also visible on the pages.

| What | Where |
|---|---|
| Every price in taka | `resources/prototype/prices.php` (free events: `events.php`) |
| Campaign and notice dates and text | `resources/prototype/campaigns.php`, `notices.php` |
| Phone, email, address, WhatsApp, Messenger, Facebook, YouTube, Instagram, simulator addresses | `config/academy.php` |
| Weeks, lessons, teaching language of each course | `resources/prototype/courses.php` |
| Curriculum and assignments of each course | `lang/*/course-sabre-master-class.php`, `resources/prototype/course-details.php` |
| Class start date, access period, instructor, rating, reviews, preview video | Course page |
| Master class and event dates, seats, topics | `master-classes.php`, `events.php` |
| Team names, roles, photos | `resources/prototype/team.php` |
| Success stories and quotes | `stories.php`, `lang/*/home.php` |
| Ebook page counts and previews, resource files | `ebooks.php`, `resources.php` |
| Refund period, commission rate, response times, office hours | `faq.php`, `policies.php`, `lang/source/info.txt` |
| Privacy Policy, Terms, Refund Policy (needs a lawyer) | `resources/prototype/policies.php` |
| Names of the people who sign certificates, and their signatures | Certificate sheet, `lang/source/student.txt` |
| All photos (each empty slot says what belongs there and its size) | `<x-photo>` |
| Student, order and affiliate samples | `student.php`, `admin.php` |

Also replace:
- Thumbnail drawings, if you want photos or your own posters (admin, each product).
- Demo videos: every "Watch the demo" button without a link shows a sample message.
- Sample Zoom and Google Meet links, and the three sample student notices.
- Notice posters `public/demo/offer-en.webp`, `offer-bn.webp`, `student-module.webp`.
- Buyer details `student@example.com` and `01700000000` (they come from the signed-in account).

## Confirm with the owner
- Legal text: the copying warning (`student.guard.*`) and the terms. Ask a lawyer.
- One-day master classes are a separate product from the GDS courses named "Master Class".
- Teaching language of each course.

## Needs a native speaker
Arabic and Chinese on every page.

## English only for now
Blog articles, success story text, policies, ebook previews, and in Arabic and Chinese the full content of courses other than Sabre Master Class. The page says so where it happens.
