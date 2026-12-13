
<?php
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $ticketId = (int)($_POST['ticket_id'] ?? 0);
    $technicianId = (int)($_POST['technician_id'] ?? 0);

    if ($ticketId <= 0 || $technicianId <= 0) {
        $message = 'Please select a valid ticket and technician.';
    } else {
        // Verify that the selected user is an active technician.
        $check = db()->prepare(
            "SELECT id FROM users
             WHERE id = ? AND role = 'technician' AND is_active = 1"
        );

        $check->execute([$technicianId]);

        if (!$check->fetch()) {
            $message = 'Selected technician is not valid.';
        } else {
            // Assign the technician to the ticket.
            $update = db()->prepare(
                "UPDATE tickets
                 SET technician_id = ?,
                     status = 'open',
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = ?"
            );

            $update->execute([$technicianId, $ticketId]);

            if ($update->rowCount() > 0) {
                $message = 'Technician assigned successfully.';
            } else {
                $message = 'Ticket not found or assignment unchanged.';
            }
        }
    }
}

// Retrieve all tickets.
$tickets = db()->query(
    "SELECT
        tickets.id,
        tickets.title,
        tickets.priority,
        tickets.status,
        tickets.created_at,
        tickets.technician_id,
        employee.full_name AS employee_name,
        technician.full_name AS technician_name,
        categories.category_name
     FROM tickets
     INNER JOIN users AS employee
        ON tickets.user_id = employee.id
     INNER JOIN categories
        ON tickets.category_id = categories.id
     LEFT JOIN users AS technician
        ON tickets.technician_id = technician.id
     ORDER BY tickets.created_at DESC"
)->fetchAll();

// Retrieve active technicians.
$technicians = db()->query(
    "SELECT id, full_name
     FROM users
     WHERE role = 'technician' AND is_active = 1
     ORDER BY full_name"
)->fetchAll();
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container">

    <h1>Manage Support Tickets</h1>

    <?php if ($message): ?>
        <p><?= e($message) ?></p>
    <?php endif; ?>

    <?php if (empty($tickets)): ?>
        <p>No support tickets have been submitted.</p>
    <?php else: ?>

        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Employee</th>
                    <th>Category</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Technician</th>
                    <th>Assignment</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><?= e((string)$ticket['id']) ?></td>

                        <td><?= e($ticket['title']) ?></td>

                        <td><?= e($ticket['employee_name']) ?></td>

                        <td><?= e($ticket['category_name']) ?></td>

                        <td><?= e(ucfirst($ticket['priority'])) ?></td>

                        <td>
                            <span class="status-badge status-<?= e(str_replace('_', '_', $ticket['status'])) ?>">
                                <?= e(ucfirst(str_replace('_', ' ', $ticket['status']))) ?>
                            </span>
                        </td>

                        <td>
                            <?= e($ticket['technician_name'] ?? 'Unassigned') ?>
                        </td>

                        <td>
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

                                <select name="technician_id" required>
                                    <option value="">Select Technician</option>

                                    <?php foreach ($technicians as $technician): ?>
                                        <option
                                            value="<?= e((string)$technician['id']) ?>"
                                            <?= (int)$ticket['technician_id'] === (int)$technician['id'] ? 'selected' : '' ?>
                                        >
                                            <?= e($technician['full_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <button type="submit">Assign</button>

                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
