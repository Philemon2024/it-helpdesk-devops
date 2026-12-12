
<?php
require_once __DIR__ . '/../includes/auth.php';

require_role('employee');

$user = current_user();
$message = '';

$categories = db()->query(
    "SELECT id, category_name FROM categories ORDER BY category_name"
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $priority = $_POST['priority'] ?? 'medium';

    $allowedPriorities = ['low', 'medium', 'high', 'urgent'];

    if (
        $title === '' ||
        $description === '' ||
        $categoryId <= 0 ||
        !in_array($priority, $allowedPriorities, true)
    ) {
        $message = 'Please complete all fields correctly.';
    } else {
        $check = db()->prepare(
            "SELECT id FROM categories WHERE id = ?"
        );
        $check->execute([$categoryId]);

        if (!$check->fetch()) {
            $message = 'Please select a valid category.';
        } else {
            $statement = db()->prepare(
                "INSERT INTO tickets
                (user_id, category_id, title, description, priority)
                VALUES (?, ?, ?, ?, ?)"
            );

            $statement->execute([
                $user['id'],
                $categoryId,
                $title,
                $description,
                $priority
            ]);

            redirect('/app/employee/my_tickets.php');
        }
    }
}
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container">
    <h1>Create Support Ticket</h1>

    <?php if ($message): ?>
        <p class="error-message"><?= e($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <label>Problem Title</label>
        <input
            type="text"
            name="title"
            maxlength="150"
            required
        >

        <label>Problem Category</label>
        <select name="category_id" required>
            <option value="">Select Category</option>

            <?php foreach ($categories as $category): ?>
                <option value="<?= e((string)$category['id']) ?>">
                    <?= e($category['category_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Priority</label>
        <select name="priority" required>
            <option value="low">Low</option>
            <option value="medium" selected>Medium</option>
            <option value="high">High</option>
            <option value="urgent">Urgent</option>
        </select>

        <label>Problem Description</label>
        <textarea
            name="description"
            rows="6"
            required
        ></textarea>

        <button type="submit">Submit Ticket</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
