
<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

function db(): PDO
{
    static $connection = null;

    if ($connection === null) {
        $database = new Database();
        $connection = $database->connect();
    }

    return $connection;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function current_user(): ?array
{
    if (!is_logged_in()) {
        return null;
    }

    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'role' => $_SESSION['user_role']
    ];
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('/app/auth/login.php');
    }
}

function require_role(string $role): void
{
    require_login();

    if ($_SESSION['user_role'] !== $role) {
        http_response_code(403);
        exit('Access denied. You do not have permission.');
    }
}

function dashboard_url(): string
{
    $role = $_SESSION['user_role'] ?? '';

    return match ($role) {
        'admin' => '/app/admin/dashboard.php',
        'technician' => '/app/technician/dashboard.php',
        'employee' => '/app/employee/dashboard.php',
        default => '/app/auth/login.php'
    };
}
