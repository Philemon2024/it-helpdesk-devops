
<?php
require_once __DIR__ . '/../includes/auth.php';

require_login();

$user = current_user();
$ticketId = (int)($_GET['id'] ?? 0);

if ($ticketId <= 0) {
    exit('Invalid ticket ID.');
}

// Only the ticket owner or assigned technician can access it.
$statement = db()->prepare(
    "SELECT tickets.*, users.full_name AS employee_name,
            categories.category_name
     FROM tickets
     INNER JOIN users ON tickets.user_id = users.id
     INNER JOIN categories ON tickets.category_id = categories.id
     WHERE tickets.id = ?
     AND (
        tickets.user_id = ?
        OR tickets.technician_id = ?
        OR ? = 'admin'
     )"
);

$statement->execute([
    $ticketId,
    $user['id'],
    $user['id'],
    $user['role']
]);

$ticket = $statement->fetch();

if (!$ticket) {
    http_response_code(404);
    exit('Ticket not found or access denied.');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $comment = trim($_POST['comment'] ?? '');

    if ($comment === '') {
        $message = 'Please enter a comment.';
    } elseif (in_array($ticket['status'], ['resolved', 'closed'], true)) {
        $message = 'This ticket is closed for comments.';
    } else {
        $insert = db()->prepare(
            "INSERT INTO ticket_comments
             (ticket_id, user_id, comment)
             VALUES (?, ?, ?)"
        );

        $insert->execute([
            $ticketId,
            $user['id'],
            $comment
        ]);

        redirect('/app/employee/ticket_details.php?id=' . $ticketId);
    }
}

$commentsQuery = db()->prepare(
    "SELECT ticket_comments.*, users.full_name, users.role
     FROM ticket_comments
     INNER JOIN users ON ticket_comments.user_id = users.id
     WHERE ticket_comments.ticket_id = ?
     ORDER BY ticket_comments.created_at ASC"
);

$commentsQuery->execute([$ticketId]);
$comments = $commentsQuery->fetchAll();
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container">
    <h1>Ticket #<?= e((string)$ticket['id']) ?></h1>

    <div class="card">
        <h2><?= e($ticket['title']) ?></h2>

        <p><strong>Employee:</strong>
            <?= e($ticket['employee_name']) ?></p>

        <p><strong>Category:</strong>
            <?= e($ticket['category_name']) ?></p>

        <p><strong>Priority:</strong>
            <?= e(ucfirst($ticket['priority'])) ?></p>

        <p><strong>Status:</strong>
            <span class="status-badge status-<?= e(str_replace('_', '_', $ticket['status'])) ?>">
                <?= e(ucfirst(str_replace('_', ' ', $ticket['status']))) ?>
            </span>
        </p>

        <p><strong>Description:</strong></p>
        <p><?= nl2br(e($ticket['description'])) ?></p>
    </div>

    <h2>Conversation</h2>

    <?php foreach ($comments as $comment): ?>
        <div class="card">
            <strong><?= e($comment['full_name']) ?></strong>
            <small>(<?= e(ucfirst($comment['role'])) ?>)</small>

            <p><?= nl2br(e($comment['comment'])) ?></p>

            <small><?= e($comment['created_at']) ?></small>
        </div>
    <?php endforeach; ?>

    <?php if (empty($comments)): ?>
        <p>No comments yet.</p>
    <?php endif; ?>

    <?php if (!in_array($ticket['status'], ['resolved', 'closed'], true)): ?>

        <?php if ($message): ?>
            <p><?= e($message) ?></p>
        <?php endif; ?>

        <form method="POST">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <label>Add Comment</label>

            <textarea
                name="comment"
                rows="4"
                required
            ></textarea>

            <button type="submit">Send Comment</button>
        </form>

    <?php endif; ?>

    <p>
        <a href="<?= BASE_URL . dashboard_url() ?>">
            Back to Dashboard
        </a>
        <?php if ($user['role'] === 'employee'): ?>
            <span aria-hidden="true"> | </span>
            <a href="<?= BASE_URL ?>/app/employee/my_tickets.php">
                Back to My Tickets
            </a>
        <?php elseif ($user['role'] === 'technician'): ?>
            <span aria-hidden="true"> | </span>
            <a href="<?= BASE_URL ?>/app/technician/assigned_tickets.php">
                Back to Assigned Tickets
            </a>
        <?php endif; ?>
    </p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
