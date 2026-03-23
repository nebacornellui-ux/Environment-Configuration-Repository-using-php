<?php
require_once 'Env.php';  


Env::load(__DIR__ . '/../.env');

// Get database configuration
$dbHost = Env::get('DB_HOST');
$dbName = Env::get('DB_NAME');
$dbUser = Env::get('DB_USER');
$dbPass = Env::get('DB_PASS');

try {
    // PDO connection
    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPass
    );

    // Secure PDO settings
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
    // Don't reveal credentials in production
    die("Database connection failed.");
}