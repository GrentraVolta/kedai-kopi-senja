<?php

declare(strict_types=1);

function current_user(): ?array
{
    static $loaded = false;
    static $user = null;

    if ($loaded) {
        return $user;
    }
    $loaded = true;

    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        return null;
    }

    $statement = db()->prepare('SELECT id, nama, username, role, is_active FROM users WHERE id = ? LIMIT 1');
    $statement->execute([(int) $userId]);
    $record = $statement->fetch();

    if (!$record || (int) $record['is_active'] !== 1) {
        unset($_SESSION['user_id']);
        return null;
    }

    $user = $record;
    return $user;
}

function require_login(): void
{
    if (!current_user()) {
        redirect('login');
    }
}

function attempt_login(string $username, string $password): bool
{
    $statement = db()->prepare('SELECT id, password_hash, is_active FROM users WHERE username = ? LIMIT 1');
    $statement->execute([$username]);
    $record = $statement->fetch();

    if (!$record || (int) $record['is_active'] !== 1 || !password_verify($password, $record['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $record['id'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    unset($_SESSION['login_errors']);
    return true;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
