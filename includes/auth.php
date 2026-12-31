<?php
/**
 * Hardened Session Authentication Helper (Student & Admin)
 * - Strict cookie params, brute-force cooldown, full logout cookie clearing
 */

require_once __DIR__ . '/db.php';

function auth_user(): ?array
{
    fbedu_session_start();
    if (empty($_SESSION['fbedu_uid'])) return null;
    static $cached = null;
    if ($cached !== null && (int) $cached['id'] === (int) $_SESSION['fbedu_uid']) {
        return $cached;
    }
    $s = fbedu_db()->prepare('SELECT id, name, phone, email, role FROM users WHERE id = :id LIMIT 1');
    $s->execute([':id' => (int) $_SESSION['fbedu_uid']]);
    $cached = $s->fetch() ?: null;
    return $cached;
}

function auth_rate_limited(): int
{
    fbedu_session_start();
    $until = (int) ($_SESSION['fbedu_lock_until'] ?? 0);
    return $until > time() ? ($until - time()) : 0;
}

function auth_attempt(string $identifier, string $password): ?array
{
    fbedu_session_start();
    if (auth_rate_limited() > 0) {
        return null;
    }
    $id = preg_replace('/\s+/', '', trim($identifier));
    $s = fbedu_db()->prepare('SELECT * FROM users WHERE phone = :p OR email = :e LIMIT 1');
    $s->execute([':p' => $id, ':e' => $id]);
    $u = $s->fetch();
    if (!$u || !password_verify($password, $u['password_hash'])) {
        $fails = ((int) ($_SESSION['fbedu_login_fails'] ?? 0)) + 1;
        $_SESSION['fbedu_login_fails'] = $fails;
        if ($fails >= 5) {
            $_SESSION['fbedu_lock_until'] = time() + 60;
            $_SESSION['fbedu_login_fails'] = 0;
        }
        return null;
    }
    unset($_SESSION['fbedu_login_fails'], $_SESSION['fbedu_lock_until']);
    session_regenerate_id(true);
    $_SESSION['fbedu_uid'] = (int) $u['id'];
    $_SESSION['fbedu_role'] = $u['role'];
    return $u;
}

function auth_logout(): void
{
    fbedu_session_start();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'] ?: '/',
            'domain'   => $p['domain'] ?? '',
            'secure'   => (bool) ($p['secure'] ?? false),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    session_destroy();
}

function require_login(): array
{
    $u = auth_user();
    if (!$u) {
        header('Location: login.php');
        exit;
    }
    return $u;
}

function require_admin(): array
{
    $u = require_login();
    if ($u['role'] !== 'admin') {
        header('Location: portal.php');
        exit;
    }
    return $u;
}
