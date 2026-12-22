# Plan and progress

Status: **Phase 1 built, waiting for the owner's approval.** Do not start phase 2 before it.

Definition of done for a page: four languages, looked at in a browser at 360 and 1440 plus Arabic, no sideways scroll, axe clean, every link goes somewhere, listed here.

## Phase 1: direction
- [x] Project without database, tokens, `design/tokens.json`, self-hosted fonts per language
- [x] Logo (owner's files traced to SVG), icons, core components
- [x] Header, mobile menu, footer, notice bar and popup, contact buttons, prototype bar
- [x] Home, Course details (Sabre Master Class), 404
- [x] Every other route opens a "comes in the next phase" page
- [ ] Owner approval

## Phase 2: public pages
- [ ] Courses list (search, filters, loading, no results, mobile filters)
- [ ] Course details content for the other 11 courses
- [ ] Career track details
- [ ] Master Classes: list, details
- [ ] Webinars & Seminars: list, details, watch recording
- [ ] Simulators: three systems, three plans each
- [ ] Ebooks: list, details with preview, bundle plans
- [ ] Resources
- [ ] All-Access campaign: active, ended
- [ ] Services: overview, 6 details, quote form
- [ ] Study Abroad: coming soon, interest form
- [ ] Career Consultation: booking form
- [ ] Verify Certificate: valid, not found, revoked, invalid format, direct link
- [ ] Affiliate Program
- [ ] Team: list, profile
- [ ] Success Stories: list, story
- [ ] Blog: list, categories, article
- [ ] Contact, FAQ, Privacy, Terms, Refund Policy
- [ ] Cart, Checkout, order result (success, failed, pending)
- [ ] Log in, Sign up, Forgot password, maintenance
- [ ] `/prototype` index and `/design-system`

## Phase 3: student area
- [ ] Dashboard, My Learning, My Ebooks and Resources, My Simulators, Orders, Subscriptions, Profile
- [ ] Course player; AI Learning Assistant as its own component (setup, key states, chat)
- [ ] Assignments (5 states), certificate progress, certificates (A4 landscape print, real QR)
- [ ] Affiliate: locked, active

## Phase 4: admin area
- [ ] Full screens: Notices (live on the public site in the session), Campaigns, Courses, Assignment review, Certificates, Orders
- [ ] Shared list and form pattern: Overview, Ebooks, Resources, Master Classes, Webinars, Simulators, Students, Coupons, Affiliates, Blog, Stories, Team, Services, FAQ, Messages, Settings

## Phase 5: review
- [ ] All widths, all languages, keyboard, contrast, slow phone
- [ ] `design/HANDOFF.md`, placeholder list

## Decisions
- The owner sent a logo during phase 1, so it replaces the planned text wordmark. Header and footer use the light version on ink. The brief's palette is unchanged; the logo navy `#12296F` appears only in the logo.
- Colors added for contrast: `runway-light` for links on ink, `slate` for secondary text, `field` for input borders.
- Overpass has no taka sign, so a 2.5 KB font holds only that character.
- Bangla uses Bangla digits. Arabic and Chinese use Western digits. Codes and GDS commands are always Western.
- In Arabic the contact buttons move to the bottom left, as the layout mirrors. They fade out while they would cover a button or field.
- Closed notices are remembered in a cookie, so the server leaves them out and the page does not jump.
- Campaign and notice dates are fixed (end 31 January 2027). After that date the home page shows the ended state.
- The certificate QR is a drawing until phase 3.
- Prototype bar labels stay in English because visitors never see them.
- Reference site shikhefelo.com (viewed 22 December 2026, one-course landing page). Already shared: dark opening with one yellow action, price card that stays beside the content, "what you get" list, numbered curriculum, FAQ, WhatsApp button. Not taken, because the brief says to avoid it: very round shapes, repeated icon cards, centered phone layout, moving text strip. The owner decides in the phase 1 review whether to move closer.

## Placeholders so far
- Prices (`resources/prototype/prices.php`), weeks and lesson counts (`courses.php`), campaign and notice dates
- Phone, email, address, WhatsApp, Messenger and social links, simulator addresses (`config/academy.php`)
- Course page: class start date, teaching language, access period, instructor, rating, reviews, preview video
- Home: three sample stories and a photo
- Course claims to confirm: live classes are recorded; watching a recording counts towards the certificate; All-Access includes new courses
- Arabic and Chinese need a native speaker's check before launch
