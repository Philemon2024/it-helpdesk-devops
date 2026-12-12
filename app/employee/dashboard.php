
<?php
require_once __DIR__ . '/../includes/auth.php';

require_role('employee');

$user = current_user();
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container">
    <h1>Employee Dashboard</h1>

    <p>Welcome, <?= e($user['name']) ?>!</p>

    <div class="dashboard-grid">
        <div class="card">
            <h3>My Support Tickets</h3>
            <p>View and track your support requests.</p>
            <a href="<?= BASE_URL ?>/app/employee/my_tickets.php">
    View My Tickets
</a>
        </div>

        <div class="card">
            <h3>Create New Ticket</h3>
            <p>Report a technical problem to the IT team.</p>
            <a href="<?= BASE_URL ?>/app/employee/create_ticket.php">
    Create Ticket
</a>
        </div>

        <div class="card">
            <h3>My Profile</h3>
            <p>View your account information.</p>
            <p><?= e($user['email']) ?></p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
