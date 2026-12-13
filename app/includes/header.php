<?php

require_once __DIR__ . '/auth.php';

$user = current_user();

$pageTitle = $pageTitle ?? APP_NAME;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#212529">
    <meta name="description" content="IT Helpdesk ticket management system">

    <title><?= e($pageTitle) ?> | IT Helpdesk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold"
           href="<?= BASE_URL ?>/index.php">

            IT HELPDESK
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto">

                <?php if ($user): ?>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?= BASE_URL . dashboard_url() ?>">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <span class="nav-link">
                            <?= e($user['name']) ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?= BASE_URL ?>/app/auth/logout.php">
                            Logout
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?= BASE_URL ?>/app/auth/login.php">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?= BASE_URL ?>/app/auth/register.php">
                            Register
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>
    </div>
</nav>

<main class="container py-4">