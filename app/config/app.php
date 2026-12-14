
<?php

// Application name
define('APP_NAME', 'IT Helpdesk Management System');

// Application URL
$baseUrl = getenv('APP_BASE_URL');

if ($baseUrl === false) {
    $baseUrl = '/it-helpdesk-devops';
}

define('BASE_URL', rtrim($baseUrl, '/'));

// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Escape HTML output
function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Redirect to another application page
function redirect($path)
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

// Generate CSRF token
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verify_csrf()
{
    $submittedToken = $_POST['csrf_token'] ?? '';

    return isset($_SESSION['csrf_token'])
        && is_string($submittedToken)
        && hash_equals(
            $_SESSION['csrf_token'],
            $submittedToken
        );
}
