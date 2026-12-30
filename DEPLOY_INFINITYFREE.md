# InfinityFree Auto-Deploy & MySQL Setup Guide

This repository is pre-configured so pushing to GitHub `main` automatically deploys your PHP + HTML/CSS/JS site to **InfinityFree** (just like Vercel).

---

## 1. Enable GitHub -> InfinityFree Auto-Deploy (One-Time Setup)

1. Log in to your **InfinityFree Client Area** -> click your Hosting Account -> open **FTP Details**.
2. Note these 3 values:
   - **FTP Hostname**: `ftpupload.net`
   - **FTP Username**: `if0_XXXXXXXX`
   - **FTP Password**: *(click "Show/Hide" to copy)*
3. In your GitHub repository (`inbox-hasibur/FacebookEDU`):
   - Go to **Settings -> Secrets and variables -> Actions -> New repository secret**.
   - Add these 3 secrets:
     - `FTP_SERVER` = `ftpupload.net`
     - `FTP_USERNAME` = `if0_XXXXXXXX`
     - `FTP_PASSWORD` = *(your InfinityFree FTP password)*
4. Done! From now on, every `git push origin main` triggers [`.github/workflows/deploy.yml`](.github/workflows/deploy.yml) and syncs changed files directly into `/htdocs/`.

---

## 2. Setting Up MySQL on InfinityFree (Ready for Sprint 2)

1. Open **Control Panel (VistaPanel)** in InfinityFree -> click **MySQL Databases**.
2. Create a new database (for example `facebookedu`). InfinityFree will name it `if0_XXXXXXXX_facebookedu`.
3. Copy your **MySQL Hostname** (e.g. `sql304.infinityfree.com`), **Username**, **Password**, and **Database Name**.
4. Inside InfinityFree's **Online File Manager**, copy `/htdocs/config/db.example.php` to `/htdocs/config/db.php` and paste your real MySQL credentials.
   - Because `config/db.php` is excluded in `.github/workflows/deploy.yml` and `.gitignore`, your live password is **never** committed to GitHub and **never** overwritten during auto-deploy.
5. In Sprint 2, we will import `database/schema.sql` via VistaPanel -> **phpMyAdmin**.

---

## 3. Customizing Brand Name, WhatsApp & Media

Open `config/site.php` to change in one place:
- `site_name` (when you finalize your `.com` domain)
- `whatsapp_number` & `display_phone`
- `teacher_name_en` / `teacher_name_bn` & `teacher_photo_url` (supports Cloudinary URLs)
- Recorded Zoom classes: upload to **Unlisted YouTube** (Sprint 4 will embed them inside the password-protected Student Portal modules).
