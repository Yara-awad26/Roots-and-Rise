<?php
/**
 * includes/auth.php
 * --------------------------------------------------------------------------
 * Login state (PHP session), CSRF protection and one-time messages.
 * Owner: Member 1.
 */

function auth_start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// The logged-in user (id, full_name, email) or null
function current_user(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }
    $id = $_SESSION['user_id'] ?? null;
    $user = $id ? user_find((int) $id) : null;
    if ($user === null) {
        unset($_SESSION['user_id']);
    }
    return $user;
}

function login_user(int $userId): void
{
    session_regenerate_id(true);   // a new session id after login (prevents session fixation)
    $_SESSION['user_id'] = $userId;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/* ---------- CSRF: every form that changes data carries a secret token ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

// Stops the request if the form was not sent from this site
function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(400);
        exit('انتهت صلاحية الصفحة. ارجعي للصفحة السابقة وحدّثيها ثم أعيدي المحاولة.');
    }
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/* ---------- Flash: a message shown once after a redirect ---------- */

function flash_set(string $message): void
{
    $_SESSION['flash'] = $message;
}

function flash_get(): string
{
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $message;
}
