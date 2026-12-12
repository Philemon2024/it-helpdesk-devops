<?php

require_once __DIR__ . '/../includes/auth.php';

if (is_logged_in()) {
    redirect(dashboard_url());
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (
        $name === '' ||
        strlen($name) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150 ||
        !is_string($password) ||
        strlen($password) < 10 ||
        strlen($password) > 72
    ) {
        $error = 'Enter valid details and a password of at least 10 characters.';

    } elseif (!is_string($confirm) || $password !== $confirm) {

        $error = 'Passwords do not match.';

    } else {

        try {

            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = db()->prepare(
                "INSERT INTO users
                (full_name, email, password, role)
                VALUES (?, ?, ?, 'employee')"
            );

            $stmt->execute([
                $name,
                $email,
                $hash
            ]);

            redirect('/app/auth/login.php?registered=1');

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $error = 'This email address is already registered.';
            } else {
                error_log($e->getMessage());
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

$pageTitle = 'Create Account';

require_once __DIR__ . '/../includes/header.php';

?>

<div class="form-container">

    <h3 class="text-center mb-4">
        Create Employee Account
    </h3>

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

            <label class="form-label">Full Name</label>

            <input type="text"
                   name="full_name"
                   class="form-control"
                   maxlength="100"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">Email Address</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   maxlength="150"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   minlength="10"
                   maxlength="72"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">Confirm Password</label>

            <input type="password"
                   name="confirm_password"
                   class="form-control"
                   minlength="10"
                   maxlength="72"
                   required>

        </div>

        <button class="btn btn-primary w-100">
            Register
        </button>

    </form>

    <p class="text-center mt-3">

        Already registered?

        <a href="login.php">Login here</a>

    </p>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>