<?php
/** Authentification de l'espace admin (session). */

function current_user(): ?array {
    if (empty($_SESSION['uid'])) return null;
    static $user = null;
    if ($user === null) {
        $user = q1("SELECT id, username FROM users WHERE id = ?", [$_SESSION['uid']]) ?: null;
    }
    return $user;
}

function require_login(): void {
    if (!current_user()) {
        redirect('admin/login.php');
    }
}

function attempt_login(string $username, string $password): bool {
    $u = q1("SELECT id, password_hash FROM users WHERE username = ?", [$username]);
    if ($u && password_verify($password, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$u['id'];
        return true;
    }
    return false;
}

function logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
