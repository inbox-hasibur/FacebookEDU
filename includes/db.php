<?php
/**
 * Lean Dual-Mode PDO Database Layer
 * - Production (InfinityFree): Automatically uses MySQL/MariaDB via config/db.php
 * - Local Preview (Zero-Config): Automatically initializes & seeds database/local.sqlite
 *   so Sprint 2 features work live immediately before MySQL credentials are added.
 */

function fbedu_db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $cfgFile = __DIR__ . '/../config/db.php';
    if (is_file($cfgFile)) {
        $c = require $cfgFile;
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $c['host'],
            $c['port'] ?? '3306',
            $c['database'],
            $c['charset'] ?? 'utf8mb4'
        );
        $pdo = new PDO($dsn, $c['username'], $c['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        return $pdo;
    }

    // Local SQLite zero-config preview fallback
    $sqlitePath = __DIR__ . '/../database/local.sqlite';
    $needsInit = !is_file($sqlitePath) || filesize($sqlitePath) === 0;
    $pdo = new PDO('sqlite:' . $sqlitePath, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON;');

    if ($needsInit) {
        fbedu_init_sqlite($pdo);
    }

    return $pdo;
}

function fbedu_init_sqlite(PDO $pdo): void
{
    $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
    // Convert MySQL-specific syntax cleanly to SQLite for local dev preview
    $sql = preg_replace('/^SET\s+.*?;\s*$/mi', '', $sql);
    $sql = preg_replace('/ENGINE=InnoDB.*?;/i', ';', $sql);
    $sql = preg_replace('/\b(INT|SMALLINT)\s+UNSIGNED\s+AUTO_INCREMENT\s+PRIMARY\s+KEY/i', 'INTEGER PRIMARY KEY AUTOINCREMENT', $sql);
    $sql = preg_replace('/\b(INT|SMALLINT|TINYINT\(\d+\))\s+UNSIGNED/i', 'INTEGER', $sql);
    $sql = preg_replace('/\bTINYINT\(\d+\)/i', 'INTEGER', $sql);
    $sql = preg_replace('/ENUM\([^)]+\)/i', 'TEXT', $sql);
    $pdo->exec($sql);
}

function db_courses(?string $category = null, ?string $duration = null, string $sort = 'default'): array
{
    $pdo = fbedu_db();
    $where = ['c.is_active = 1'];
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
            FROM courses c
            WHERE ' . implode(' AND ', $where) . '
            ORDER BY ' . $orderBy;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function db_course_by_slug(string $slug): ?array
{
    $stmt = fbedu_db()->prepare('SELECT * FROM courses WHERE slug = :slug AND is_active = 1 LIMIT 1');
    $stmt->execute([':slug' => $slug]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function db_course_modules(int $courseId): array
{
    $pdo = fbedu_db();
    $mStmt = $pdo->prepare('SELECT * FROM course_modules WHERE course_id = :cid ORDER BY sort_order ASC, id ASC');
    $mStmt->execute([':cid' => $courseId]);
    $modules = $mStmt->fetchAll();

    $lStmt = $pdo->prepare('SELECT * FROM module_lessons WHERE module_id = :mid ORDER BY sort_order ASC, id ASC');
    foreach ($modules as &$mod) {
        $lStmt->execute([':mid' => $mod['id']]);
        $mod['lessons'] = $lStmt->fetchAll();
    }
    return $modules;
}

function db_course_batches(int $courseId): array
{
    $stmt = fbedu_db()->prepare('SELECT * FROM batches WHERE course_id = :cid AND is_open = 1 ORDER BY id ASC');
    $stmt->execute([':cid' => $courseId]);
    return $stmt->fetchAll();
}

function db_create_enrollment(array $data): string
{
    $pdo = fbedu_db();
    $ref = 'FE-' . date('ym') . '-' . strtoupper(bin2hex(random_bytes(2)));

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO enrollments
                (reference_code, course_id, batch_id, student_name, student_class, guardian_name, phone, payment_method, trx_id, amount_bdt, notes)
             VALUES
                (:ref, :cid, :bid, :sname, :sclass, :gname, :phone, :pmethod, :trx, :amount, :notes)'
        );
        $stmt->execute([
            ':ref'     => $ref,
            ':cid'     => (int) $data['course_id'],
            ':bid'     => $data['batch_id'] ? (int) $data['batch_id'] : null,
            ':sname'   => $data['student_name'],
            ':sclass'  => $data['student_class'],
            ':gname'   => $data['guardian_name'],
            ':phone'   => $data['phone'],
            ':pmethod' => $data['payment_method'],
            ':trx'     => $data['trx_id'] ?: null,
            ':amount'  => (int) $data['amount_bdt'],
            ':notes'   => $data['notes'] ?: null,
        ]);

        if (!empty($data['batch_id'])) {
            $uStmt = $pdo->prepare('UPDATE batches SET enrolled_count = enrolled_count + 1 WHERE id = :bid AND enrolled_count < max_seats');
            $uStmt->execute([':bid' => (int) $data['batch_id']]);
        }

        $pdo->commit();
        return $ref;
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $ex;
    }
}

function db_enrollment_by_ref(string $ref): ?array
{
    $stmt = fbedu_db()->prepare(
        'SELECT e.*, c.title_bn, c.title_en, c.slug, b.name_bn AS batch_bn, b.name_en AS batch_en, b.schedule_bn, b.schedule_en
         FROM enrollments e
         JOIN courses c ON c.id = e.course_id
         LEFT JOIN batches b ON b.id = e.batch_id
         WHERE e.reference_code = :ref LIMIT 1'
    );
    $stmt->execute([':ref' => $ref]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function fbedu_csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['fbedu_csrf'])) {
        $_SESSION['fbedu_csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['fbedu_csrf'];
}

function fbedu_verify_csrf(?string $token): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    return is_string($token) && !empty($_SESSION['fbedu_csrf']) && hash_equals($_SESSION['fbedu_csrf'], $token);
}
