
<?php
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$user = current_user();

$connection = db();

$totalUsers = $connection->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$totalTickets = $connection->query(
    "SELECT COUNT(*) FROM tickets"
)->fetchColumn();

$openTickets = $connection->query(
    "SELECT COUNT(*) FROM tickets WHERE status = 'open'"
)->fetchColumn();

$resolvedTickets = $connection->query(
    "SELECT COUNT(*) FROM tickets WHERE status = 'resolved'"
)->fetchColumn();
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container">
    <h1>Administrator Dashboard</h1>

    <p>Welcome, <?= e($user['name']) ?>!</p>

    <div class="dashboard-grid">

        <div class="card">
            <h3>Total Users</h3>
            <h2><?= e((string)$totalUsers) ?></h2>
        </div>

        <div class="card">
            <h3>Total Tickets</h3>
            <h2><?= e((string)$totalTickets) ?></h2>
        </div>

        <div class="card">
            <h3>Open Tickets</h3>
            <h2><?= e((string)$openTickets) ?></h2>
        </div>

        <div class="card">
            <h3>Resolved Tickets</h3>
            <h2><?= e((string)$resolvedTickets) ?></h2>
        </div>

    </div>

    <div class="card">
        <h3>System Management</h3>
        <p>Manage users, technicians, categories and support tickets.</p>
        <a href="#">Manage Users</a>
        |
        <a href="<?= BASE_URL ?>/app/admin/manage_tickets.php">
    Manage Tickets
</a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
