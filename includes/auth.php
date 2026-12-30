<?php
/**
 * Lean Session Authentication Helper (Student & Admin)
 */

require_once __DIR__ . '/db.php';

function fbedu_session_start(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => '/']);
        session_start();
    }
}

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

function auth_attempt(string $identifier, string $password): ?array
{
    $id = preg_replace('/\s+/', '', trim($identifier));
    $s = fbedu_db()->prepare('SELECT * FROM users WHERE phone = :p OR email = :e LIMIT 1');
    $s->execute([':p' => $id, ':e' => $id]);
    $u = $s->fetch();
    if (!$u || !password_verify($password, $u['password_hash'])) {
        return null;
    }
    fbedu_session_start();
    session_regenerate_id(true);
    $_SESSION['fbedu_uid'] = (int) $u['id'];
    $_SESSION['fbedu_role'] = $u['role'];
    return $u;
}

function auth_logout(): void
{
    fbedu_session_start();
    $_SESSION = [];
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
