# Changelog

All notable incremental changes across sprints are tracked in this file.

## [Practice Pad Levels, Eraser Dock, Scorer Fix & Blue Logo] — 2026-12-31
### Added & Fixed
- **Centerline Checkpoint Line-Trace Scorer (`assets/js/app.js`):** Replaced bold-fill pixel coverage with calibrated centerline stroke-checkpoint detection (`>= 78%` checkpoints touched + `>= 42%` corridor precision, widened hit corridor to handle thick Bangla strokes) so tracing cleanly with a single pen line completes reliably while missing a crossbar or vertical stem is still caught.
- **Solid-White Blue Logo (`assets/images/logo.png`, `favicon.png`):** Updated official solid-white `অ + Pen Nib` FB Blue logo & favicon across all pages (`?v=8`).
- **Progressive Levels & Organized Dropdowns (`index.php`, `assets/js/app.js`, `assets/css/style.css`):** Replaced top filter pills with clean Subject (`Mix`, `বাংলা`, `English`, `আরবি`, `সংখ্যা`, `ফাঁকা খাতা`) and Level (`Level 1` 1-char -> `Level 2` 2-char -> `Level 3` words -> `Level 4` short sentences with auto-level-up) dropdowns, plus a scrollable queue bar with `LVL` badge and `<` / `>` buttons.
- **Bottom Drawing Dock:** Added Pen & isolated-layer Eraser icon buttons (erasing ink without disturbing ruled lines or guide text) plus live stroke radius slider (`3px–20px`) with visual dot preview.

---

## [Smart Practice Pad, New Logo & Anatomical Hands] — 2026-12-31
### Added & Improved
- **Smart Gamified Handwriting Practice Pad (`index.php`, `assets/js/app.js`, `assets/css/style.css`):** Added language category sorting (`Mix`, `বাংলা`, `English`, `আরবি`, `সংখ্যা`, `ফাঁকা খাতা`), live top upcoming letter queue, pixel-based trace accuracy bar, green completion animation + chime + points/streak (`⭐ পয়েন্ট`, `✓ সম্পন্ন`, `🔥 স্ট্রিক`), completed green snapshot side shelf, and automatic advancement to the next letter.
- **Custom `অ + Pen Nib` Square Logo (`assets/images/logo.png`, `favicon.png`):** Processed clean transparent-outside rounded square logo & favicon across all pages with cache-busting `?v=6`.
- **Anatomical Human Hand Abacus (`abacus.php`, `assets/css/style.css`):** Replaced abstract bars with realistic anatomical Left & Right SVG hands showing naturally angled extended fingers (with FB Blue value badges) and curled folded fingers resting on the palm.
- **Expanded Blog & Video Library (`includes/db.php`):** Added 6 essential bilingual starter guides & free video posts (auto-seeding missing slugs safely on live MySQL & local SQLite) covering Handwriting, Drawing, and Abacus.

---

## [Final Release — FB Blue Brand, Blog/Video CMS & Dashboard Redesign] — 2026-12-31
### Added & Changed
- **Custom Logo & Facebook Blue Theme (`assets/images/logo.png`, `favicon.png`, `assets/css/style.css`):** Processed transparent rounded-square custom logo & favicon and updated the 2-color design system to clean monochrome + Facebook Blue (`#1877F2` / `#084691`).
- **Clean Standard Abacus Lab (`abacus.php`, `includes/soroban.php`, `assets/js/app.js`):** Removed experimental Three.js canvas (`soroban3d.js`) and rebuilt Hand Abacus as a crisp, standard animated Finger-Rack visualizer paired with the rounded FB Blue + slate Soroban (with 0–99 live sync and local `বাংলা | EN` voice toggle).
- **Blog & Video Posts Hub (`blog.php`, `database/schema.sql`, `includes/db.php`, `index.php`):** Added auto-migrating `posts` table (works automatically on live MySQL & local SQLite), dedicated filterable Blog & Video page, single post view with `Article`/`VideoObject` schema, and homepage latest posts strip.
- **Redesigned Student & Admin Dashboards (`portal.php`, `admin.php`):** Upgraded both portals to a clean sidebar workspace shell; added Student tabs (`ক্লাসরুম`, `রুটিন ও গ্রুপ`, `অ্যাকাউন্ট ও পাসওয়ার্ড`) and Admin CMS tabs (`ভর্তি আবেদন`, `Zoom ও ব্যাচ`, `মডিউল ও ভিডিও`, `ব্লগ ও ভিডিও পোস্ট`, `শিক্ষার্থী তালিকা`, `কোর্স ফি ও সেটিংস`).

---

## [Sprint 6 — 3D Soroban, Practice Pad, Security & SEO/GEO] — 2026-12-31
### Added & Improved
- **3D Three.js Soroban (`assets/js/soroban3d.js`, `abacus.php`, `includes/soroban.php`):** Interactive WebGL 3D walnut Soroban with procedural wood textures, lathe-turned beveled beads, soft shadows, direct 3D bead raycasting, drag-to-orbit camera, and seamless 2D/3D switching fully synced with Hand Abacus, animated demos, and quiz mode.
- **Ruled Khata Handwriting Practice Pad (`index.php`, `assets/js/app.js`):** Zero-dependency HiDPI canvas notebook with Bangla/English trace guides (`অ`, `আ`, `ক`, `a`, `g`, `Good`), pen thickness control, Undo/Clear, and PNG download.
- **Strict 2-Color Palette Discipline (`assets/css/style.css`):** Removed extra mint-green and orange accents across badges, pills, cards, and Hand Abacus in favor of clean neutral monochrome + single refined teal accent.
- **Dashboard Upgrades (`portal.php`, `admin.php`):** Added Previous/Next lesson buttons, quick lab links, and student password change in Student Portal; added admissions search/status filters, approved revenue KPI, inline lesson YouTube URL editing & deletion, and current-password verification in Admin Dashboard.
- **Security Hardening (`includes/db.php`, `includes/auth.php`, `login.php`, `.htaccess`, `includes/header.php`):** Added `safe_http_url()` protocol validation (blocking `javascript:` URLs), lesson-ownership authorization check on progress toggle, batch seat release on enrollment rejection, login brute-force cooldown, hardened HTTPS/HttpOnly session cookies with proper logout clearing, prepared statements on sort-order queries, ANSI SQL single quotes, and HTTP security headers.
- **SEO & GEO (`includes/header.php`, `robots.txt`, `sitemap.xml`, `llms.txt`):** Added bilingual Bangla/Banglish/English meta tags, canonical URLs, Open Graph & Twitter Cards, `noindex` on private portals, JSON-LD structured data (`EducationalOrganization`, `Course`, `ItemList`, `FAQPage`, `WebApplication`), sitemap, robots, and AI search `llms.txt`.

---

## [Sprint 5 — Visual Redesign & Bilingual Abacus Lab] — 2026-12-31
### Added & Changed
- **Authentic Academy Photography:** Added optimized (~60–85 KB) editorial photos (`course-handwriting.jpg`, `course-drawing.jpg`, `course-academic.jpg`, `course-abacus.jpg`, `academy-educator.jpg`) across course cards, course detail banners, homepage showcase grid, and About page.
- **Brand Logo & Navigation Polish:** Upgraded gradient open-book & nib logo emblem + favicon (`assets/images/favicon.svg`, `brand_logo_svg()`), high-contrast black-background / white-text active navigation state on desktop and mobile, and clean English `Login` button in the top-right header.
- **Clickable Cards & Clean Typography:** Converted entire course cards on `index.php` and `courses.php` into full-card clickable links and removed decorative Unicode arrow captions (`←`, `→`, `↔`) across templates.
- **Rounded Soroban & Low-Latency Audio:** Redesigned Soroban with smooth rounded frame, beam, and tactile pill beads; switched bead/finger taps to `pointerdown` with pre-warmed Web Audio woody click SFX; added playable step-by-step animated number demos (`4+5=9`, `27`, `158`, `24+55=79`) with active bead glow.
- **Unified Dual Abacus Lab & Local `বাংলা | EN` Switcher:** Updated `abacus.php` to display both Soroban and redesigned Hand Abacus together by default (with live 0–99 sync toggle), upgraded two-hand SVG proportions/details, and added dedicated local `বাংলা | EN` controls syncing digits, labels, and natural Bangla/English TTS voices.

---

## [Production Launch] — 2026-12-31
### Added & Changed
- Deployed live to `https://facebookedu.page.gd` with SSL via GitHub Actions FTP auto-deploy and InfinityFree MySQL (`config/db.php`).
- Added one-click `Student Demo` and `Admin Demo` auto-fill buttons on `login.php` with clean styling in `assets/css/style.css`.
- Removed personal label references from `login.php`, `config/site.php`, and `DEPLOY_INFINITYFREE.md`.
- Added `AGENTS.md` with mandatory end-of-change documentation sync and natural 2–5 word GitHub commit/push rules, and excluded `AGENTS.md` from FTP deploys.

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
