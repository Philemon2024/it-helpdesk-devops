
<?php
require_once __DIR__ . '/../includes/auth.php';

require_role('technician');

$user = current_user();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $ticketId = (int)($_POST['ticket_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    $allowedStatuses = ['in_progress', 'resolved'];

    if (
        $ticketId <= 0 ||
        !in_array($status, $allowedStatuses, true)
    ) {
        $message = 'Invalid ticket information.';
    } else {
        $statement = db()->prepare(
            "UPDATE tickets
             SET status = ?,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = ?
             AND technician_id = ?"
        );

        $statement->execute([
            $status,
            $ticketId,
            $user['id']
        ]);

        if ($statement->rowCount() > 0) {
            $message = 'Ticket status updated successfully.';
        } else {
            $message = 'Ticket not found or no change was made.';
        }
    }
}

$statement = db()->prepare(
    "SELECT
        tickets.id,
        tickets.title,
        tickets.description,
        tickets.priority,
        tickets.status,
        tickets.created_at,
        categories.category_name,
        users.full_name AS employee_name
     FROM tickets
     INNER JOIN categories
        ON tickets.category_id = categories.id
     INNER JOIN users
        ON tickets.user_id = users.id
     WHERE tickets.technician_id = ?
     ORDER BY tickets.created_at DESC"
);

$statement->execute([$user['id']]);
$tickets = $statement->fetchAll();
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container">

    <h1>My Assigned Tickets</h1>

    <p>Welcome, <?= e($user['name']) ?>!</p>

    <?php if ($message): ?>
        <p><?= e($message) ?></p>
    <?php endif; ?>

    <?php if (empty($tickets)): ?>

        <div class="card">
            <h3>No Assigned Tickets</h3>
            <p>No tickets have been assigned to you yet.</p>
        </div>

    <?php else: ?>

        <?php foreach ($tickets as $ticket): ?>

            <div class="card">

                <h3>
                    Ticket #<?= e((string)$ticket['id']) ?>:
                    <?= e($ticket['title']) ?>
                </h3>

                <p>
                    <strong>Employee:</strong>
                    <?= e($ticket['employee_name']) ?>
                </p>

                <p>
                    <strong>Category:</strong>
                    <?= e($ticket['category_name']) ?>
                </p>

                <p>
                    <strong>Priority:</strong>
                    <?= e(ucfirst($ticket['priority'])) ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="status-badge status-<?= e(str_replace('_', '_', $ticket['status'])) ?>">
                        <?= e(ucfirst(str_replace('_', ' ', $ticket['status']))) ?>
                    </span>
                </p>

                <p>
                    <strong>Description:</strong>
                </p>

                <p>
                    <?= nl2br(e($ticket['description'])) ?>
                </p>

                <p>
                    <strong>Date Submitted:</strong>
                    <?= e($ticket['created_at']) ?>
                </p>

                <!-- View Ticket Conversation -->
                <p>
                    <a href="<?= BASE_URL ?>/app/employee/ticket_details.php?id=<?= e((string)$ticket['id']) ?>">
                        View Conversation
                    </a>
                </p>

                <!-- Update Ticket Status -->
                <?php if (!in_array($ticket['status'], ['resolved', 'closed'], true)): ?>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e(csrf_token()) ?>"
                        >

                        <input
                            type="hidden"
                            name="ticket_id"
                            value="<?= e((string)$ticket['id']) ?>"
                        >

                        <label>Update Ticket Status</label>

                        <select name="status" required>
                            <option value="in_progress">
                                In Progress
                            </option>

                            <option value="resolved">
                                Resolved
                            </option>
                        </select>

                        <button type="submit">
                            Update Ticket
                        </button>

                    </form>

                <?php else: ?>

                    <p>This ticket has been resolved or closed.</p>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
