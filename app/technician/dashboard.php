
<?php
require_once __DIR__ . '/../includes/auth.php';

require_role('technician');

$user = current_user();
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container">
    <h1>Technician Dashboard</h1>

    <p>Welcome, <?= e($user['name']) ?>!</p>

    <div class="dashboard-grid">
        <div class="card">
            <h3>Assigned Tickets</h3>
            <p>View support tickets assigned to you.</p>
            <a href="<?= BASE_URL ?>/app/technician/assigned_tickets.php">
    View Assigned Tickets
</a>
        </div>

        <div class="card">
            <h3>Open Tickets</h3>
            <p>Review unresolved technical problems.</p>
            <a href="<?= BASE_URL ?>/app/technician/assigned_tickets.php">
                View Open Tickets
            </a>
        </div>

        <div class="card">
            <h3>My Profile</h3>
            <p><?= e($user['email']) ?></p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
