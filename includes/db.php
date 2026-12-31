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
