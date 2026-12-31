# About FacebookEDU

## 1. Project Concept
FacebookEDU is a lightweight, bilingual (Bangla+ default with instant English toggle) online academy platform built for an educator transitioning from traditional school teaching and private Zoom tutoring into structured online courses.

The academy focuses on young learners (ages 5–14 / Class 1–8) across four core tracks:
- **Handwriting Improvement (25 Days):** Bangla, English, Math numerals, Arabic script, and neat exam page presentation.
- **Kids Drawing Course (7 Days):** Freehand line control, shapes, scenery, and pencil grip strength.
- **English + Math Basic Course (Monthly, Class 3–8):** Small-batch private-care tutoring for grammar, reading, and math fundamentals.
- **Abacus & Hand-Abacus Math (Interactive + Video):** Japanese Soroban bead counting and animated finger-math techniques.

---

## 2. Problem Statement
- **Scattered Zoom & WhatsApp Workflow:** Running live Zoom Pro meetings and sharing recordings manually in chats causes students and parents to lose class links and miss revision videos.
- **No Structured Curriculum Preview:** Parents inquiring on Facebook or WhatsApp cannot easily compare course durations (7-day, 25-day, monthly), fees, batch seats, or module syllabi in one place.
- **Lack of Interactive Practice:** Young kids learning handwriting and abacus benefit from visual hooks (Before/After khata comparisons and playable Soroban/Hand-Abacus tools) rather than static text posts.
- **Low-Cost Hosting Constraints:** The platform must run reliably on free PHP/MySQL shared hosting (InfinityFree) without Node build steps, heavy frameworks, or direct video storage limits.

---

## 3. Solution
A clean, minimal, mobile-first PHP + MySQL web platform designed around parent trust and thumb-friendly 1-tap navigation:
- **Visual Engagement:** Interactive Day 1 vs Day 25 Before/After khata comparison slider and a realistic walnut Soroban Abacus with Bangla numerals, step-by-step math display (`৪ + ৫ = ৯`), wooden bead click sound, and clear voice feedback.
- **Database-Driven Courses & Admission:** Filterable course catalog (Category, Duration, Fee), dedicated Course Detail pages with Module-by-Module syllabi, live open-batch seat counts, and a CSRF-protected Online Admission Form (bKash/Nagad/Pay Later) with instant reference codes and pre-filled WhatsApp confirmation.
- **Smart Media Strategy:** Static UI assets stay ultra-light locally; large student photos use Cloudinary URLs and Zoom recordings embed via Unlisted YouTube inside student modules.
- **Automated Deployment:** Pushing to GitHub `main` automatically deploys to InfinityFree `/htdocs/` via GitHub Actions FTP sync.

---

## 4. Tech Stack
- **Frontend:** Semantic HTML5, Single Lean Vanilla CSS (`assets/css/style.css`), Single Vanilla JS (`assets/js/app.js`), Web Audio API + SpeechSynthesis API.
- **Backend:** Pure PHP 8.x (zero framework overhead, 100% InfinityFree compatible) with PDO prepared statements and session CSRF protection.
- **Database:** MySQL / MariaDB (`database/schema.sql`) on InfinityFree VistaPanel; automatic zero-config SQLite fallback (`database/local.sqlite`) for local development.
- **Media:** Local SVG/PNG core assets, optional Cloudinary URLs (`config/site.php`), Unlisted YouTube embeds for recorded lessons.
- **Deployment & CI/CD:** InfinityFree shared hosting + GitHub Actions (`SamKirkland/FTP-Deploy-Action`).

---

## 5. System Architecture
```text
FacebookEDU/
├── AGENT.md                      # Agent workflow, doc sync & git rules
├── DEPLOY_INFINITYFREE.md        # InfinityFree FTP & MySQL setup guide
├── .github/workflows/deploy.yml  # Auto-deploy main branch to /htdocs/
├── .htaccess                     # UTF-8, security rules, static caching
├── config/
│   ├── site.php                  # Brand name, WhatsApp, teacher & media config
│   └── db.example.php            # Template for live InfinityFree MySQL config
├── database/
│   └── schema.sql                # Production MySQL schema & seed data
├── documentation/
│   ├── about-project.md          # Concept, problem, solution, stack & architecture
│   ├── backlog.md                # Feature & sprint progress tracker
│   └── changelog.md              # Incremental release history
├── includes/
│   ├── db.php                    # Dual-mode PDO (MySQL prod / SQLite local)
│   ├── auth.php                  # Session auth & role guards (student/admin)
│   ├── i18n.php                  # Bangla+ / English copy & formatters
│   ├── header.php                # Sticky top bar, Portal/Admin link & single CSS
│   ├── footer.php                # Footer & 1-tap mobile bottom icon nav
│   └── soroban.php               # Reusable 4-column walnut Soroban component
├── robots.txt                    # Search engine crawl rules + sitemap link
├── sitemap.xml                   # Canonical public URL index
├── llms.txt                      # GEO summary for AI search engines
├── assets/
│   ├── css/style.css             # Clean 2-color monochrome + Facebook Blue design system
│   ├── js/app.js                 # Client script (i18n, slider, Khata pad, Soroban & Hand-Abacus)
│   └── images/                   # Custom transparent PNG logo/favicon, course & educator photos
├── index.php                     # Landing page (Hero, Slider, Photo Courses, Soroban, Khata Pad, Blog)
├── courses.php                   # DB-powered filterable catalog with full-card links
├── course.php                    # Course details, cover photo, syllabus, batches & admission form
├── abacus.php                    # Unified Lab: Rounded Soroban + Animated Finger-Rack Hand Abacus & Videos
├── blog.php                      # Filterable Blog Articles & Free Video Posts hub + single view
├── about.php                     # Educator story & FAQPage schema
├── login.php                     # Rate-limited Student & Admin login
├── logout.php                    # Full session & cookie logout
├── portal.php                    # Sidebar Student Dashboard (Classroom, Schedule, Account Security)
└── admin.php                     # Sidebar Admin Console (Admissions, Batches, Videos, Blog CMS, Students, Fees)
```
