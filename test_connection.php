<?php

require_once __DIR__ . '/app/config/database.php';

try {

    $database = new Database();
    $conn = $database->connect();

    echo "<h2>IT Helpdesk Database Test</h2>";

    echo "<p style='color:green;'>
        Database connected successfully!
    </p>";

    $stmt = $conn->query("SELECT COUNT(*) AS total FROM categories");

    $result = $stmt->fetch();

    echo "<p>Available categories: "
        . $result['total'] . "</p>";

} catch (Throwable $e) {

    echo "<p style='color:red;'>
        Database connection failed.
    </p>";

    error_log($e->getMessage());
}