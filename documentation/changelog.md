# Changelog

All notable incremental changes across sprints are tracked in this file.

## [Launch & Polish] — 2026-12-31
### Added
- Live InfinityFree deployment on `https://facebookedu.page.gd` with SSL and automated GitHub Actions FTP deploy.
- One-click `Student Demo` and `Admin Demo` auto-fill buttons on `login.php` with clean styling in `assets/css/style.css`.
- Auto-loaded `AGENTS.md` workspace rules (excluded from FTP deploy in `.github/workflows/deploy.yml`) so documentation sync and 2–5 word GitHub pushes run automatically after every change.

### Changed
- Removed personal references from `login.php`, `config/site.php`, and `DEPLOY_INFINITYFREE.md`.

---

## [Sprint 3 & Sprint 4] — 2026-12-30
### Added
- **Interactive Hand-Abacus Lab (`abacus.php`):** 3-tab learning hub featuring an interactive 0–99 two-hand SVG Finger Math animator (left hand tens 10–90, right hand ones 1–9), slider/stepper controls, clickable fingers with voice feedback, and 3 playable step-by-step animations (`1–9`, `4 + 5 = 9`, `23 + 14 = 37`).
- **Soroban Kids Quiz Mode & Video Tab:** Difficulty levels (`Easy 1–9`, `Medium 10–99`, `Pro 100–999`) with live score & streak counter, plus a responsive `youtube-nocookie.com` video lesson playlist powered by database modules.
- **Session Authentication (`includes/auth.php`, `login.php`, `logout.php`):** Role-based Student & Admin login with `password_hash()` / `password_verify()`, session regeneration, and CSRF protection.
- **Student Classroom Portal (`portal.php`):** Displays approved batches, 1-click Daily Zoom Live Class link, Batch WhatsApp Group button, course completion progress bar (`lesson_progress` table), and module-by-module YouTube video classroom.
- **Teacher Admin Dashboard (`admin.php`):** Overview metrics, 1-click admission Approve/Reject with automatic student account generation and WhatsApp credential share button, live Zoom/WhatsApp batch link editor, new batch creator, module & recorded YouTube lesson creator, course fee updater, and admin password change form.
- **InfinityFree Launch Readiness:** Real bcrypt password hashes in `database/schema.sql`, optional `FTP_SERVER_DIR` support in `.github/workflows/deploy.yml`, and domain-specific guide in `DEPLOY_INFINITYFREE.md` for `facebookedu.page.gd`.

---

## [Sprint 2] — 2026-12-30
### Added
- Production MySQL/MariaDB schema and seed data in `database/schema.sql` (`users`, `courses`, `course_modules`, `module_lessons`, `batches`, `enrollments`).
- Dual-mode PDO database layer in `includes/db.php` (MySQL via `config/db.php` on InfinityFree; automatic SQLite local fallback).
- Dynamic database filters on `courses.php` for Category, Duration (`7-day`, `25-day`, `monthly`), and Fee sorting.
- Dedicated `course.php` page featuring live batch schedules, remaining seat badges, module-by-module syllabus accordion, and CSRF-protected Online Admission Form.
- Dynamic `TrxID` input toggle for bKash/Nagad payments, PRG confirmation card with unique `FE-` reference code, automatic seat decrement, and pre-filled WhatsApp confirmation button.
- Project documentation suite (`documentation/about-project.md`, `documentation/backlog.md`, `documentation/changelog.md`) and `AGENT.md` workflow rules.

### Security & Config
- Blocked direct web access to `.sql` and `.sqlite` files in `.htaccess`.
- Excluded `database/local.sqlite`, `documentation/**`, and `AGENT.md` from InfinityFree FTP deployments.

---

## [Sprint 1] — 2026-12-30
### Added
- Core PHP layout architecture (`config/site.php`, `includes/i18n.php`, `includes/header.php`, `includes/footer.php`, `includes/soroban.php`).
- Default Bangla+ bilingual experience with instant EN/BN toggle persisted via cookie.
- Realistic Day 1 vs Day 25 ruled khata PNG comparison images and interactive drag slider.
- Realistic 4-column walnut Soroban Abacus with Bangla digits, live math formula readout (`৪ + ৫ = ৯`), wooden bead click SFX, and clear English voice readout.
- 1-tap sticky mobile bottom icon navigation replacing 2-step hamburger drawer.
- GitHub Actions InfinityFree FTP auto-deploy pipeline (`.github/workflows/deploy.yml`) and `DEPLOY_INFINITYFREE.md`.

### Optimized
- Consolidated CSS and JS into a single minimal stylesheet (`assets/css/style.css`) and single script (`assets/js/app.js`), reducing codebase size by 67% while aligning to a clean minimal aesthetic.
