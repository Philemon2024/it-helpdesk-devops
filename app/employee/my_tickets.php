
<?php
require_once __DIR__ . '/../includes/auth.php';

require_role('employee');

$user = current_user();

$statement = db()->prepare(
    "SELECT
        tickets.id,
        tickets.title,
        tickets.priority,
        tickets.status,
        tickets.created_at,
        categories.category_name
    FROM tickets
    INNER JOIN categories
        ON tickets.category_id = categories.id
    WHERE tickets.user_id = ?
    ORDER BY tickets.created_at DESC"
);

$statement->execute([$user['id']]);
$tickets = $statement->fetchAll();
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container">
    <h1>My Support Tickets</h1>

    <p>
        <a href="<?= BASE_URL ?>/app/employee/create_ticket.php">
            Create New Ticket
        </a>
    </p>

    <?php if (empty($tickets)): ?>
        <p>You have not submitted any tickets yet.</p>
    <?php else: ?>

        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Date Submitted</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><?= e((string)$ticket['id']) ?></td>
                        <td><?= e($ticket['title']) ?></td>
                        <td><?= e($ticket['category_name']) ?></td>
                        <td><?= e(ucfirst($ticket['priority'])) ?></td>
                        <td>
                            <span class="status-badge status-<?= e(str_replace('_', '_', $ticket['status'])) ?>">
                                <?= e(ucfirst(str_replace('_', ' ', $ticket['status']))) ?>
                            </span>
                        </td>
                        <td><?= e($ticket['created_at']) ?></td>
                        <td>
    <a href="<?= BASE_URL ?>/app/employee/ticket_details.php?id=<?= e((string)$ticket['id']) ?>">
        View Details
    </a>
</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>

    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
