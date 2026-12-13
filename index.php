<?php

require_once __DIR__ . '/app/includes/auth.php';

if (is_logged_in()) {
    redirect(dashboard_url());
}

require_once __DIR__ . '/app/includes/header.php';

$roles = [
    [
        'name' => 'Employee',
        'key' => 'employee',
        'description' => 'Create support requests and follow their progress.',
        'icon' => 'bi-person-workspace'
    ],
    [
        'name' => 'Technician',
        'key' => 'technician',
        'description' => 'Review assigned tickets and update their status.',
        'icon' => 'bi-tools'
    ],
    [
        'name' => 'Administrator',
        'key' => 'admin',
        'description' => 'Oversee the helpdesk and assign tickets to technicians.',
        'icon' => 'bi-shield-lock'
    ]
];
?>

<section class="home-hero text-center">
    <span class="home-eyebrow">IT SUPPORT, MADE SIMPLE</span>
    <h1>Welcome to your IT Helpdesk</h1>
    <p class="home-intro">
        Get the right tools for your role. Choose an account type to continue.
    </p>
</section>

<section class="role-grid" aria-label="Choose your account type">
    <?php foreach ($roles as $role): ?>
        <article class="role-card">
            <div class="role-icon" aria-hidden="true">
                <?php if ($role['key'] === 'employee'): ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="10" cy="7" r="4"/>
                        <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                <?php elseif ($role['key'] === 'technician'): ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4L14 13l-3-3 3.7-3.7Z"/>
                        <path d="m3 3 4 4"/>
                    </svg>
                <?php else: ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                <?php endif; ?>
            </div>
            <h2><?= e($role['name']) ?></h2>
            <p><?= e($role['description']) ?></p>
            <a class="btn btn-primary role-action" href="<?= BASE_URL ?>/app/auth/login.php?role=<?= e($role['key']) ?>">
                Continue as <?= e($role['name']) ?>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </article>
    <?php endforeach; ?>
</section>

<p class="home-register text-center">
    New to the helpdesk?
    <a href="<?= BASE_URL ?>/app/auth/register.php">Create an employee account</a>
</p>

<?php require_once __DIR__ . '/app/includes/footer.php'; ?>