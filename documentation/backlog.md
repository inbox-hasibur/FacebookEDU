# Project Backlog & Sprint Progress

## Sprint 1 — Foundation, Minimal UI, Core Pages & CI/CD
- [x] Centralize brand, WhatsApp, teacher, and Cloudinary hooks in `config/site.php`
- [x] Bilingual system defaulting to natural Bangla+ with instant English toggle (`includes/i18n.php`)
- [x] Clean minimal TaskZen-inspired single stylesheet (`assets/css/style.css`) and single script (`assets/js/app.js`)
- [x] 1-tap sticky mobile bottom icon navigation (Home, Courses, Abacus, About, WhatsApp)
- [x] Realistic Day 1 vs Day 25 Before/After khata handwriting comparison slider
- [x] Home (`index.php`), About & FAQ (`about.php`), and preview pages (`courses.php`, `abacus.php`)
- [x] Realistic 4-column walnut Soroban Abacus with Bangla numerals, `৪ + ৫ = ৯` live formula, wood click SFX, and clear English voice
- [x] GitHub Actions FTP auto-deploy workflow for InfinityFree (`.github/workflows/deploy.yml`) + setup guide

## Sprint 2 — MySQL Database, Course Catalog & Online Admission
- [x] Production MySQL/MariaDB schema (`database/schema.sql`) with seed data for courses, modules, lessons, batches, enrollments, and users
- [x] Dual-mode PDO database layer (`includes/db.php`) with MySQL production support and zero-config SQLite local fallback
- [x] Database-powered course catalog (`courses.php`) with Category, Duration (7-day, 25-day, Monthly), and Fee sort filters
- [x] Dedicated course detail page (`course.php`) with live open batches and remaining seat counts
- [x] Module-by-module curriculum accordion with lesson durations and free demo tags
- [x] CSRF-protected Online Admission Form (bKash / Nagad / Pay Later, dynamic TrxID field)
- [x] Instant admission reference code (`FE-YYMM-XXXX`), seat decrement, and pre-filled WhatsApp confirmation flow

## Sprint 3 — Interactive Hand-Abacus Lab & Video Learning
- [ ] Upgrade Abacus Lab (`abacus.php`) with dedicated tabs: Soroban Trainer, Hand-Abacus Animator, and Video Lessons
- [ ] Build interactive 0–99 Hand-Abacus (Finger Math) animated visualizer showing left hand (tens 10–90) and right hand (ones 1–9)
- [ ] Add step-by-step animated counting & addition walkthroughs (e.g., `1..9`, `4 + 5 = 9`, `23 + 14 = 37`) with voice guidance
- [ ] Add Kids Abacus Quiz Mode with score streak and difficulty levels (Easy 1–9, Medium 10–99, Pro 100–999)
- [ ] Integrate responsive Unlisted YouTube video lesson player section inside Abacus Lab

## Sprint 4 — Student Portal & Teacher Admin Dashboard
- [ ] Secure session authentication (`login.php`, `logout.php`) with `password_hash()` / `password_verify()` for Students & Admin
- [ ] Student Classroom Portal (`portal.php`): enrolled batches, 1-click Today's Live Zoom Link, Batch WhatsApp Group link
- [ ] Module-by-module recorded video classroom player (Unlisted YouTube embeds) with per-lesson completion tracking
- [ ] Teacher Admin Dashboard (`admin/`): approve/reject pending admissions and auto-create/link student portal accounts
- [ ] Admin CRUD for Courses, Batches (update daily Zoom & WhatsApp links in seconds), Modules, and Recorded Lesson URLs
