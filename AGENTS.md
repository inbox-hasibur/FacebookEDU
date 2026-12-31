# Agent Automation & Repository Rules

Follow these rules automatically on every coding task, bug fix, optimization, or sprint execution in this repository.

## 1. End-of-Execution Documentation Sync (Mandatory)
Whenever you finish a change, always check and update the `documentation/` folder if any updates are needed:
1. **`documentation/backlog.md`**: Check off completed features (`[x]`), add any newly scoped tasks (`[ ]`), and keep sprint status accurate.
2. **`documentation/changelog.md`**: Add a concise entry under the active sprint/date describing what was added, changed, or fixed.
3. **`documentation/about-project.md`**: Update if tech stack, database schema, architecture, or folder structure changed.

## 2. Automated Git Commit & Push Rules (Mandatory)
After verifying changes (PHP syntax lint + UI/functional checks) and updating documentation:
1. Ensure sensitive or local-only files (`config/db.php`, `database/local.sqlite`, `.env`) are never staged or committed.
2. Stage all intended changes and push to `origin main`.
3. **Commit Message Rules (Strict):**
   - Must be **meaningful and concise: 2 to 5 words only**.
   - **Zero AI footprints or conventional-commit prefixes**: NEVER use `feat:`, `fix:`, `chore:`, `docs:`, `refactor:`, `style:`, colons (`:`), brackets, emojis, or `Co-Authored-By` trailers.
   - Write natural, plain human commit messages:
     - Good: `login and registration`
     - Good: `add demo login buttons`
     - Good: `fix mobile syllabus spacing`
     - Good: `add agent automation rules`
     - Bad: `feat: implement login and registration`
     - Bad: `chore: update backlog and changelog`
     - Bad: `fix: mobile spacing issue`

## 3. Engineering & Design Standards
- **Lean, Minimal Code:** Keep CSS in `assets/css/style.css` and JS in `assets/js/app.js`. Avoid unnecessary libraries, duplicate markup, or bloated styles.
- **Clean Minimal Aesthetic:** Airy white/soft surfaces, disciplined spacing, equal-height grids, zero mobile horizontal overflow, and 1-tap sticky mobile bottom navigation.
- **Default Language:** Natural Bangla+ (`bn`) with instant English (`en`) toggle.
- **InfinityFree Compatibility:** Pure PHP 8 + PDO (`config/db.php` for MySQL in production, SQLite fallback locally), zero build step required, external media via Cloudinary/YouTube.
- **Security:** Always use PDO prepared statements, output escaping (`e()`), and CSRF tokens on all POST forms.
