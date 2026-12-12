<?php

require_once __DIR__ . '/../includes/auth.php';

if (is_logged_in()) {
    redirect(dashboard_url());
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !is_string($password)
    ) {
        $error = 'Invalid email or password.';

    } else {

        $stmt = db()->prepare(
            "SELECT id, full_name, email, password, role, is_active
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch();

        if (
            $user &&
            (int)$user['is_active'] === 1 &&
            password_verify($password, $user['password'])
        ) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];

            redirect(dashboard_url());

        } else {

            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login';

require_once __DIR__ . '/../includes/header.php';

?>

<div class="form-container">

    <h3 class="text-center mb-4">
        IT Helpdesk Login
    </h3>

    <?php if (isset($_GET['registered'])): ?>

        <div class="alert alert-success">
            Registration successful. Please login.
        </div>

    <?php endif; ?>

    <?php if ($error): ?>

        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <div class="mb-3">

            <label class="form-label">
                Email Address
            </label>

            <input type="email"
                   name="email"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Password
            </label>

            <input type="password"
                   name="password"
                   class="form-control"
                   required>

        </div>

        <button class="btn btn-primary w-100">
            Login
        </button>

    </form>

    <p class="text-center mt-3">

        Don't have an account?

        <a href="register.php">Register</a>

    </p>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>