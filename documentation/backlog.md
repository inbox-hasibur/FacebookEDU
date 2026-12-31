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
- [x] Upgrade Abacus Lab (`abacus.php`) with dedicated tabs: Hand-Abacus Animator, Soroban & Quiz, and Video Lessons
- [x] Build interactive 0–99 Hand-Abacus (Finger Math) animated visualizer showing left hand (tens 10–90) and right hand (ones 1–9)
- [x] Add step-by-step animated counting & addition walkthroughs (`1..9`, `4 + 5 = 9`, `23 + 14 = 37`) with voice guidance
- [x] Add Kids Soroban Quiz Mode with score streak and difficulty levels (Easy 1–9, Medium 10–99, Pro 100–999)
- [x] Integrate responsive Unlisted YouTube video lesson player section inside Abacus Lab

## Sprint 4 — Student Portal & Teacher Admin Dashboard
- [x] Secure session authentication (`login.php`, `logout.php`, `includes/auth.php`) with `password_hash()` / `password_verify()` for Students & Admin
- [x] Student Classroom Portal (`portal.php`): enrolled batches, 1-click Today's Live Zoom Link, Batch WhatsApp Group link
- [x] Module-by-module recorded video classroom player (Unlisted YouTube embeds) with per-lesson completion tracking (`lesson_progress`)
- [x] Teacher Admin Dashboard (`admin.php`): approve/reject pending admissions with automatic student portal account creation & WhatsApp login share
- [x] Admin management for Batches (create new batch & update daily Zoom/WhatsApp links), Modules, Recorded YouTube Lesson URLs, Course Fees, and Admin Password Change
- [x] InfinityFree deployment hardening (`facebookedu.page.gd` guide, real MySQL bcrypt seed hashes, configurable `FTP_SERVER_DIR`)

## Sprint 5 — Visual Redesign, Authentic Media & Bilingual Abacus Upgrade
- [x] Generate and optimize authentic academy photography for all 4 courses and educator showcase (`assets/images/course-*.jpg`, `academy-educator.jpg`)
- [x] Upgrade brand emblem logo and favicon across header, footer, and browser tabs (`assets/images/favicon.svg`, `brand_logo_svg()`)
- [x] High-contrast black-background / white-text active navigation pills and English `Login` top-right CTA
- [x] Full-card clickable photographic course cards and removal of decorative Unicode arrow captions across pages
- [x] Redesign rounded Soroban Abacus with low-latency `pointerdown` wooden SFX and playable step-by-step animated number demos
- [x] Upgrade Abacus Lab (`abacus.php`) with unified Soroban + Hand Abacus dual view, live 0–99 sync, refined Hand Abacus SVG, and dedicated local `বাংলা | EN` voice & digit toggle

## Sprint 6 — 3D Three.js Soroban, Practice Pad, Dashboard Upgrades, Security & SEO/GEO
- [x] Build interactive 3D Three.js Soroban Abacus (`assets/js/soroban3d.js`) with lathe-turned beads, procedural wood grain, raycasting, drag-to-orbit camera, and 2D/3D toggle synced with Hand Abacus
- [x] Add Interactive Ruled Khata Handwriting Practice Pad (`#practice-pad`) on homepage with Bangla/English trace guides, undo, pen sizes, and PNG export
- [x] Enforce strict 2-color monochrome + single brand accent palette across all pills, badges, cards, and Hand Abacus SVG
- [x] Upgrade Student Portal (`portal.php`) with Previous/Next lesson navigation, quick practice lab shortcuts, and student password change
- [x] Upgrade Admin Dashboard (`admin.php`) with Admissions search/status filter, Approved Revenue KPI, inline lesson video editor/delete, and current-password verification
- [x] Harden security: strict `safe_http_url()` validation, lesson ownership authorization check, seat restoration on rejection, brute-force login cooldown, hardened session cookies + logout clearing, HTTP security headers
- [x] Implement full SEO & GEO: dynamic canonical/OG/Twitter tags, JSON-LD schemas (`EducationalOrganization`, `Course`, `ItemList`, `FAQPage`, `WebApplication`), `robots.txt`, `sitemap.xml`, and `llms.txt`

## Sprint 7 — Finalization: FB Blue Branding, Custom Square Logo, Clean Abacus, Blog/Video CMS & SaaS Dashboards
- [x] Process custom transparent-background rounded-square logo (`assets/images/logo.png`, `favicon.png`) and integrate across header, footer, favicon, and JSON-LD
- [x] Switch brand theme accent cleanly to Facebook Blue (`#1877F2` / `#084691`) paired with pure neutral monochrome surfaces
- [x] Remove Three.js 3D view and replace SVG hands with clean standard animated Finger-Rack Hand Abacus synced with rounded 2D Soroban
- [x] Build DB-backed Blog & Video Posts hub (`blog.php`) with auto-migrating `posts` table, homepage preview strip, and Article/VideoObject JSON-LD
- [x] Redesign Student Dashboard (`portal.php`) and Admin Console (`admin.php`) with sidebar workspace layout, Blog/Video CMS publisher, and Registered Students directory
- [x] Update logo & favicon to custom Bangla `অ` + Fountain Pen Nib square emblem (`assets/images/logo.png`, `favicon.png`)
- [x] Upgrade Smart Handwriting Practice Pad with Bangla/English/Arabic/Math/Mix/Free filters, pixel trace scoring, green completion highlight, points/streak, completed side shelf, and continuous auto-advancing queue
- [x] Replace bar-style Hand Abacus with recognizable anatomical human Left & Right SVG hands (extended open fingers + curled folded fingers on palm)
- [x] Expand auto-seeded Blog & Video library to 6 essential bilingual articles and free video guides across Handwriting, Drawing, and Abacus
- [x] Upgrade Handwriting Practice Pad with Subject & Progressive Level dropdowns (Level 1 single letter -> Level 2 two chars -> Level 3 words -> Level 4 short sentences), scrollable `<` `>` queue bar with `LVL` badge, bottom Pen/Eraser/Radius dock, and fixed coordinate-aligned trace accuracy scoring
- [x] Update official transparent Facebook Blue `অ + Pen Nib` logo & favicon (`assets/images/logo.png`, `favicon.png`) everywhere
