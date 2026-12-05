# Online Enrollment — PLV edition — SETUP

**What this is:** the complete project (clean v2.1 rebranded for PLV,
the fictional Pamantasan ng Lungsod ng Venezuela) plus this guide.
Extract it over your existing `C:\xampp\htdocs\Online_Enrollment`
folder. It does not touch your database — the SQL import below does
that, separately.

**Rebrand note:** this edition renames the school to Pamantasan ng
Lungsod ng Venezuela (PLV) everywhere — page titles, nav brand, headers,
the forgot-password email subject, footers, the COR and enrollment
preview print headers, the demo-student seed addresses in
`database/schema.sql`, and these docs. The school address is
"143 JAK Street, Okay, Calamba, Laguna, Philippines" — Joseph's
made-up address for the fictional school (JAK is the name of his
group; "Okay, Calamba" is a pun on "are you okay"). The vision/mission
lines on the dashboards are short original
lines written for this fictional school. The logo and the campus photos
are placeholders supplied by Joseph. No new features, no new tables,
no logic changes beyond the branding and the UI refresh.

**Photos** (`assets/photos/`, all placeholders supplied by Joseph):

| File | Supplied as | Used for |
|---|---|---|
| `classroom.jpg` | `school.jpg` | Student dashboard welcome banner |
| `lecture.jpg` | `school2.jpg` | Admin dashboard welcome banner |
| `students.jpg` | `school3.jpg` | Spare campus photo |
| `computer-lab.jpg` | `school4.jpg` | Student dashboard "Campus life" figure |
| `study-notes.jpg` | `school5.jpg` | Login side panel (portrait — fits the tall panel) |
| `campus-hall.jpg` | `school6.jpg` | Spare campus photo |

The logo is `assets/logo.jpg` (the PLV seal, max 1024px wide) and the
favicon is `assets/favicon.png` (seal centre-cropped, 128×128), with
`assets/favicon.svg` (blue circle, white "PLV") as a fallback.

**Palette:** royal blue `#0B5CAD` (from the seal ring), deep navy
`#08294F`, mid blue `#1E7FC4`, sky `#7FC4E8`, ice `#EAF4FB`, ink
`#0A2540`, white `#FFFFFF`, and warm gold `#E9A331` as an invented
accent used sparingly (gold rule under page headings, active-nav
underline, "enrollment open" highlight). Pending stays amber `#B45309`,
success green `#15803D`, danger `#B91C1C`. See `README.md` for the full
palette table.

**Patch v2.1-plv-v3 (2026-12-02):** the footer is now a dark blue
gradient bar (its links were unreadable pale-on-white before); the
layout stretches to 1680px wide with 16px gutters and fluid dashboard
grids, the nav wraps at ≤1100px and scrolls horizontally at ≤640px;
and the "Programs" box on both dashboards now lists the real courses
from `courses_tbl` instead of the old "CHED programs / TESDA programs"
filler. Apply steps are unchanged — file copy only, no SQL import.

**Patch v2.1-plv-v4 (2026-12-02):** brand-new responsive header/menu.
Desktop: sticky bar, horizontal links, Log Out as an outlined button.
Tablet (641–1024px): the links become one horizontal scrollable row
(no hamburger — every section stays one tap away). Phone (≤640px):
compact bar with a "Menu" hamburger button; it opens a slide-down
panel, closes on link tap / button tap / Escape, and the photo strip
above the nav is hidden so content comes first. No JavaScript? The
menu still shows as stacked links. Test it by resizing the browser
(DevTools responsive mode at 386px is a good check), tapping the
hamburger, and pressing Escape. Apply steps are unchanged — file copy
only, no SQL import.

**Patch v2.1-plv-v8 (2026-12-05):** a public landing homepage —
`index.php` is now the front door for visitors without an account
(hero, About, Programs, Admissions, Announcements, Contact) and the
login form moved to `login.php`; the same PLV blue/gold look, refined,
with a slow dynamic gradient background on the hero and the login page
plus reveal-on-scroll animations (all disabled under
`prefers-reduced-motion`); and the database is renamed to
`plv_venezuela_enroll` so it no longer collides with other groups on
the same XAMPP. Fresh installs import `database/schema.sql` as before
and get the new name automatically. Existing installs: rename the
database (section 2 below) — no re-import needed. Apply steps are
file copy only, plus the rename if you already have a database.

**Do not push this zip itself to GitHub.** Push the project files after you
have copied them in and tested them (step 6 below). Joseph pushes — nothing
in this package pushes for you.

## 0. Before you start — back up

1. In phpMyAdmin, select the `plv_venezuela_enroll` database → Export → Go, and
   save the `.sql` file somewhere safe.
2. Copy your current `C:\xampp\htdocs\Online_Enrollment` folder to a
   backup folder, e.g. `Desktop\Online_Enrollment-backup-v2-clean`.
3. **Compare before overwriting.** If you edited any file after v2 was
   built (25 Nov 2026), do not blindly overwrite your newer version —
   compare them first and keep your edits. The files this package changes
   are listed in step 1.

## 1. Copy the files

Extract this zip over `C:\xampp\htdocs\Online_Enrollment` (overwrite
when asked).

**New files in this pack:**

- `database/schema.sql`, `database/migrate.sql` — the only SQL files now
- `docs/SETUP.md` (this file), `docs/CHANGELOG.md`, `README.md`
- `forgot.php`, `reset.php` — password reset
- `Admin/audit.php`, `Admin/notifications.php`,
  `student/notifications.php` — audit log + notification lists
- `includes/notifications_actions.php`, `includes/notifications_page.php`
- `assets/css/design.css` — the shared design system (tokens + components)
- `assets/logo.jpg`, `assets/favicon.png`, `assets/favicon.svg` —
  the PLV seal and favicons (see the photo table above)
- `assets/photos/` — the six campus photos listed above
- `tests/run_tests.php` — pure-helper tests (no database needed)

> **Deleted in the v2-plv-v2 patch:** the leftover old-school campus
> images (header, banner and news thumbnails) are gone from
> this package. The site banner now uses
> `assets/photos/campus-hall.jpg` with a deep-blue gradient overlay,
> and the dashboard thumbnails use the `assets/photos/` placeholders.
> If an older copy of any deleted image is still sitting in your live
> folder, delete it — the new code does not reference them. (Joseph's
> own upload still had copies of them in `assets/`; they were left out
> of this zip again, along with his `assets/logo-original.jpg` backup —
> his PC still has it.)

> **New in the v2.1-plv-v5 patch:** one shared footer
> (`includes/footer.php`, `Admin/includes/footer.php`,
> `student/includes/footer.php`) — brand + contact + quick links, the
> same on all 27 content pages — and one image size system in
> `assets/css/design.css`. The contact info in the
> footer is invented placeholder data — Registrar's Office, 143 JAK
> Street, Okay, Calamba, Laguna, Philippines; Tel (02) 8143-0000;
> Mobile +63 917 143 0000; Email registrar@plv-venezuela.edu.ph;
> Office hours Monday–Friday, 8:00 AM–4:00 PM (plain text, no
> tel:/mailto: links). To change it, edit the three footer includes
> plus the login hero in `index.php` and the COR header in
> `student/cor.php`. The same contact line is also in the site banner
> (see the v6 note below).

> **New in the v2.1-plv-v6 patch — image sizes are Joseph's own:**
> Joseph re-sized the images himself (his `assets/logo.jpg` is cropped
> tight to the seal, no white margin, so the logos read bigger at the
> same size) and this pack keeps his sizes exactly: `.img-logo-nav`
> 46px, `.img-logo-page` 84×84, `.img-logo-print` 112×112,
> `.img-logo-login` 132px (100px on phones), `.img-logo-footer` 56px,
> `.img-logo-banner` 64px (48px on small phones), `.img-thumb`
> 144×96 (3:2), `.img-banner` (cover, welcome-banner height
> clamp(220px, 24vw, 320px)), `.img-empty` 160×90, `.img-campus`
> (21:9, max-height 420px). One Programs thumbnail on the admin
> dashboard changed from `lecture.jpg` to `study-notes.jpg` — also
> Joseph's edit, kept as-is.
>
> **New in v6 — one shared header banner:** every content page now
> shows the same banner above the sticky nav
> (`includes/header.php`, `Admin/includes/header.php`,
> `student/includes/header.php`): campus-hall photo under a deep-blue
> gradient, the PLV seal in a white chip, "Pamantasan ng Lungsod ng
> Venezuela / Online Enrollment", and the Tel + email line on desktop.
> 150px on desktop, 120px on tablets, 92px on phones (84px on small
> phones, sub-line hidden). It replaces the old empty photo strip and
> the per-page logo+title blocks — page titles are now plain headings
> inside the page. The login / forgot / reset pages keep their own
> hero, and the banner is hidden on COR print. To change the banner
> photo, edit the `.site-banner` background in
> `assets/css/design.css`; to change its text, edit the three header
> includes.
>
> **Fixed in v6 — enroll table:** the subject table on
> `student/enroll.php` was crushed because it sat inside the narrow
> 860px form — the Description column wrapped one word per line and
> the Select column was cut off. The form now spans the full width,
> the table has a 1080px minimum width with horizontal scrolling, the
> Description column is at least 220px, and the table headers no
> longer stick to the top of the screen (they used to slide under the
> sticky nav). The other wide tables were checked too — none of them
> sits inside a narrow form, so only the enroll table needed the fix.

**Changed files in this pack:**

- `conn.php` — term helpers, notifications + audit helpers, rate limiting,
  CSP header, 30-minute idle timeout support, MIME upload checks
- `index.php` — password_verify only (no plaintext fallback), rate-limit
  and timeout messages, forgot-password link, must-change redirect
- `Admin/logcheck.php`, `student/logcheck.php` — 30-minute idle timeout
  (student version also redirects to Change Password until changed)
- `Admin/enrollment_settings.php` — "set current term" control
- `student/enroll.php`, `student/showsubs.php` — school year now comes
  from the current term (fixes the January bug)
- `student/changepass.php` — password_verify only, clears the
  must-change flag
- `Admin/addnewuser.php` — new accounts get a temporary password +
  must-change flag + stored email; creation is audited
- `Admin/report.php`, `Admin/payments.php`, `Admin/documents.php` —
  approve/reject/verify actions now notify the student and write to the
  audit log
- `Admin/deletecurruser.php`, `Admin/userreg.php` — delete is audited
  first and the form warns that enrollments, payments, and documents
  cascade-delete
- `Admin/includes/menu1.php`, `student/includes/menu.php` —
  Notifications link with unread count, Audit Log link (admin)
- `Admin/style.css`, `student/style.css`, `styles/style.css` — now thin
  files that `@import` `assets/css/design.css` and keep only their
  page-specific rules
- `Admin/adminindex.php`, `student/studentindex.php`,
  `student/assessment.php`, `student/cor.php`,
  `student/enrollmenthistory.php` — image paths updated to `assets/`

**Files to DELETE from your live folder after extracting** (they are
gone from this package — keeping them would leave dead or duplicated
files behind):

- `online_enroll (2).sql`, `migrate_enrollment_history.sql`,
  `migrate_full_pack_v1.sql` — replaced by `database/schema.sql` +
  `database/migrate.sql`
- `APPLY.md`, `APPLY-UI-V2.md` — replaced by this file
- If you ever applied v3, also delete its v3-only files:
  `apply.php`, `includes/layout.php`, `assets/app.js`,
  `assets/layout.css`, `assets/fonts/`, `templates/`,
  `Admin/applicants.php`, `Admin/grades.php`, `Admin/discounts.php`,
  `Admin/import.php`, `Admin/instructor.php`, `Admin/reports.php`,
  `Admin/adddrop.php`, `student/adddrop.php`, `student/waitlist.php`,
  `student/receipt.php`, and the old `migrate_v3.sql` /
  `seed_v3_demo.sql` if you kept them. (The v3 demo students
  2026-0013…0020 stay in the database if you imported the v3 seed —
  they are harmless demo accounts; delete them in phpMyAdmin if you
  do not want them.)
- The duplicated old-school campus images this package moved into
  `assets/` (header, banner and news thumbnails) in
  `Admin/` and `student/`, plus the root `logo.jpg`. (The zip no
  longer contains them, so they only need deleting if an older copy is
  still sitting in those folders.)

## 2. Import the database — schema.sql OR migrate.sql, never both

**This release has no new tables and no schema changes.** If you
already applied clean v2.1, you only need the file copy in step 1 —
do **not** re-import any SQL. Only import below if you are installing
fresh or coming from an older database that has never had v2.1 applied.

**Fresh install** (empty database): import `database/schema.sql`. It
creates `plv_venezuela_enroll` and all 17 tables, and seeds the courses,
subjects, sections, schedules, demo accounts, enrollments, settings,
announcements, and terms.

```sh
mysql -u root -p < "database/schema.sql"
```

**Existing install** (you already have a database from v1/v2/v3):
import `database/migrate.sql` once. It is additive only — no DROP, no
password changes — and safe to run twice.

```sh
mysql -u root -p plv_venezuela_enroll < "database/migrate.sql"
```

### Renaming an existing install to `plv_venezuela_enroll`

The database was renamed in v8 because several groups share one
XAMPP/phpMyAdmin and the old generic name `online_enroll` collides
(the reference group's system uses `online_enroll_v2`). **Fresh
installs need nothing** — `schema.sql` creates the new name. If you
already have a database called `online_enroll`, rename it instead of
re-importing:

1. In phpMyAdmin, open the `online_enroll` database → **Operations**
   tab → **Rename database to** → type `plv_venezuela_enroll` → Go.
   (phpMyAdmin renames by creating the new database and moving every
   table; your data, accounts, and enrollments move with it.)
2. If your phpMyAdmin has no rename option, export instead:
   `online_enroll` → Export → Go, then create a database called
   `plv_venezuela_enroll` and Import the file into it.
3. No code change is needed — `conn.php` already defaults to
   `plv_venezuela_enroll` (the `ONLINE_ENROLL_DB_NAME` environment
   override still works if you use it).
4. Once the site works on the new name, you may drop the old
   `online_enroll` database — only after checking the new one opens
   fine (log in, open the admin dashboard, open an enrollment).

For a local XAMPP root account with no password, omit `-p`. Or import
in phpMyAdmin. What the migration does:

- Legacy history fixes (usertbl widening, semester/school_year/
  created_at on enrollments, semester on subjects and schedules).
- v1 additions: enrollment `status`/review/assessment columns
  (backfilled from the old `approved` flag and the standard fee formula),
  `capacity` on subjects (default 40), and the `app_settings`,
  `announcements`, `enrollment_payments`, `student_documents` tables.
- Kept v3 additions: `terms` table (seeded from your most recent
  enrollment, falling back to 2026-2027 1st Semester) +
  `student_subject.term_id` (backfilled), `usertbl.must_change_password`
  + `usertbl.email`, `login_attempts`, `password_resets`,
  `notifications`, `audit_log`.
- Safe demo-data top-up: the extra terms (2025-2026 2nd Semester,
  2026-2027 2nd Semester + Summer) and two announcements. Students and
  enrollments are **never** re-seeded into an existing database.

**MariaDB note:** the migration uses `ADD COLUMN IF NOT EXISTS` /
`ADD INDEX IF NOT EXISTS`, which XAMPP's MariaDB accepts. Plain MySQL
8.0 does not support that syntax — if you run plain MySQL, import the
migration once only; a second run would error on the already-added
columns (the database itself is unaffected).

## 3. Check PHP syntax + run the tests (before opening the site)

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

Every file should print `No syntax errors detected`. If `php` is not on
your PATH, run it from the XAMPP shell, or use
`C:\xampp\php\php.exe -l <file>`.

Then run the pure-helper tests (no database needed):

```sh
php tests/run_tests.php
```

Expected: `19 passed, 0 failed.` (Fee calc, unit limit, schedule
conflicts, time parsing, and the term / school-year calculation that
covers the January bug.)

## 4. Hard-refresh the browser

Ctrl+F5 on the login page. The stylesheets moved (they now `@import`
`assets/css/design.css`), so a cached old stylesheet is the most common
"it didn't change" cause.

## 5. Click-through checklist (XAMPP, Apache + MySQL running)

Log in as admin `admins` / `admins` first, then as student `dennis` /
`123456` (demo accounts — change them before any real use).

1. Admin dashboard shows real numbers (students, pending/approved,
   payments/documents awaiting verification, verified collections) and
   the seeded "Enrollment is open" announcement.
2. Admin → Enrollment Settings: turn enrollment **off**, save. As a
   student, Enroll shows the closed message and the Review button is
   disabled. Turn it back **on**.
3. Admin → Enrollment Settings → Current term: the current term is
   shown (2026-2027 1st Semester on a fresh install). Change it to
   2nd Semester and save — the page confirms the change, and it appears
   in Admin → Audit Log.
4. Student → Enroll (1st Semester): each subject shows a schedule
   (e.g. Monday 08:00-09:30), room, instructor, and seats left. Tick
   subjects and watch the selected-units total update.
5. Student → Review selected subjects: the preview shows the schedule
   and seats left, and the fee breakdown (296/unit, 2,050 entrance, 150
   internet, 50 misc). Submit.
6. Admin → Enrollment Report: the new form appears. **Reject** it and
   type a reason (the form requires one). Check the student sees
   "Rejected" and your reason in Enrollment History — and that the
   student nav now shows a Notifications count. Open the student's
   Notifications page: the rejection notice is there; opening it marks
   it read.
7. Student → Enroll again for the same term and submit a corrected form.
   It must succeed — this is the re-enrollment path (the rejected row is
   reused, not blocked by the UNIQUE term key).
8. Admin → Enrollment Report: **Approve** the corrected form. The
   student gets an "Enrollment approved" notification.
9. Student → Assessment & Payments: fee breakdown, total, and balance
   match the preview. Submit a GCash payment with a small JPG/PNG/PDF
   receipt. Admin → Payments: verify it — the student balance drops and
   the student gets a "Payment verified" notification. Also try
   recording a cash payment from the admin page.
10. Student → Print COR (from Enrollment History or Assessment): the
    Certificate of Registration prints with subjects, schedule, fees,
    paid, and balance. Before approval it must show a message instead
    of a COR — check this on a still-pending enrollment.
11. Student → My Documents: upload a JPG/PNG/PDF. Admin → Documents:
    verify it, then reject another one with a reason and check the
    student sees the note and the notification.
12. Admin → Enrollment Report: filter by status/course/semester/search
    and click Export CSV — the download must contain the same filtered
    rows.
13. Admin → Enrollment Settings: add an announcement and publish it;
    check it appears on both dashboards.
14. **Login hardening:** enter a wrong password 5 times for one
    username → "Too many failed login attempts. Please wait 15 minutes"
    (the block is per username+IP). `admins` still logs in afterwards.
15. **Idle timeout:** leave a student logged in for 31 minutes →
    redirected to login with the "signed out after 30 minutes of
    inactivity" message.
16. **Password reset:** Login → "Forgot password?" → enter a username.
    **No reset link is shown on screen.** For local testing only, set
    `reset_debug_log = 1` in `app_settings` and the link is written to
    `reset_links.log` in the project root — **delete that file and set
    the flag back to 0 before any real use.** To actually send mail, see
    "Email" below.
17. **Must-change password:** Admin → Add Student, create an account.
    Log in as that student → forced to Change Password before using the
    site; after changing it, the site works normally.
18. **Audit log:** Admin → Audit Log shows the approve/reject,
    payment/document verify, user-create, and term-change actions above
    with actor + time. Admin → Students → Delete warns that the
    student's enrollments, payments, and documents cascade-delete.
19. **January bug:** set the current term to 2026-2027 2nd Semester,
    then submit a 2nd-semester enrollment and confirm it saves as
    school year **2026-2027** (check Admin → Enrollment Report). Set
    the term back when done.
20. **Look & responsive:** on desktop **and** on your phone (or a narrow
    browser window) — login is a split layout (campus photo with the PLV
    seal, school name and vision line on the left, the form on white on
    the right; stacked on mobile); sticky top nav in a blue gradient with
    the PLV logo chip + "PLV — Online Enrollment" wordmark and the current
    page highlighted; dashboards with a photo welcome banner, stat cards
    and announcements; report status badges (Pending amber,
    Approved green, Rejected red) with row hover (table headers scroll
    with the table — they never hide behind the nav bar); a page with no rows shows the empty state. **Header/menu:**
    on desktop the links sit in one horizontal row with Log Out as an
    outlined button; at tablet width (e.g. 800px) the links become one
    horizontal scrollable row; at phone width (e.g. 386px) the header
    banner slims to a short bar and the nav becomes a compact bar with
    a "Menu" hamburger — tap it, check the slide-down panel lists every link with
    the current page highlighted in gold, tap a link (the panel
    closes), open it again and press Escape (it closes and focus
    returns to the button). At 360px wide
    there must be no sideways scrolling of the page itself; tables
    scroll inside their own card. Motion: pages fade and rise slightly
    on load, stat cards stagger in, buttons lift a touch on hover.
    Nothing should bounce, spin, or flash. Print the COR: no photos, no
    gradient backgrounds — just the logo, the school name,
    "143 JAK Street, Okay, Calamba, Laguna, Philippines", and the
    "Tel (02) 8143-0000 | registrar@plv-venezuela.edu.ph" line under
    the address.
21. **Footer + image sizes:** open any five pages (login, admin
    dashboard, student dashboard, report, a form page) — the footer
    must look identical on all of them: PLV seal + school name and
    Vision line, the Registrar's Office contact block (address, Tel
    (02) 8143-0000, Mobile +63 917 143 0000, Email
    registrar@plv-venezuela.edu.ph, office hours), Quick Links
    matching that page's header menu, and the copyright + address
    bottom bar. On your phone the three footer columns stack. On
    both dashboards, the Latest Events and Programs thumbnails must
    all be the same size (144×96), and the banner seal the same size
    (64px) on every page.
22. **Header banner + enroll table:** every content page must show
    the same banner at the top — campus photo, PLV seal, "Pamantasan
    ng Lungsod ng Venezuela / Online Enrollment", Tel + email on the
    right on desktop — above the sticky nav. On your phone it slims
    to a short bar with just the seal and school name. On
    `student/enroll.php`, the whole subject table must be visible:
    Description wraps normally (no one-word-per-line rows), the
    Select column and its checkboxes are fully visible, and if the
    window is narrow the table scrolls sideways inside its card.
    Scroll down the table — the column headers must scroll away with
    it, never hide behind the blue nav bar.
23. **Final polish (v7):** on the login page, the **Show** button must
    sit inside the right end of the password field (not below it) on
    desktop and on your phone — tap it and the password shows, tap
    again and it hides. The same on the reset-password page. Reject
    buttons (Admin → Enrollment Report, Payments, Documents) and the
    Delete-announcement button are now red-outlined, while Approve /
    Verify stay blue; "Mark pending" is a white secondary button.
    Every page title now has the same gold underline. On the
    forgot-password and reset-password pages the fields look the same
    as on the login page (same height, border, and focus ring).
24. **Landing page + database rename (v8):** open
    `localhost/Online_Enrollment/` while logged out — you must see the
    landing homepage (hero with the PLV seal and school name, an
    enrollment status line, About, Programs Offered with all 10
    programs, Admissions with requirements + steps and the note that
    accounts come from the Registrar's Office, Announcements if any
    are published, and the contact band + footer), not the login form.
    Click **Log In** — it must go to `login.php` and the login must
    still work. In phpMyAdmin the database must be called
    `plv_venezuela_enroll` (rename the old `online_enroll` per
    section 2 if it still has the old name). Watch the hero and the
    login page for ~30 seconds: the background blobs must drift very
    slowly and calmly; scroll the landing page and each section must
    fade and rise in once. Turn on reduced motion in the browser and
    reload — the blobs, the pulsing dot, and the reveal must all stop,
    with everything visible immediately.

## 6. Push to GitHub (you push — nothing in this package pushes for you)

Repo: `https://github.com/dasMeds/Online_Enrollment`, branch `main`.
In GitHub Desktop (or `git` on your PC):

1. Open the repository, or clone it first if it is not on your PC yet.
2. Copy the tested files from `C:\xampp\htdocs\Online_Enrollment`
   into the repo folder (same list as step 1).
3. Check `git status` before committing — it should list only the files
   above. Do **not** commit `uploads/` files students uploaded, any
   `.env`, `reset_links.log`, or database dumps.
4. Commit with a clear message, e.g.
   `PLV edition: rebrand to Pamantasan ng Lungsod ng Venezuela, blue palette, split login, dashboard photo banners; no new features or tables`.
5. Push to `main` and confirm the new files show on GitHub.

## Kept vs reverted (clean v2.1 vs v3)

| Feature | Clean v2.1 | Notes |
|---|---|---|
| Term management (current-term fix) | **Kept, simplified** | `terms` table + "set current term" in Enrollment Settings only |
| Login rate limiting (5 / 15 min) | **Kept** | `login_attempts` table |
| Plaintext-password fallback removed | **Kept** | `password_verify` only |
| 30-minute idle timeout | **Kept** | Both logchecks |
| CSP header | **Kept** | `'unsafe-inline'` allowed for existing inline scripts/styles |
| MIME-by-content upload checks | **Kept** | JPG/PNG/PDF, 5 MB, via `app_upload_file()` |
| Password reset + must-change | **Kept** | `forgot.php` / `reset.php`, 1-hour tokens |
| Notifications (simple) | **Kept** | Bell/count in both navs, list pages, 4 notice types |
| Audit log (simple) | **Kept** | `Admin/audit.php`, 6 action groups |
| Shared layout / sidebar / avatar top bar / breadcrumbs | Reverted | Back to the v2 top nav (active-nav class kept) |
| Student progress stepper, admin queue + chart | Reverted | Back to the v2 dashboards (stat cards + announcements) |
| Enroll subject cards + timetable preview | Reverted | Back to the v2 enroll table (v1 server checks kept) |
| Applicant registration (`apply.php`) | Reverted | Available in v3 if wanted later |
| Grades / prerequisites / GWA | Reverted | Available in v3 if wanted later |
| Add/drop, waitlist | Reverted | Available in v3 if wanted later |
| Installments, official receipts, discounts, reservation fee | Reverted | Available in v3 if wanted later |
| CSV bulk import, reports page, instructor view | Reverted | Available in v3 if wanted later |
| Dark mode | Reverted | Available in v3 if wanted later |
| Self-hosted Inter font files | Reverted | System font stack (works offline) |
| Modals / toasts / loading states (`assets/app.js`) | Reverted | Plain `confirm()` dialogs again |

## Legacy plaintext accounts — read this before going live

The plaintext-password login fallback was removed. All seeded demo
passwords are already `password_hash()` values (verified), so the demo
accounts work. If an **old account still has a plaintext password** in
the database, it can no longer log in. Fix it one of these ways:

- **Best:** the owner uses "Forgot password" on the login page (see
  "Email" below for mail setup; the debug-log flag works for local
  testing).
- **Admin reset:** an admin creates a fresh temporary password for the
  account with a hash generated in PHP:
  ```php
  php -r "echo password_hash('Temporary!2026', PASSWORD_DEFAULT), PHP_EOL;"
  ```
  then in phpMyAdmin:
  ```sql
  UPDATE usertbl SET password = '<the hash above>', must_change_password = 1 WHERE username = '<username>';
  ```
  The user logs in with the temporary password and is forced to change
  it. **Never** store a plaintext password in `usertbl.password`, and
  never use the old v1 README trick of writing the plaintext value
  there — it no longer works.

Older installs may also still have `usertbl.password VARCHAR(11)`,
which truncates hashes. The migration widens it to VARCHAR(255). If a
previous login already truncated the demo hashes, they cannot be
recovered — reset the demo accounts with the procedure above.

## Email (password reset + notifications)

`app_notify()` in `conn.php` always writes the in-app notice. Email is
sent only when the admin enables it:

1. In the database, `app_settings`: set `smtp_enabled` to `1` and
   `mail_from` to the address mail should come from.
2. `app_mail_notify()` in `conn.php` is the single hook point — it calls
   PHP `mail()` today. On XAMPP, `mail()` needs a working sendmail/SMTP
   setup (`php.ini` `[mail function]` / `sendmail_path`); if that is not
   configured, mail silently fails and only the in-app notice is created.
   To use PHPMailer instead, replace the body of `app_mail_notify()`
   with a PHPMailer send and keep the same signature.
3. Reset links are **never shown on screen**. For local testing only,
   set `reset_debug_log = 1` in `app_settings` and the link is written
   to `reset_links.log` in the project root — **delete that file and set
   the flag back to 0 before any real use.**

## Known limits / what was not verified here

- This pack was **not** run on MySQL in the build environment (no MySQL
  was available there), so the SQL import and the step-5 checklist are
  yours to run on XAMPP. `php -l` passed on every PHP file and
  `tests/run_tests.php` passed 19/19 in the build environment — that is
  static + pure-helper verification only, not a live run. The layout/CSS
  was not rendered in a real browser here either.
- Schedule conflicts use `sched_tbl` first (the seed fills it:
  08:00–09:30, one day per subject). If a subject has no schedule
  anywhere, it is shown as "Not scheduled" and is **not**
  conflict-checked — the preview says so rather than blocking the
  student.
- Capacity counts pending + approved enrollments in the same term. Two
  students submitting the exact same last seat at the exact same moment
  could both pass the check (no row locking on the count); for a school
  system this is acceptable, and the registrar can fix the rare overlap
  from the report.
- Receipts and documents are stored as files under `uploads/` and are
  reachable by their random filename if someone knows it. That is the
  same trade-off as the original project; a later pack could serve them
  through a role-checked PHP download script instead.
- If two terms ever end up marked current (e.g. the migration seeded a
  second one), pick the right one in Admin → Enrollment Settings →
  Current term — the app uses the term flagged current there.
