<?php

require_once __DIR__ . '/../includes/auth.php';

if (is_logged_in()) {
    redirect(dashboard_url());
}

$roles = [
    'employee' => 'Employee',
    'technician' => 'Technician',
    'admin' => 'Administrator'
];
$requestedRole = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['role'] ?? '')
    : ($_GET['role'] ?? '');
$selectedRole = is_string($requestedRole) ? $requestedRole : '';
$error = '';

if ($selectedRole !== '' && !array_key_exists($selectedRole, $roles)) {
    http_response_code(400);
    $selectedRole = '';
    $error = 'Please choose a valid account type from the home page.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    if ($error === '') {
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
                password_verify($password, $user['password']) &&
                ($selectedRole === '' || $user['role'] === $selectedRole)
            ) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];

                redirect(dashboard_url());

            } else {

                $error = 'Invalid email, password, or account type.';
            }
        }
    }
}

$pageTitle = $selectedRole === '' ? 'Login' : $roles[$selectedRole] . ' Login';

require_once __DIR__ . '/../includes/header.php';

?>

<div class="form-container">

    <h3 class="text-center mb-4">
        <?= $selectedRole === '' ? 'IT Helpdesk Login' : e($roles[$selectedRole] . ' Login') ?>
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
        <?php if ($selectedRole !== ''): ?>
            <input type="hidden" name="role" value="<?= e($selectedRole) ?>">
        <?php endif; ?>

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

    <?php if ($selectedRole === '' || $selectedRole === 'employee'): ?>
        <p class="text-center mt-3">
            Don't have an account?
            <a href="register.php">Register</a>
        </p>
    <?php endif; ?>

    <p class="text-center mt-3">
        <a href="<?= BASE_URL ?>/index.php">Choose a different account type</a>
    </p>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>