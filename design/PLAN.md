# Plan and progress

Status: **all five phases are built.** Waiting for the owner's review. Start at `/prototype`. Next: replace what is in `design/PLACEHOLDERS.md`, then follow `design/HANDOFF.md`.

Definition of done for a page: four languages, looked at in a browser at 360 and 1440 plus Arabic, no sideways scroll, axe clean, every link goes somewhere, listed here.

## Phase 1: direction
- [x] Project without database, tokens, `design/tokens.json`, self-hosted fonts per language
- [x] Logo (owner's files traced to SVG), icons, core components
- [x] Header, mobile menu, footer, notice bar and popup, contact buttons, prototype bar
- [x] Home, Course details (Sabre Master Class), 404
- [x] Placeholder page for later routes (removed in phase 5)
- [x] Owner approval (22 December 2026)

## Phase 2: public pages
- [x] Courses list (search, filters, loading, no results, mobile filters)
- [x] Course details content for the other 11 courses
- [x] Career track details
- [x] Master Classes: list, details
- [x] Webinars & Seminars: list, details, watch recording
- [x] Simulators: three systems, three plans each
- [x] Ebooks: list, details with preview, bundle plans
- [x] Resources
- [x] All-Access campaign: active, ended
- [x] Services: overview, 6 details, quote form
- [x] Study Abroad: coming soon, interest form
- [x] Career Consultation: booking form
- [x] Verify Certificate: valid, not found, revoked, invalid format, direct link
- [x] Affiliate Program
- [x] Team: list, profile
- [x] Success Stories: list, story
- [x] Blog: list, categories, article
- [x] Contact, FAQ, Privacy, Terms, Refund Policy
- [x] Cart, Checkout, order result (success, failed, pending)
- [x] Log in, Sign up, Forgot password, maintenance
- [x] `/prototype` index and `/design-system`

## Phase 3: student area
- [x] Dashboard, My Learning, My Ebooks and Resources, My Simulators, Orders, Subscriptions, Profile
- [x] Course player; AI Learning Assistant as its own component (setup, key states, chat)
- [x] Assignments (5 states), certificate progress, certificates (A4 landscape print, real QR)
- [x] Affiliate: locked, active

## Phase 4: admin area
- [x] Full screens: Notices (live on the public site in the session), Campaigns, Courses, Assignment review, Certificates, Orders
- [x] Shared list and form pattern: Overview, Ebooks, Resources, Master Classes, Webinars, Simulators, Students, Coupons, Affiliates, Blog, Stories, Team, Services, FAQ, Messages, Settings

## Phase 5: review
- [x] All widths, all languages, keyboard, contrast, slow phone
- [x] `design/HANDOFF.md`, placeholder list

## Update: Tiketo Academy (23 December 2026)
- New name and logo everywhere. Certificate codes start with TKA.
- Course directory as cards with thumbnails. Thumbnails and demo videos on courses, master classes, webinars, ebooks and resources, uploaded or linked in the admin.
- Image notices next to text notices (bar or popup), with a separate image for Bangla. Student notices with image, course filter and a popup on the dashboard.
- Zoom, Google Meet and recording links per product and per lesson; students find them under "Live classes and recordings".
- Copy protection: moving name, email and number on videos, marks on every ebook page, warning dialog, attempt log, licences and devices.
- Language by country on the first visit.

## Decisions
- The owner sent a logo during phase 1, so it replaces the planned text wordmark. Header and footer use the light version on ink. The brief's palette is unchanged; the logo navy `#12296F` appears only in the logo.
- Colors added for contrast: `runway-light` for links on ink, `slate` for secondary text, `field` for input borders.
- Overpass has no taka sign, so a 2.5 KB font holds only that character.
- Bangla uses Bangla digits. Arabic and Chinese use Western digits. Codes and GDS commands are always Western.
- In Arabic the contact buttons move to the bottom left, as the layout mirrors. They fade out while they would cover a button or field.
- Closed notices are remembered in a cookie, so the server leaves them out and the page does not jump.
- Campaign and notice dates are fixed (end 31 January 2027). After that date the home page shows the ended state.
- Prototype bar labels stay in English because visitors never see them.
- Reference site shikhefelo.com (viewed 22 December 2026, one-course landing page). Already shared: dark opening with one yellow action, price card that stays beside the content, "what you get" list, numbered curriculum, FAQ, WhatsApp button. Not taken, because the brief says to avoid it: very round shapes, repeated icon cards, centered phone layout, moving text strip. The owner decides in the phase 1 review whether to move closer.

- Student area: progress, assignments and admin changes live in the session. "Undo all admin changes" on the admin overview clears them.
- A course or team member that other content uses cannot be deleted in the admin; it can be set to Draft.
- New courses made in the admin stay drafts, because a public course page needs full content.
- Admin lists are tables from 1280px and blocks below that, so nothing scrolls sideways.
- Watching the recording of a live class counts toward the 95% (owner, 23 December 2026).
- All-Access includes courses added during the access period (owner, 23 December 2026).
- The country decides the language only when the address has no language in it, so shared links never change. The visitor's own choice is remembered.
- The student popup opens on the dashboard only, so it never covers a lesson.
- The guard warns only for actions it can really see. Phone cameras and most screen recorders cannot be seen by a web page.
- Certificate rules in the course editor show the form only. The rule used is `Learner::PASS`.
- `/prototype` and `/design-system` are in English because visitors never see them.

## Placeholders
See `design/PLACEHOLDERS.md`.
