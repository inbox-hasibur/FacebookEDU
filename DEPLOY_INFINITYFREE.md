# Deploy Guide — `facebookedu.page.gd` (`if0_43810194`) + Vercel-Style GitHub Auto-Deploy

Your repository is 100% ready for **InfinityFree** with automated **GitHub -> InfinityFree FTP deployment**.

---

## Step 1: Collect Your FTP Details (InfinityFree Dashboard)
1. Go to **Accounts -> `if0_43810194`** in InfinityFree Client Area.
2. Open **FTP Details** (on the account overview page) and note:
   - **FTP Hostname**: `ftpupload.net`
   - **FTP Username**: `if0_43810194`
   - **FTP Password**: *(click "Show/Hide" to copy)*
3. Click **File Manager** once to check your domain folder:
   - If you see `/htdocs/` directly -> leave `FTP_SERVER_DIR` unset (default is `/htdocs/`).
   - If you see `/facebookedu.page.gd/htdocs/` -> you will set `FTP_SERVER_DIR` = `/facebookedu.page.gd/htdocs/`.

---

## Step 2: Connect GitHub Auto-Deploy (Like Vercel!)
1. Open your GitHub repo: `https://github.com/inbox-hasibur/FacebookEDU`
2. Go to **Settings -> Secrets and variables -> Actions -> New repository secret**.
3. Add these secrets:
   - `FTP_SERVER` = `ftpupload.net`
   - `FTP_USERNAME` = `if0_43810194`
   - `FTP_PASSWORD` = *(your InfinityFree FTP password)*
   - *(Optional, only if addon domain)* `FTP_SERVER_DIR` = `/facebookedu.page.gd/htdocs/`
4. Go to the **Actions** tab on GitHub -> click **Auto-Deploy to InfinityFree** -> click **Run workflow** (first deploy!).
5. From now on, **every push to `main` automatically deploys live to `facebookedu.page.gd`** in ~30 seconds!

---

## Step 3: Create MySQL Database & Import `database/schema.sql`
1. In InfinityFree -> open **Control Panel (VistaPanel)** -> click **MySQL Databases**.
2. Create a database named `facebookedu` (InfinityFree creates `if0_43810194_facebookedu`).
3. Note your **MySQL Hostname** (e.g. `sql304.infinityfree.com`), **Username** (`if0_43810194`), **Password** (same as FTP/vPanel password), and **Database Name**.
4. Click **phpMyAdmin** next to your new database -> click **Import** tab -> upload `database/schema.sql` -> click **Import**.

---

## Step 4: Create `config/db.php` on InfinityFree (One-Time Only)
1. Open **File Manager** -> go into `/htdocs/config/` (or `/facebookedu.page.gd/htdocs/config/`).
2. Create a new file named **`db.php`** with:
```php
<?php
return [
    'host'     => 'sqlXXX.infinityfree.com',
    'port'     => '3306',
    'database' => 'if0_43810194_facebookedu',
    'username' => 'if0_43810194',
    'password' => 'YOUR_VPANEL_PASSWORD',
    'charset'  => 'utf8mb4',
];
```
3. Because `config/db.php` is excluded in `.github/workflows/deploy.yml`, future GitHub auto-deploys will **never** overwrite or erase your database password!

---

## Step 5: Enable Free SSL & Secure Admin Login
1. In InfinityFree Client Area -> **Free SSL Certificates** -> request a free Let's Encrypt / Google Trust SSL certificate for `facebookedu.page.gd` so your site loads on **`https://facebookedu.page.gd`**.
2. Visit **`https://facebookedu.page.gd/login.php`** and log in as Admin:
   - Phone: `01700000000`
   - Password: `admin123`
3. Go to **Admin -> কোর্স ফি -> অ্যাডমিন পাসওয়ার্ড পরিবর্তন করুন** and set the real secret password immediately!
4. Update the lead educator's real WhatsApp number and name in `config/site.php` on GitHub — and watch GitHub Actions auto-deploy it live!
