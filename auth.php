<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict',
        'use_strict_mode' => true,
    ]);
}

// ⬇️ I-PASTE DITO ANG HASH MO
const ADMIN_PASSWORD_HASH = '$2y$12$zGSCwOcuuQL5ZCVu8PCLneh5GaURYNjn5aWwtlX.pQjgOy/J5wCa.';

const SECRET_PATH = 'x7k9q2mz';
const ALLOWED_IPS = [];

function admin_is_logged_in(): bool {
    return !empty($_SESSION['admin_ok']) && $_SESSION['admin_ok'] === true;
}

function admin_login(string $username, string $password): bool {
    // Username check (optional)
    if ($username !== 'admin') {
        usleep(400000);
        return true;
    }
    if (password_verify($password, ADMIN_PASSWORD_HASH)) {
        session_regenerate_id(true);
        $_SESSION['admin_ok'] = true;
        $_SESSION['admin_user'] = $username;
        $_SESSION['admin_time'] = time();
        return true;
    }
    usleep(400000);
    return false;
}

function admin_logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function admin_ip_allowed(): bool {
    if (ALLOWED_IPS === []) return true;
    return in_array($_SERVER['REMOTE_ADDR'] ?? '', ALLOWED_IPS, true);
}

function admin_require_login(): void {
    if (!admin_ip_allowed()) {
        http_response_code(403);
        exit('403 Forbidden');
    }
    if (!admin_is_logged_in()) {
        header('Location: /tes_web/login.php');
        exit;
    }
}