# CHANGELOG — Online Enrollment

## v2.2-plv-ui — premium portal redesign — 2026-12-05

**Shared design system:** refreshed PLV tokens, fluid headings, the 4/8/12/16/24/32/48 spacing scale, layered surfaces, focus rings, consistent controls/statuses, numeric alignment, reduced-motion handling, and system dark-mode colors. All styling remains in the shared offline stylesheet.

**Portal shell:** replaced repeated authenticated photo banners and crowded horizontal menus with a contextual account bar, grouped administrator/student navigation, active-page semantics, unread badge, account actions, mobile drawer, and student shortcut tabs. Local currentColor icons were added to the SVG sprite. Existing navigation targets and the CSRF-protected logout action are retained.

**Key screens:** redesigned the public landing hero and enrollment timeline; added student enrollment progress and a live subject-selection summary; added document status cards, billing/history surfaces, actionable admin metrics, attention queue, accessible CSS-only charts, and mobile stacked tables with client-side admin search. Document and dashboard summaries use data already loaded by their pages; no queries or schema were added.

**Behavior preserved:** no SQL statements, schema, form names/actions, POST/GET handling, session logic, CSRF/rate-limit checks, upload validation, fees, or unit calculations were changed. Show/hide and core form submissions remain usable without JavaScript; drawer links have a no-JavaScript fallback.

**Workspace limits:** `login.php` is referenced by the landing page but is absent from this checkout, despite the prior v2.1-plv-v8 note; its authentication flow was not invented or changed. Native browser confirmations remain on destructive actions, and submit-button loading/toast replacement was left out to avoid changing submitter behavior or notice flow. PHP was not on PATH, but the XAMPP CLI was available: all changed PHP files passed `php -l`, and `tests/run_tests.php` passed 19/19.

## v2.1-plv-v8 — landing homepage + refined UI + dynamic background + database rename — 2026-12-05

**Landing homepage (new `index.php`):** visitors without an account now
land on a public homepage instead of the login form — hero with the PLV
seal, the Vision line, and a live enrollment status (open/closed + term,
read from the existing `terms`/`app_settings` data; a neutral line when
the database is not there yet), About with the same Vision/Mission lines
as the dashboards, Programs Offered live from `courses_tbl` (the same 10
seeded programs as a static fallback when there is no database),
Admissions with the requirements (Form 137, PSA birth certificate,
2&times;2 photo, valid email) and the five enrollment steps, the latest 3
published announcements (the section hides when there are none), and the
contact band + the shared footer. The page works with no database at
all — every live read is wrapped and falls back, never a PHP error.
**Honest limit kept:** there is no online application form in this
system (applicant self-registration was removed in clean v2.1), so the
page says plainly that student accounts are issued by the Registrar's
Office and its button is "Log In", not "Apply".

**Login moved:** the login form (same form, same rate limiting, same
Show/Hide toggle) now lives at `login.php`. Every redirect and link
that pointed at the login page was updated (`Admin/logcheck.php`,
`student/logcheck.php`, `logout.php`, `forgot.php`, `reset.php`, the
root footer quick links). Logged-in users hitting `index.php` are sent
to their dashboard.

**Refined UI (same PLV blue/gold look):** one spacing scale and one
heading style on the landing sections, card hover lifts matching the
dashboard boxes, program cards with gold code badges, focus states
verified on the new landing nav and buttons. No PHP logic, queries,
fees, contact info, or image sizes changed.

**Dynamic background + enhanced animations (CSS only, offline):**
slow-drifting gradient blobs (sky/blue/gold, 26–32s) on the landing
hero and behind the login card; staggered fade-and-rise hero entrance;
reveal-on-scroll for landing sections (IntersectionObserver, with a
no-JS fallback that leaves content visible); a gently pulsing dot on
the "Enrollment is open" status; smooth scrolling to anchors. All of
it is disabled under `prefers-reduced-motion`. No animation delays any
app content — landing and hero only, plus hover states.

**Database renamed `online_enroll` → `plv_venezuela_enroll`:**
`conn.php` default, `database/schema.sql` (CREATE DATABASE + USE),
`database/migrate.sql` (USE), `README.md`, and these docs. The
`ONLINE_ENROLL_DB_NAME` environment override still works (only the
default changed). Reason: several groups share one XAMPP/phpMyAdmin
and the generic name collides — the reference group's system uses
`online_enroll_v2`. Fresh installs get the new name automatically;
existing installs rename the database in phpMyAdmin (see
`docs/SETUP.md`, section 2) — no re-import needed. Table names are
unchanged; no new tables.

## v2.1-plv-v7 — patch: final UI/UX polish + login Show-button fix — 2026-12-02

**Show button fixed (the bug):** on `index.php` the Show password toggle
sat below the password field, at the left. The positioning rules were
fine and they do load on the login page (`styles/style.css` `@import`s
`assets/css/design.css`) — the real cause was that `.password-field`
is a `<span>` (inline) and its CSS never set `display: block`, so the
absolutely-positioned button had no full-width containing block and
dropped into flow under the input. Fix: `.password-field { display:
block; position: relative; }` in `design.css` — one rule, fixes
`index.php` and `reset.php` together. Two follow-on fixes in the same
area: the global `button:hover` gradient used to flash a blue pill
when hovering Show (now neutralised), and the small-phone
`button { width: 100% }` rule would have stretched Show full-width
(now excluded). The JS toggle (Show/Hide + `aria-pressed`) is
unchanged.

**Forgot/reset fields unstyled (found in the audit):** `forgot.php` and
`reset.php` inputs have no `class="text"`, so the old `.loginForm
input.text` rule left them as browser-default fields while the login
page looked styled. `styles/style.css` now styles login-form inputs by
type instead of by class, so all three auth pages match.

**Buttons:** Reject is now red-outlined (`.button-danger`) in Admin →
Enrollment Report, Payments, and Documents, and Delete-announcement in
Enrollment Settings is red-outlined too (it was plain blue, like every
other button). "Mark pending" is now white secondary so Approve stays
the one primary action. All other delete buttons already used
`.button-danger`.

**Page titles:** 19 pages had the gold rule under the main heading
(`.shell > h1`); the 7 `.page-intro` pages and the 6 `.page-heading`
pages did not. All three title patterns now share the same gold
underline.

**Colours:** every raw hex outside `:root` is now a token — 12 new
tokens (`--surface-soft`, `--danger-soft/border`, `--success-soft/
border`, `--gold-soft/border/ink`, `--danger-btn-border`, `--nav-fg`,
`--bg-2/3`, `--ice-text`). The only remaining raw hexes in the
stylesheets are `#fff`, the `#000` alpha mask on the tablet nav row,
and the token definitions + palette comments.

**Verified unchanged:** all 29 images still use Joseph's v6 sizes
(nav 46, page 84, print 112, login 132, footer 56, banner seal 64,
thumbs 144×96); banner identical on all 24 content pages, footer
identical on all 27 pages (shared includes, no overrides); every
table sits in a `.table-wrap`; status badges all go through
`app_status_class()`; notifications pages get their single h1 from
the shared include; COR's two h1s are in mutually exclusive
error/success branches, so only one ever renders. No PHP logic,
queries, validation, session/CSRF code, fees, or contact info changed.

**Left as-is (needs Joseph's decision, not a code change):** the login
page has two h1s by design (school name in the hero + "Online
Enrollment" over the form) — changing one to a styled div would be
cosmetic only. The `.box .buttons .button` legacy rule and the
`!important` on `.subject-search` are left alone — they work, and
removing them risks regressions with no visible gain.

## v2.1-plv-v6 — patch: shared header banner + enroll table fix (built on Joseph's own edits) — 2026-12-02

**Base: Joseph's files.** This pack starts from the zip Joseph uploaded
on 2026-12-02 (he had fixed photo sizes himself) — not from v2-plv-v5.
His edits are kept exactly: logos enlarged because his new
`assets/logo.jpg` is cropped tight to the seal (nav 46px, page 84×84,
print 112×112, login 132px, footer 56px), thumbnails 144×96 (3:2),
welcome banner `clamp(220px, 24vw, 320px)`, campus-life 21:9
(max-height 420px), the bullet-list 2-column thumbnail grid, and one
admin Programs thumbnail swapped to `study-notes.jpg`. The old John
Paul images that crept back into his folder (`banner.png`,
`banner-repeat.png`, `brochure.jpg`, `header.jpg`, `news1–4.jpg`) and
his `logo-original.jpg` backup are left out of this zip again — the
code does not reference them, and his PC still has the backup.

**Header banner, one shared file:** the header was inconsistent — 22
pages had an empty photo strip, 7 more had a logo+title block inside
the page, the dashboards had neither. There is now one shared banner:
`includes/header.php` (root), `Admin/includes/header.php`, and
`student/includes/header.php` — identical markup, only the asset path
differs. It sits above the sticky nav on all 24 content pages:
campus-hall photo under a deep-blue gradient, the PLV seal in a white
chip (64px), "Pamantasan ng Lungsod ng Venezuela / Online
Enrollment", and the Tel + email line on desktop. 150px on desktop,
120px on tablets, 92px on phones (84px on small phones, sub-line
hidden). The dashboards keep their welcome-banner hero below the nav.
The login / forgot / reset pages keep their own hero, and the banner
is hidden on COR print. The old empty `.header` strip and the
`.school-page-header` logo blocks are gone; page titles are now plain
`.page-intro` headings inside the page, with their eyebrow, heading
and description unchanged.

**Enroll table fixed:** on `student/enroll.php` the subject table was
crushed because it sat inside `form.cmxform`, which caps forms at
860px wide inside a 1680px shell — the Description column wrapped one
word per line, rows grew extremely tall, the Select column was cut
off, and the table's horizontal scrollbar was buried at the bottom of
those tall rows. The form now carries `.wide-form` (no width cap),
the table is `.enroll-table` (1080px minimum width, scrolling inside
its wrapper when the viewport is narrower), the Description column is
at least 220px, and the Select column never clips. The sticky table
header (`thead th { position: sticky; top: 0; }`) is removed — it used
to slide under the sticky nav bar and vanish while scrolling. The
other wide tables were audited (report, payments, user/subject/
schedule/section registers, documents, assessment, enrollment
history): none of them sits inside a narrow form, so only the enroll
table needed the fix. No table data, query, or pagination changed —
layout only.

## v2.1-plv-v5 — patch: one image size system + one shared footer — 2026-12-02

**Images, one size system:** thumbnails and logos were a mix of sizes
all over the site (page logos 82×82, print logos 96×96, event
thumbnails 90×70, program thumbnails 100×100 square, the welcome
banner with no size at all), so the same photo looked different on
every page. There is now one image size system in
`assets/css/design.css`: `.img-logo-nav` 38px, `.img-logo-page`
72×72, `.img-logo-print` 96×96 (COR + enrollment preview only),
`.img-logo-login` 104px, `.img-logo-footer` 48px, `.img-thumb`
96×72 (4:3) for every thumbnail — Latest Events and Programs now use
the identical size — `.img-banner` (cover, 16:5 aspect ratio) for the
dashboard welcome banners, `.img-empty` 160×90 for the empty state,
`.img-campus` (4:3) for the Campus life figure. Every `<img>` on the
site now has one of these classes or an explicit width+height, and all
photos use `object-fit: cover` with a fixed aspect ratio, so nothing
stretches. No photo was changed or added; only the sizes were unified.

**Footer, one shared file:** the footer used to be a hand-written
`#footer` block copied into 13 pages, and some pages had only a
mini-nav while others had the nav + copyright — so it looked different
from page to page. There is now one shared footer:
`includes/footer.php` (root pages), `Admin/includes/footer.php`, and
`student/includes/footer.php` — identical markup, only the asset path
and the quick links differ. All 13 old blocks are gone, and the footer
was also added to the 11 admin and 3 root pages that had none, so all
27 content pages now show the same footer (print pages COR +
enrollment preview and redirect-only scripts are the only exceptions).
The footer is a dark navy gradient bar with three columns: Brand (PLV
seal + school name + the Vision line), Contact (see below), and Quick
Links (the same links as that role's header menu, so footer and header
always match). Below them, one bottom bar: "Copyright 2026 |
Pamantasan ng Lungsod ng Venezuela — Online Enrollment | 143 JAK
Street, Okay, Calamba, Laguna, Philippines". On mobile (≤820px) the
columns stack. The footer stays hidden on COR print.

**Contact info (invented placeholder data, same everywhere):**
Registrar's Office, 143 JAK Street, Okay, Calamba, Laguna,
Philippines; Tel (02) 8143-0000; Mobile +63 917 143 0000; Email
registrar@plv-venezuela.edu.ph; Office hours Monday–Friday, 8:00
AM–4:00 PM. It appears in the footer on every page, under the
address on the login hero, and under the address on the COR print
header. Phone and email are plain text on purpose — no tel:/mailto:
links that would dial on a school PC. To change the contact info,
edit the three footer include files (plus the login hero in
`index.php` and the COR header in `student/cor.php`).

**Changed files:** `includes/footer.php`, `Admin/includes/footer.php`,
`student/includes/footer.php` (new), `assets/css/design.css`,
`styles/style.css`, `index.php`, `student/cor.php`, the 13 pages whose
old footer was replaced, the 14 pages that gained the footer include,
`Admin/includes/menu1.php`, `student/includes/menu.php` (logo class
only), `docs/CHANGELOG.md`, `docs/SETUP.md`. File copy only — no SQL
import, no new tables.

## v2.1-plv-v4 — patch: new responsive header/menu for all devices — 2026-12-02

**New header/menu, one system for every screen:** on a 386px phone the
old nav was a full-screen stack of big centred buttons that filled the
whole viewport before any content appeared. The header is now one
sticky bar (logo chip + "PLV / Online Enrollment" on the left, links
on the right, Log Out as an outlined button) with three layouts.
Desktop (>1024px): horizontal links, gold underline on the active page
and on hover, Log Out as a white-outlined button. Tablet / small
laptop (641–1024px): a single horizontal scrollable link row with a
fade at the right edge — chosen over a hamburger here because with 12
admin links the row keeps every section one tap away, and 641px+ is
wide enough to scroll comfortably. Phone (≤640px): a compact bar with
a "Menu" hamburger button (☰, 44px, `aria-expanded` +
`aria-controls`); tapping it opens a slide-down panel of left-aligned
48px rows with a gold left border on the active link and Log Out as a
full-width outlined button at the bottom. Tapping a link or the button
again closes it, Escape closes it and returns focus to the button.
The photo strip above the nav is hidden on phones, so the first
screen is the bar + content. The toggle is a tiny dependency-free
inline script in the shared menu include (CSP already allows
`'unsafe-inline'`); with JavaScript disabled a `<noscript>` style
shows the stacked links instead, so the menu stays usable. The footer
mini-nav is unchanged — it reuses the same include, but the button,
script and panel only render in the header nav (via an
`$appNavContext` flag set by `menu2.php`), and all new menu styles
are scoped to `nav.container` so the footer can never pick them up.
No link was dropped, renamed, or reordered; the active-page
highlighting, the notification badge, and the CSRF-protected Log Out
form are exactly as before. Print still hides the header/nav on COR.

**Changed files:** `Admin/includes/menu1.php`,
`Admin/includes/menu2.php`, `student/includes/menu.php`,
`student/includes/menu2.php`, `assets/css/design.css`, `docs/CHANGELOG.md`,
`docs/SETUP.md`. File copy only — no SQL import, no new tables.

## v2.1-plv-v3 — patch: dark footer, fluid wide layout, real Programs list — 2026-12-02

**Footer colouring fixed:** the footer was a white card reusing the
`.nav-link` styles made for the dark-blue header, so its links were
pale blue-grey on white and almost invisible. The footer is now a dark
bar with the same deep-blue gradient as the header nav, white links
with the gold `#E9A331` hover, and the copyright line in light blue
(`#CFE6F8`). Footer link colours are now scoped explicitly
(`#footer a, #footer .nav-link`) so they can never wash out again, and
the "Log Out" button in the footer is white text too. Same links, same
copyright line with the "143 JAK Street, Okay, Calamba, Laguna,
Philippines" address — only the colours changed. The footer is still
hidden on COR print.

**Maximum screen use:** the layout now stretches to
`min(1680px, 100%)` with 16px body gutters (was 1320px with 24px
padding), so a 1920px screen is actually filled. The stat-card grid is
`repeat(auto-fit, minmax(240px, 1fr))`, the three dashboard boxes
(Welcome / Latest Events / Programs) are now a fluid 3-column grid
(`.dashboard-boxes`) going to 2 columns at ≤1100px and 1 column at
≤640px, and tables stay full-width inside their scroll wrappers. The
nav wraps cleanly to two lines at ≤1100px and horizontal-scrolls at
≤640px so no link is ever clipped. Breakpoints at 1100/820/640/480px
were updated for the new widths; no horizontal page overflow at 360px.
COR print styles are unchanged (A4, footer hidden).

**Programs box lists real programs:** both dashboards showed the old
template filler ("CHED programs" / "TESDA programs"). The box now
lists the courses live from `courses_tbl` via `app_course_options()`
("BSIT — Bachelor of Science in Information Technology", and so on,
ordered by code), falling back to the 10 hardcoded courses if the
table is missing or empty. The two thumbnail photos under the list are
unchanged. Content swap only — no new feature, no new tables.

## v2.1-plv-v2 — patch: banner image, address, wider layout — 2026-12-02

**Leftover old-school banner removed:** the first PLV pass removed every
old-school *word*, but the wide photo above the nav was still the old
school's entrance gate — the stylesheet used an old header image as
the `.header` background, and a text search cannot see inside an image.
Deleted from `assets/`: the old header, banner and news-thumbnail
images (all leftover old-school campus images). The
`.header` strip now uses the supplied placeholder
`assets/photos/campus-hall.jpg` with a deep-blue gradient overlay, so
no old-school imagery or text remains anywhere in the package. The
"Latest Events" and "Programs" thumbnails on both dashboards now use
the PLV placeholder photos instead of the old news thumbnails.

**School address set:** the address line is now "143 JAK Street, Okay,
Calamba, Laguna, Philippines" everywhere it belongs — the COR and
enrollment preview print headers, the login hero, both dashboard
welcome banners, and both footers. (JAK is the name of Joseph's group;
"Okay, Calamba" is a pun on "are you okay" — the address is made up on
purpose, since the school is fictional.) The school *name* is unchanged:
Pamantasan ng Lungsod ng Venezuela. The demo students' home addresses
in `database/schema.sql` were not touched — those are the students' own
fictional addresses, not the school's.

**Wider layout + media queries:** the main content container
(`.header`, `.container` nav, `.shell`, `#footer`) is now 1320px wide
(was 1120px — on a 1920px screen it left wide empty margins), with
24px fluid side padding on desktop. New breakpoints at 1100px, 820px,
640px and 480px cover container padding, banner heights (200px desktop
→ 160px tablet → 140px phone), the stat-card grid (auto-fit → 2
columns → 1), nav wrapping, full-width forms and buttons, and table
scrolling; no horizontal page overflow at 360px. The login split layout
still stacks at ≤820px. COR print styles are unchanged apart from the
address. No new features, no new tables, no logic changes.

## v2.1-plv — PLV edition — 2026-12-02 (previous package)

Rebrand + UI refresh on top of clean v2.1. No new features, no new
tables, no logic changes beyond the branding and the UI.

**Rebrand:** the school is now Pamantasan ng Lungsod ng Venezuela
(PLV) everywhere — page titles ("<Page> | PLV"), nav brand ("PLV —
Online Enrollment"), headers, alt text, the forgot-password email
subject ("PLV — password reset"), footers, the COR and enrollment
preview print headers ("Lungsod ng Venezuela"), the demo-student seed
addresses in `database/schema.sql`, and these docs. The dashboards show
short original vision/mission lines written for the fictional school.
(One historical note: the system was formerly branded as John Paul
College.)

**Images:** the supplied PLV seal is now `assets/logo.jpg` (max 1024px
wide) and `assets/favicon.png` (seal centre-cropped, 128×128);
`assets/favicon.svg` was recoloured to a blue circle with white "PLV"
text as a fallback. The seal is circular on a white background, so on
the dark navy nav it sits inside a white circular chip. Six supplied
campus photos live in `assets/photos/` with descriptive names
(`classroom.jpg`, `lecture.jpg`, `students.jpg`, `computer-lab.jpg`,
`study-notes.jpg`, `campus-hall.jpg`); the logo and photos are
placeholders supplied by Joseph.

**Modern UI:** light blue page gradient, deep-blue gradient sticky nav
with the PLV logo chip + wordmark, white 16px-radius cards with soft
shadows, stat cards with a top gradient border and hover lift, primary
buttons as a blue gradient (`#0B5CAD` → `#1E7FC4`), secondary buttons
white with a blue border, gold `#E9A331` used sparingly (gold rule under
page headings, active-nav underline, "enrollment open" highlight),
status badges recoloured (Pending `#B45309`, Approved `#15803D`,
Rejected `#B91C1C`). Split login layout: full-height campus photo with
a deep-blue gradient overlay, the PLV seal, the school name and the
vision line on the left; the form on white on the right (stacks on
mobile). Photo welcome banners on both dashboards and a "Campus life"
figure on the student dashboard. COR / preview print stays clean: logo
+ school name + address only, no photos, no gradients.

**Tests:** `php -l` on every PHP file and `tests/run_tests.php`
(19 checks, all passing) re-run in the build environment; the SQL
import and the click-through checklist still need a run on XAMPP
(no MySQL in the build environment), and the layout/CSS was not
rendered in a real browser there.

## v2.1-clean — 2026-11-25

Simplification + reorganisation of v3, back to the v2 base. The UI/UX from
v2 is kept, and only the important v3 updates are kept (simplified).

**Kept from v3:** term management (fixes the January-2027 school-year
bug) with a simple "set current term" control in Enrollment Settings;
login rate limiting (5 / 15 min), plaintext-password fallback removed,
30-minute idle timeout, CSP header, MIME-by-content upload checks;
password reset (`forgot.php` / `reset.php`) + must-change-password for
admin-created accounts; simple in-app notifications (approval, rejection,
payment verified, document verified); simple audit log (`Admin/audit.php`).

**Reverted from v3:** shared `layout.php` / admin sidebar / student avatar
top bar / breadcrumbs (back to the v2 top nav); student progress stepper
and admin needs-attention queue + chart (back to the v2 dashboards);
enroll subject cards + timetable preview (back to the v2 enroll table);
applicant registration, grades/prerequisites/GWA, add/drop, waitlist,
installments, official receipts, discounts/scholarships, reservation fee,
CSV bulk import, reports page, instructor portal/view, dark mode,
self-hosted Inter font files. See `docs/SETUP.md` for the full list —
all of it is still available in the v3 package if wanted later.

**Reorganised:** all shared images now live once under `assets/`
(duplicates deleted from `Admin/`, `student/`, and the root); the shared
design tokens + components now live in `assets/css/design.css`, and the
three stylesheets are thin `@import` files; all SQL is merged into
`database/schema.sql` (fresh install) and `database/migrate.sql`
(existing installs); all markdown is merged into `README.md`,
`docs/SETUP.md`, and this file. The old root SQL files and the three
`APPLY*.md` files were deleted.

**Tests:** `tests/run_tests.php` kept from v3 minus the GWA, installment,
and prerequisite groups (those features were reverted) — 19 checks,
all passing.

## v3 — 2026-11-25 (reverted; kept only as a reference package)

Shared `layout.php` (admin sidebar, student avatar top bar, breadcrumbs),
student progress stepper, admin queue + chart, enroll subject cards +
timetable preview, login show-password/forgot link, modals/toasts/loading
states, dark mode, self-hosted Inter, sortable/paginated student list,
term management, prerequisites + grades/GWA, password reset + must-change
+ notifications bell, add/drop + waitlist, installments + official
receipts + discounts + reservation fee, public applicant registration,
CSV bulk import + bulk approve + class lists + reports, instructor admin
view, audit log, login hardening (rate limit, plaintext removal, idle
timeout, CSP, MIME checks), `tests/run_tests.php` (29 checks, all
passing). Delivered as `online-enrollment-v3.zip`. Joseph decided it
added too much — v2.1-clean is the simplification.

## v2 — UI refresh — 2026-11-25

UI-only refresh on top of v1, no logic or database change. Navy `#0F2A44`,
single teal-blue accent `#0E7490`, slate neutrals, `#F1F5F9` background,
Inter/system font stack (works offline), 8/12/16px radii, sticky nav with
active state, cards, sticky table headers, status badges, 44px touch
targets, responsive to 360px, print-clean COR on A4, CSS-only animations
(450ms fade+rise, staggered stat cards, 150–250ms transitions, disabled
under `prefers-reduced-motion`). Busy body background removed
on Admin/Student pages; header banner kept. Delivered as
`online-enrollment-ui-v2.zip`.

## v1 — Full pack — 2026-11-25

Reject-with-reason + re-enroll by reusing the rejected row, schedule
conflict + capacity (default 40) + 24-unit limit, assessment snapshot +
payments with proof upload, printable COR (approved only), enrollment
period + announcements, document uploads, admin dashboard stats + CSV
export, shared SVG assets. Fees: 296/unit, 2050 entrance, 150 internet,
50 misc, 1500 lab/tutorial. Delivered as
`online-enrollment-full-pack-v1.zip`.
