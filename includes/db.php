<?php
/**
 * Lean Dual-Mode PDO Database Layer + Portal & Admin Queries
 * - Production (InfinityFree): MySQL/MariaDB via config/db.php
 * - Local Preview: Auto-initialized SQLite (database/local.sqlite)
 */

function fbedu_session_start(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        @ini_set('session.use_strict_mode', '1');
        @ini_set('session.use_only_cookies', '1');
        session_start();
    }
}

function safe_http_url(?string $url): ?string
{
    if ($url === null) return null;
    $url = trim($url);
    if ($url === '') return null;
    if (!filter_var($url, FILTER_VALIDATE_URL)) return null;
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    return in_array($scheme, ['http', 'https'], true) ? $url : null;
}

function fbedu_db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $cfgFile = __DIR__ . '/../config/db.php';
    if (is_file($cfgFile)) {
        $c = require $cfgFile;
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $c['host'], $c['port'] ?? '3306', $c['database'], $c['charset'] ?? 'utf8mb4');
        return $pdo = new PDO($dsn, $c['username'], $c['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    $sqlitePath = __DIR__ . '/../database/local.sqlite';
    $needsInit = !is_file($sqlitePath) || filesize($sqlitePath) === 0;
    $pdo = new PDO('sqlite:' . $sqlitePath, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON;');
    if ($needsInit) fbedu_init_sqlite($pdo);
    return $pdo;
}

function fbedu_init_sqlite(PDO $pdo): void
{
    $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
    $sql = preg_replace('/^SET\s+.*?;\s*$/mi', '', $sql);
    $sql = preg_replace('/ENGINE=InnoDB.*?;/i', ';', $sql);
    $sql = preg_replace('/\b(INT|SMALLINT)\s+UNSIGNED\s+AUTO_INCREMENT\s+PRIMARY\s+KEY/i', 'INTEGER PRIMARY KEY AUTOINCREMENT', $sql);
    $sql = preg_replace('/\b(INT|SMALLINT|TINYINT\(\d+\))\s+UNSIGNED/i', 'INTEGER', $sql);
    $sql = preg_replace('/\bTINYINT\(\d+\)/i', 'INTEGER', $sql);
    $sql = preg_replace('/ENUM\([^)]+\)/i', 'TEXT', $sql);
    $sql = preg_replace('/UNIQUE KEY\s+\w+\s*(\([^)]+\))/i', 'UNIQUE $1', $sql);
    $pdo->exec($sql);

    // Ensure local preview demo accounts work out of the box
    $u = $pdo->prepare('UPDATE users SET password_hash = :h WHERE id = :id');
    $u->execute([':h' => password_hash('admin123', PASSWORD_DEFAULT), ':id' => 1]);
    $u->execute([':h' => password_hash('student123', PASSWORD_DEFAULT), ':id' => 2]);
}

/* ---------- Catalog & Course Details ---------- */
function db_courses(?string $category = null, ?string $duration = null, string $sort = 'default', bool $all = false): array
{
    $where = $all ? ['1=1'] : ['c.is_active = 1'];
    $params = [];
    if ($category && in_array($category, ['handwriting', 'drawing', 'academic', 'abacus'], true)) {
        $where[] = 'c.category = :cat';
        $params[':cat'] = $category;
    }
    if ($duration && in_array($duration, ['7-day', '25-day', 'monthly'], true)) {
        $where[] = 'c.duration_type = :dur';
        $params[':dur'] = $duration;
    }
    $orderBy = match ($sort) {
        'fee_asc'  => 'c.fee_bdt ASC, c.sort_order ASC',
        'fee_desc' => 'c.fee_bdt DESC, c.sort_order ASC',
        default    => 'c.sort_order ASC, c.id ASC',
    };
    $sql = 'SELECT c.*,
                   (SELECT COUNT(*) FROM course_modules m WHERE m.course_id = c.id) AS module_count,
                   (SELECT COUNT(*) FROM batches b WHERE b.course_id = c.id AND b.is_open = 1) AS open_batches
            FROM courses c WHERE ' . implode(' AND ', $where) . ' ORDER BY ' . $orderBy;
    $stmt = fbedu_db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function db_course_by_slug(string $slug): ?array
{
    $s = fbedu_db()->prepare('SELECT * FROM courses WHERE slug = :slug AND is_active = 1 LIMIT 1');
    $s->execute([':slug' => $slug]);
    return $s->fetch() ?: null;
}

function db_course_modules(int $courseId): array
{
    $pdo = fbedu_db();
    $ms = $pdo->prepare('SELECT * FROM course_modules WHERE course_id = :cid ORDER BY sort_order ASC, id ASC');
    $ms->execute([':cid' => $courseId]);
    $modules = $ms->fetchAll();
    $ls = $pdo->prepare('SELECT * FROM module_lessons WHERE module_id = :mid ORDER BY sort_order ASC, id ASC');
    foreach ($modules as &$m) {
        $ls->execute([':mid' => $m['id']]);
        $m['lessons'] = $ls->fetchAll();
    }
    return $modules;
}

function db_course_batches(int $courseId, bool $onlyOpen = true): array
{
    $sql = 'SELECT * FROM batches WHERE course_id = :cid' . ($onlyOpen ? ' AND is_open = 1' : '') . ' ORDER BY id ASC';
    $s = fbedu_db()->prepare($sql);
    $s->execute([':cid' => $courseId]);
    return $s->fetchAll();
}

/* ---------- Enrollments ---------- */
function db_create_enrollment(array $data): string
{
    $pdo = fbedu_db();
    $ref = 'FE-' . date('ym') . '-' . strtoupper(bin2hex(random_bytes(2)));
    $pdo->beginTransaction();
    try {
        $s = $pdo->prepare(
            'INSERT INTO enrollments (reference_code, course_id, batch_id, student_name, student_class, guardian_name, phone, payment_method, trx_id, amount_bdt, notes)
             VALUES (:ref, :cid, :bid, :sn, :sc, :gn, :ph, :pm, :trx, :amt, :nt)'
        );
        $s->execute([
            ':ref' => $ref, ':cid' => (int) $data['course_id'], ':bid' => $data['batch_id'] ? (int) $data['batch_id'] : null,
            ':sn' => $data['student_name'], ':sc' => $data['student_class'], ':gn' => $data['guardian_name'],
            ':ph' => $data['phone'], ':pm' => $data['payment_method'], ':trx' => $data['trx_id'] ?: null,
            ':amt' => (int) $data['amount_bdt'], ':nt' => $data['notes'] ?: null,
        ]);
        if (!empty($data['batch_id'])) {
            $pdo->prepare('UPDATE batches SET enrolled_count = enrolled_count + 1 WHERE id = :bid AND enrolled_count < max_seats')
                ->execute([':bid' => (int) $data['batch_id']]);
        }
        $pdo->commit();
        return $ref;
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $ex;
    }
}

function db_enrollment_by_ref(string $ref): ?array
{
    $s = fbedu_db()->prepare(
        'SELECT e.*, c.title_bn, c.title_en, c.slug, b.name_bn AS batch_bn, b.name_en AS batch_en, b.schedule_bn, b.schedule_en
         FROM enrollments e JOIN courses c ON c.id = e.course_id LEFT JOIN batches b ON b.id = e.batch_id
         WHERE e.reference_code = :ref LIMIT 1'
    );
    $s->execute([':ref' => $ref]);
    return $s->fetch() ?: null;
}

/* ---------- Student Portal Queries ---------- */
function db_student_enrollments(int $userId): array
{
    $s = fbedu_db()->prepare(
        "SELECT e.*, c.slug, c.title_bn, c.title_en, c.duration_bn, c.duration_en,
                b.name_bn AS batch_bn, b.name_en AS batch_en, b.schedule_bn, b.schedule_en,
                b.zoom_link, b.whatsapp_link
         FROM enrollments e
         JOIN courses c ON c.id = e.course_id
         LEFT JOIN batches b ON b.id = e.batch_id
         WHERE e.user_id = :uid AND e.status = 'approved'
         ORDER BY e.id DESC"
    );
    $s->execute([':uid' => $userId]);
    return $s->fetchAll();
}

function db_student_owns_lesson(int $userId, int $lessonId): bool
{
    $s = fbedu_db()->prepare(
        "SELECT 1
         FROM module_lessons ml
         JOIN course_modules cm ON cm.id = ml.module_id
         JOIN enrollments e ON e.course_id = cm.course_id
         WHERE ml.id = :lid AND e.user_id = :uid AND e.status = 'approved'
         LIMIT 1"
    );
    $s->execute([':lid' => $lessonId, ':uid' => $userId]);
    return (bool) $s->fetchColumn();
}

function db_completed_lesson_ids(int $userId): array
{
    $s = fbedu_db()->prepare('SELECT lesson_id FROM lesson_progress WHERE user_id = :uid');
    $s->execute([':uid' => $userId]);
    return array_map('intval', array_column($s->fetchAll(), 'lesson_id'));
}

function db_toggle_lesson_progress(int $userId, int $lessonId): bool
{
    if (!db_student_owns_lesson($userId, $lessonId)) {
        return false;
    }
    $pdo = fbedu_db();
    $chk = $pdo->prepare('SELECT id FROM lesson_progress WHERE user_id = :u AND lesson_id = :l');
    $chk->execute([':u' => $userId, ':l' => $lessonId]);
    if ($chk->fetch()) {
        $pdo->prepare('DELETE FROM lesson_progress WHERE user_id = :u AND lesson_id = :l')->execute([':u' => $userId, ':l' => $lessonId]);
        return false;
    }
    $pdo->prepare('INSERT INTO lesson_progress (user_id, lesson_id) VALUES (:u, :l)')->execute([':u' => $userId, ':l' => $lessonId]);
    return true;
}

/* ---------- Admin Dashboard Queries ---------- */
function db_all_enrollments(?string $status = null, ?string $search = null): array
{
    $where = ['1=1'];
    $params = [];
    if ($status && in_array($status, ['pending', 'approved', 'rejected'], true)) {
        $where[] = 'e.status = :st';
        $params[':st'] = $status;
    }
    if ($search !== null && trim($search) !== '') {
        $q = '%' . trim($search) . '%';
        $where[] = '(e.student_name LIKE :q1 OR e.phone LIKE :q2 OR e.reference_code LIKE :q3 OR e.guardian_name LIKE :q4)';
        $params[':q1'] = $q; $params[':q2'] = $q; $params[':q3'] = $q; $params[':q4'] = $q;
    }
    $sql = "SELECT e.*, c.title_bn, c.title_en, b.name_bn AS batch_bn, b.name_en AS batch_en
            FROM enrollments e
            JOIN courses c ON c.id = e.course_id
            LEFT JOIN batches b ON b.id = e.batch_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY CASE e.status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END, e.id DESC";
    $s = fbedu_db()->prepare($sql);
    $s->execute($params);
    return $s->fetchAll();
}

function db_all_batches(): array
{
    return fbedu_db()->query(
        'SELECT b.*, c.title_bn AS course_bn, c.title_en AS course_en
         FROM batches b JOIN courses c ON c.id = b.course_id
         ORDER BY b.course_id ASC, b.id ASC'
    )->fetchAll();
}

function db_approve_enrollment(int $enrollId): array
{
    $pdo = fbedu_db();
    $s = $pdo->prepare('SELECT * FROM enrollments WHERE id = :id LIMIT 1');
    $s->execute([':id' => $enrollId]);
    $en = $s->fetch();
    if (!$en || $en['status'] === 'approved') return ['ok' => false];

    $phone = preg_replace('/\s+/', '', (string) $en['phone']);
    $uFind = $pdo->prepare('SELECT * FROM users WHERE phone = :ph LIMIT 1');
    $uFind->execute([':ph' => $phone]);
    $user = $uFind->fetch();

    $tempPass = null;
    if ($user) {
        $uid = (int) $user['id'];
    } else {
        $tempPass = 'edu' . random_int(1000, 9999);
        $ins = $pdo->prepare("INSERT INTO users (name, phone, password_hash, role) VALUES (:n, :ph, :h, 'student')");
        $ins->execute([':n' => $en['student_name'], ':ph' => $phone, ':h' => password_hash($tempPass, PASSWORD_DEFAULT)]);
        $uid = (int) $pdo->lastInsertId();
    }

    $pdo->prepare("UPDATE enrollments SET status = 'approved', user_id = :uid WHERE id = :id")
        ->execute([':uid' => $uid, ':id' => $enrollId]);

    return ['ok' => true, 'phone' => $phone, 'student' => $en['student_name'], 'ref' => $en['reference_code'], 'temp_pass' => $tempPass];
}

function db_reject_enrollment(int $enrollId): void
{
    $pdo = fbedu_db();
    $pdo->beginTransaction();
    try {
        $s = $pdo->prepare('SELECT batch_id, status FROM enrollments WHERE id = :id LIMIT 1');
        $s->execute([':id' => $enrollId]);
        $en = $s->fetch();
        if ($en && $en['status'] !== 'rejected') {
            $pdo->prepare("UPDATE enrollments SET status = 'rejected' WHERE id = :id")->execute([':id' => $enrollId]);
            if (!empty($en['batch_id'])) {
                $pdo->prepare('UPDATE batches SET enrolled_count = CASE WHEN enrolled_count > 0 THEN enrolled_count - 1 ELSE 0 END WHERE id = :bid')
                    ->execute([':bid' => (int) $en['batch_id']]);
            }
        }
        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $ex;
    }
}

function db_update_batch(int $id, string $scheduleBn, string $zoom, string $wa, int $isOpen): void
{
    fbedu_db()->prepare('UPDATE batches SET schedule_bn = :s, zoom_link = :z, whatsapp_link = :w, is_open = :o WHERE id = :id')
        ->execute([':s' => $scheduleBn, ':z' => safe_http_url($zoom), ':w' => safe_http_url($wa), ':o' => $isOpen, ':id' => $id]);
}

function db_add_lesson(int $moduleId, string $titleBn, string $titleEn, int $duration, ?string $videoUrl, int $freePreview): void
{
    $pdo = fbedu_db();
    $m = $pdo->prepare('SELECT COALESCE(MAX(sort_order), 0) FROM module_lessons WHERE module_id = :mid');
    $m->execute([':mid' => $moduleId]);
    $max = (int) $m->fetchColumn();
    $pdo->prepare('INSERT INTO module_lessons (module_id, sort_order, title_bn, title_en, duration_min, video_url, is_free_preview) VALUES (:m, :so, :bn, :en, :d, :v, :fp)')
        ->execute([':m' => $moduleId, ':so' => $max + 1, ':bn' => $titleBn, ':en' => $titleEn ?: $titleBn, ':d' => max(5, $duration), ':v' => safe_http_url($videoUrl), ':fp' => $freePreview]);
}

function db_update_lesson_video(int $lessonId, ?string $videoUrl): void
{
    fbedu_db()->prepare('UPDATE module_lessons SET video_url = :v WHERE id = :id')
        ->execute([':v' => safe_http_url($videoUrl), ':id' => $lessonId]);
}

function db_delete_lesson(int $lessonId): void
{
    fbedu_db()->prepare('DELETE FROM module_lessons WHERE id = :id')->execute([':id' => $lessonId]);
}

function db_add_module(int $courseId, string $titleBn, string $titleEn): void
{
    $pdo = fbedu_db();
    $m = $pdo->prepare('SELECT COALESCE(MAX(sort_order), 0) FROM course_modules WHERE course_id = :cid');
    $m->execute([':cid' => $courseId]);
    $max = (int) $m->fetchColumn();
    $pdo->prepare('INSERT INTO course_modules (course_id, sort_order, title_bn, title_en) VALUES (:c, :so, :bn, :en)')
        ->execute([':c' => $courseId, ':so' => $max + 1, ':bn' => $titleBn, ':en' => $titleEn ?: $titleBn]);
}

function db_update_course_fee(int $courseId, int $feeBdt, string $durationBn): void
{
    fbedu_db()->prepare('UPDATE courses SET fee_bdt = :f, duration_bn = :d WHERE id = :id')
        ->execute([':f' => max(0, $feeBdt), ':d' => $durationBn, ':id' => $courseId]);
}

function db_create_batch(int $courseId, string $nameBn, string $scheduleBn, string $startDate, int $maxSeats, ?string $zoom, ?string $wa): void
{
    fbedu_db()->prepare(
        'INSERT INTO batches (course_id, name_bn, name_en, schedule_bn, schedule_en, start_date, max_seats, zoom_link, whatsapp_link, is_open)
         VALUES (:c, :nb, :ne, :sb, :se, :sd, :ms, :z, :w, 1)'
    )->execute([
        ':c' => $courseId, ':nb' => $nameBn, ':ne' => $nameBn,
        ':sb' => $scheduleBn, ':se' => $scheduleBn, ':sd' => $startDate,
        ':ms' => max(1, $maxSeats), ':z' => safe_http_url($zoom), ':w' => safe_http_url($wa),
    ]);
}

function db_verify_user_password(int $userId, string $password): bool
{
    $s = fbedu_db()->prepare('SELECT password_hash FROM users WHERE id = :id LIMIT 1');
    $s->execute([':id' => $userId]);
    $hash = $s->fetchColumn();
    return is_string($hash) && password_verify($password, $hash);
}

function db_change_password(int $userId, string $newPassword): void
{
    fbedu_db()->prepare('UPDATE users SET password_hash = :h WHERE id = :id')
        ->execute([':h' => password_hash($newPassword, PASSWORD_DEFAULT), ':id' => $userId]);
}

function db_all_students(): array
{
    return fbedu_db()->query(
        "SELECT u.id, u.name, u.phone, u.email, u.created_at,
                (SELECT COUNT(*) FROM enrollments e WHERE e.user_id = u.id AND e.status = 'approved') AS course_count,
                (SELECT COUNT(*) FROM lesson_progress lp WHERE lp.user_id = u.id) AS done_lessons
         FROM users u
         WHERE u.role = 'student'
         ORDER BY u.id DESC"
    )->fetchAll();
}

/* ---------- Blog & Video Posts CMS (Auto-creates table on live MySQL & local SQLite) ---------- */
function db_ensure_posts_table(): void
{
    static $ready = false;
    if ($ready) return;
    $ready = true;
    $pdo = fbedu_db();
    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    if ($driver === 'sqlite') {
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS posts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                slug TEXT NOT NULL UNIQUE,
                post_type TEXT NOT NULL DEFAULT 'article',
                category TEXT NOT NULL DEFAULT 'handwriting',
                title_bn TEXT NOT NULL,
                title_en TEXT NOT NULL,
                excerpt_bn TEXT NOT NULL,
                excerpt_en TEXT NOT NULL,
                body_bn TEXT NOT NULL,
                body_en TEXT NOT NULL,
                cover_image TEXT NULL,
                video_url TEXT NULL,
                is_published INTEGER NOT NULL DEFAULT 1,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            )"
        );
    } else {
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS posts (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                slug VARCHAR(120) NOT NULL UNIQUE,
                post_type ENUM('article', 'video') NOT NULL DEFAULT 'article',
                category VARCHAR(60) NOT NULL DEFAULT 'handwriting',
                title_bn VARCHAR(200) NOT NULL,
                title_en VARCHAR(200) NOT NULL,
                excerpt_bn VARCHAR(320) NOT NULL,
                excerpt_en VARCHAR(320) NOT NULL,
                body_bn TEXT NOT NULL,
                body_en TEXT NOT NULL,
                cover_image VARCHAR(255) NULL,
                video_url VARCHAR(255) NULL,
                is_published TINYINT(1) NOT NULL DEFAULT 1,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    }

    $existingSlugs = array_column($pdo->query('SELECT slug FROM posts')->fetchAll(), 'slug');
    $ins = $pdo->prepare(
        'INSERT INTO posts (slug, post_type, category, title_bn, title_en, excerpt_bn, excerpt_en, body_bn, body_en, cover_image, video_url)
         VALUES (:slug, :type, :cat, :tbn, :ten, :ebn, :een, :bbn, :ben, :img, :vid)'
    );
    $seeds = [
        [
            'slug' => 'hater-lekha-sundor-korar-5-upay',
            'type' => 'article', 'cat' => 'handwriting',
            'tbn'  => 'বাচ্চার হাতের লেখা সুন্দর করার ৫টি কার্যকর নিয়ম',
            'ten'  => '5 Proven Rules to Improve Kids Handwriting Fast',
            'ebn'  => 'সঠিক পেন-গ্রিপ, মাত্রা জ্ঞান এবং প্রতিদিন ১৫ মিনিটের রুল্ড খাতা অনুশীলনে কীভাবে ২৫ দিনে লেখা সুন্দর হয়।',
            'een'  => 'How proper pen grip, matra proportions, and 15-minute daily ruled notebook drills transform handwriting in 25 days.',
            'bbn'  => "১. সঠিক পেন বা পেন্সিল গ্রিপ: কলম খুব শক্ত করে চেপে ধরলে হাত দ্রুত ব্যথা হয় এবং লেখা বাঁকা হয়ে যায়। তর্জনী ও বুড়ো আঙুলের আলতো ব্যালেন্সে কলম ধরার অভ্যাস গড়ুন।\n\n২. বসার ভঙ্গি ও খাতার কোণ: সোজা হয়ে বসে খাতা হালকা বাঁকা (প্রায় ২০ ডিগ্রি) রাখলে হাতের কবজি সহজে মুভ করে।\n\n৩. মাত্রা ও অক্ষরের মাপ: বাংলা বর্ণে পূর্ণমাত্রা, অর্ধমাত্রা ও মাত্রাহীন বর্ণগুলো আলাদা করে চিনতে শেখান এবং প্রতিটি বর্ণের উচ্চতা সমান রাখার চেষ্টা করুন।\n\n৪. শব্দের মাঝে সমান স্পেস: দুটি শব্দের মাঝে অন্তত এক আঙুল বা একটি ছোট অক্ষরের সমান ফাঁকা রাখলে খাতা অনেক পরিচ্ছন্ন দেখায়।\n\n৫. প্রতিদিন ১৫ মিনিট নিয়মিত প্র্যাকটিস: একসাথে ২ ঘণ্টা না লিখে প্রতিদিন মনোযোগ দিয়ে মাত্র ১৫ মিনিট ধীরে ধীরে লিখলে ২৫ দিনেই চোখে পড়ার মতো পরিবর্তন আসে।",
            'ben'  => "1. Relaxed Tripod Pen Grip: Gripping too tightly causes hand fatigue and uneven strokes. Practice a light tripod grip with index and thumb balance.\n\n2. Posture & Notebook Angle: Sit upright and tilt the notebook slightly (~20 degrees) so the wrist glides smoothly across lines.\n\n3. Consistent Letter Size & Matra: Keep baseline alignment steady and maintain clear Bangla matra rules and English ascender/descender heights.\n\n4. Even Word Spacing: Leaving one consistent finger-width gap between words makes exam scripts immediately neat and readable.\n\n5. Daily 15-Minute Focus Drills: Short, mindful daily sessions outperform marathon writing and produce visible results within 25 days.",
            'img'  => 'assets/images/course-handwriting.jpg', 'vid' => null,
        ],
        [
            'slug' => 'bangla-english-arabic-common-mistakes',
            'type' => 'article', 'cat' => 'handwriting',
            'tbn'  => 'বাংলা, ইংরেজি ও আরবি হাতের লেখায় সাধারণ ৫টি ভুল ও সমাধান',
            'ten'  => '5 Common Mistakes in Bangla, English & Arabic Handwriting',
            'ebn'  => 'পরীক্ষার খাতায় লেখা অগোছালো দেখানোর আসল কারণ কী এবং মাত্র ১ সপ্তাহে কীভাবে লাইন সোজা রাখা যায়।',
            'een'  => 'Why exam pages look messy and simple alignment techniques to fix Bangla matra, English baselines, and Arabic curves.',
            'bbn'  => "১. বাংলায় মাত্রার ভুল: অনেক শিক্ষার্থী 'খ', 'গ', 'ণ', 'প', 'শ'-এর মতো অর্ধমাত্রার বর্ণেও পুরো মাত্রা দিয়ে ফেলে। এতে লেখার সৌন্দর্য নষ্ট হয়।\n\n২. ইংরেজি অক্ষরের উচ্চতা না মানা: b, d, h, l উপরে উঠবে এবং g, j, p, q, y নিচে নামবে — এই ৩-লাইনের অনুপাত মানলেই ইংরেজি লেখা প্রিন্টের মতো সুন্দর দেখায়।\n\n৩. আরবি বর্ণের গোলাকার প্রবাহ: আরবি ডান থেকে বামে লেখার সময় বক্ররেখা ও নুকতার অবস্থান ঠিক রাখা জরুরি।\n\n৪. তাড়াহুড়ো করে লেখা: প্রথম ১০ দিন গতি না বাড়িয়ে সঠিক আকৃতিতে লেখার অভ্যাস করলে পরে দ্রুত লিখলেও লেখা সুন্দর থাকে।\n\n৫. মার্জিন ও প্যারাগ্রাফের ফাঁকা জায়গা: পরীক্ষার খাতায় পরিষ্কার মার্জিন ও প্যারার মাঝে সমান স্পেস রাখলে শিক্ষকের দৃষ্টি আকর্ষণ করে।",
            'ben'  => "1. Bangla Matra Errors: Putting full matra on half-matra letters like খ, গ, প, শ breaks visual balance.\n\n2. English Height Ratios: Respecting ascenders (b, d, h, l) and descenders (g, p, y) makes English script look immediately crisp.\n\n3. Arabic Right-to-Left Flow: Keeping smooth curves and balanced dots improves legibility fast.\n\n4. Rushing Too Early: Build clean letter shapes slowly for 10 days before increasing writing speed.\n\n5. Exam Script Margins: Clean left/top margins and even paragraph gaps dramatically improve exam presentation.",
            'img'  => 'assets/images/academy-educator.jpg', 'vid' => null,
        ],
        [
            'slug' => 'drawing-helps-kids-handwriting',
            'type' => 'article', 'cat' => 'drawing',
            'tbn'  => 'ড্রয়িং অনুশীলন কীভাবে বাচ্চার পেন্সিল কন্ট্রোল ও হাতের লেখা সুন্দর করে?',
            'ten'  => 'How Kids Drawing Builds Pencil Control for Neat Handwriting',
            'ebn'  => 'ছোট বাচ্চাদের হাতের আঙুলের জড়তা কাটাতে ৭ দিনের ফ্রি-হ্যান্ড ড্রয়িং কেন সবচেয়ে আনন্দময় মাধ্যম।',
            'een'  => 'Why 7 days of guided freehand shapes, curves, and shading strengthen fine motor skills and neat writing.',
            'bbn'  => "ছোট বাচ্চাদের সরাসরি বারবার অক্ষর লিখতে বললে অনেকেই বিরক্ত হয়ে যায়। কিন্তু সহজ রেখা, বৃত্ত, ঘরবাড়ি, গাছ ও প্রকৃতির ছবি আঁকতে দিলে তারা আনন্দের সাথে পেন্সিল ধরে।\n\nড্রয়িং করার সময় আঙুলের সূক্ষ্ম পেশি (Fine Motor Skills) শক্তিশালী হয় এবং পেন্সিলের চাপ নিয়ন্ত্রণে আসে। ফলে মাত্র ৭ দিনের ড্রয়িং ক্যাম্পের পর বাচ্চাদের হাতের লেখাও অনেক দ্রুত সুন্দর হতে শুরু করে।",
            'ben'  => "Repeating alphabet drills alone can bore young children. Guided drawing of shapes, houses, trees, and gentle shading builds joyful pencil control.\n\nAs fine motor strength and wrist control improve during drawing practice, handwriting neatness improves naturally alongside it.",
            'img'  => 'assets/images/course-drawing.jpg', 'vid' => null,
        ],
        [
            'slug' => 'pen-grip-demo-video-class',
            'type' => 'video', 'cat' => 'handwriting',
            'tbn'  => 'ফ্রি ভিডিও ক্লাস: পেন্সিল ধরার সঠিক নিয়ম ও স্ট্রোক প্র্যাকটিস',
            'ten'  => 'Free Video Lesson: Correct Pencil Grip & Warmup Strokes',
            'ebn'  => 'ছোট শিক্ষার্থীদের হাতের জড়তা কাটিয়ে সুন্দর লেখার ভিত্তি তৈরির প্রথম ফ্রি ভিডিও গাইড।',
            'een'  => 'Watch our introductory video lesson on building relaxed wrist control and clean foundational strokes.',
            'bbn'  => "এই ভিডিও ক্লাসে দেখানো হয়েছে কীভাবে বাচ্চাদের পেন্সিল বা কলম ধরার ভুল অভ্যাস সংশোধন করে সমান্তরাল রেখা ও বৃত্ত অনুশীলন করতে হয়।\n\nভিডিওটি দেখার পর আমাদের হোমপেজের ফ্রি অনলাইন খাতা প্র্যাকটিস প্যাডে গিয়ে বাংলা, ইংরেজি ও আরবি বর্ণ ট্রেস করে প্র্যাকটিস করুন।",
            'ben'  => "This guided video demonstrates how to correct common pencil-grip habits and warm up with parallel lines and smooth circles.\n\nAfter watching, practice tracing Bangla, English, and Arabic letters on our interactive ruled notebook pad.",
            'img'  => 'assets/images/course-handwriting.jpg', 'vid' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
        ],
        [
            'slug' => 'abacus-finger-math-benefits',
            'type' => 'article', 'cat' => 'abacus',
            'tbn'  => 'অ্যাবাকাস ও Hand-Abacus শিখলে বাচ্চার গণিতে মনোযোগ কেন বাড়ে?',
            'ten'  => 'Why Soroban & Hand-Abacus Boost Kids Math Confidence',
            'ebn'  => 'ছোট বয়সে Soroban বিডস ও আঙুলের গণনা শেখা কীভাবে শিশুর স্মৃতিশক্তি, ফোকাস ও দ্রুত হিসাবের দক্ষতা বাড়ায়।',
            'een'  => 'Discover how visual bead arithmetic and finger-math strengthen working memory, concentration, and mental calculation speed.',
            'bbn'  => "অনেক শিক্ষার্থী গণিতের যোগ-বিয়োগ করতে গিয়ে ভয় পায় বা বেশি সময় নেয়। Soroban অ্যাবাকাস এবং Hand-Abacus সংখ্যাগুলোকে ছবি হিসেবে কল্পনা করতে শেখায়।\n\nবাম হাতে দশক (১০–৯০) এবং ডান হাতে একক (১–৯) ব্যবহার করে শিশুরা খেলার ছলেই ০ থেকে ৯৯ পর্যন্ত দ্রুত হিসাব করতে পারে। নিয়মিত অনুশীলনে স্কুলের পরীক্ষায় সময় বাঁচে এবং আত্মবিশ্বাস বাড়ে।",
            'ben'  => "Many young learners feel anxious during timed arithmetic. Soroban and Hand-Abacus turn abstract numbers into clear visual patterns.\n\nBy representing tens (10–90) on the left hand and ones (1–9) on the right hand, kids calculate 0–99 effortlessly while building lasting focus.",
            'img'  => 'assets/images/course-abacus.jpg', 'vid' => null,
        ],
        [
            'slug' => 'hand-abacus-0-to-99-video',
            'type' => 'video', 'cat' => 'abacus',
            'tbn'  => 'ফ্রি ভিডিও: হাতে আঙুলে ০ থেকে ৯৯ গণনা ও Soroban পরিচিতি',
            'ten'  => 'Free Video: Learn 0 to 99 Counting on Your Fingers & Soroban',
            'ebn'  => 'ডান হাতে ১–৯ এবং বাম হাতে ১০–৯০ — মাত্র ১০ মিনিটে Hand-Abacus ও Soroban বিডসের মূল নিয়ম বুঝে নিন।',
            'een'  => 'Master the core rules of right-hand ones (1–9), left-hand tens (10–90), and Soroban beads in this quick visual video.',
            'bbn'  => "এই ভিডিওতে সহজভাবে দেখানো হয়েছে কীভাবে দুই হাতের ১০টি আঙুল দিয়েই ৯৯ পর্যন্ত নির্ভুল যোগ-বিয়োগ করা যায়।\n\nপাশাপাশি আমাদের Abacus Lab পেজে গিয়ে সরাসরি বাংলা ও English ভয়েসসহ প্র্যাকটিস করুন।",
            'ben'  => "Learn how just ten fingers can accurately count and add all the way up to 99.\n\nPractice live right after watching inside our interactive Abacus Lab.",
            'img'  => 'assets/images/course-academic.jpg', 'vid' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
        ],
    ];
    foreach ($seeds as $row) {
        if (!in_array($row['slug'], $existingSlugs, true)) {
            $ins->execute([
                ':slug' => $row['slug'], ':type' => $row['type'], ':cat' => $row['cat'],
                ':tbn'  => $row['tbn'], ':ten' => $row['ten'], ':ebn' => $row['ebn'],
                ':een'  => $row['een'], ':bbn' => $row['bbn'], ':ben' => $row['ben'],
                ':img'  => $row['img'], ':vid' => $row['vid'],
            ]);
        }
    }
}

function db_posts(?string $type = null, int $limit = 30): array
{
    db_ensure_posts_table();
    $where = ['is_published = 1'];
    $params = [];
    if ($type && in_array($type, ['article', 'video'], true)) {
        $where[] = 'post_type = :t';
        $params[':t'] = $type;
    }
    $sql = 'SELECT * FROM posts WHERE ' . implode(' AND ', $where) . ' ORDER BY id DESC LIMIT ' . max(1, (int) $limit);
    $s = fbedu_db()->prepare($sql);
    $s->execute($params);
    return $s->fetchAll();
}

function db_post_by_slug(string $slug): ?array
{
    db_ensure_posts_table();
    $s = fbedu_db()->prepare('SELECT * FROM posts WHERE slug = :s AND is_published = 1 LIMIT 1');
    $s->execute([':s' => $slug]);
    return $s->fetch() ?: null;
}

function db_create_post(array $d): void
{
    db_ensure_posts_table();
    $rawSlug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', (string) ($d['slug'] ?: $d['title_en'] ?: 'post')), '-'));
    $slug = ($rawSlug !== '' ? $rawSlug : 'post') . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
    $type = in_array($d['post_type'] ?? '', ['article', 'video'], true) ? $d['post_type'] : 'article';
    $cat  = in_array($d['category'] ?? '', ['handwriting', 'drawing', 'academic', 'abacus'], true) ? $d['category'] : 'handwriting';
    $img  = trim((string) ($d['cover_image'] ?? ''));
    if ($img === '' || (!str_starts_with($img, 'assets/images/') && !safe_http_url($img))) {
        $img = 'assets/images/course-' . $cat . '.jpg';
    }
    fbedu_db()->prepare(
        'INSERT INTO posts (slug, post_type, category, title_bn, title_en, excerpt_bn, excerpt_en, body_bn, body_en, cover_image, video_url, is_published)
         VALUES (:slug, :type, :cat, :tbn, :ten, :ebn, :een, :bbn, :ben, :img, :vid, 1)'
    )->execute([
        ':slug' => $slug, ':type' => $type, ':cat' => $cat,
        ':tbn'  => $d['title_bn'], ':ten' => $d['title_en'] ?: $d['title_bn'],
        ':ebn'  => $d['excerpt_bn'], ':een' => $d['excerpt_en'] ?: $d['excerpt_bn'],
        ':bbn'  => $d['body_bn'], ':ben' => $d['body_en'] ?: $d['body_bn'],
        ':img'  => $img, ':vid' => safe_http_url($d['video_url'] ?? null),
    ]);
}

function db_delete_post(int $postId): void
{
    db_ensure_posts_table();
    fbedu_db()->prepare('DELETE FROM posts WHERE id = :id')->execute([':id' => $postId]);
}

/* ---------- Utility: YouTube URL -> Privacy-Enhanced Embed URL ---------- */
function youtube_embed_url(?string $url): ?string
{
    if (!$url) return null;
    $url = trim($url);
    if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $url, $m)) {
        return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0';
    }
    return null;
}

/* ---------- CSRF Helpers ---------- */
function fbedu_csrf_token(): string
{
    fbedu_session_start();
    if (empty($_SESSION['fbedu_csrf'])) $_SESSION['fbedu_csrf'] = bin2hex(random_bytes(24));
    return $_SESSION['fbedu_csrf'];
}

function fbedu_verify_csrf(?string $token): bool
{
    fbedu_session_start();
    return is_string($token) && !empty($_SESSION['fbedu_csrf']) && hash_equals($_SESSION['fbedu_csrf'], $token);
}
