<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'onbard_demo');

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
$pdo = new PDO($dsn, DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);

date_default_timezone_set('Asia/Dhaka');

define('COMPANY_NAME', 'TechCorp International');
define('CURRENCY_SYMBOL', '$');
define('PROBATION_DEFAULT_MONTHS', 6);

// Server-absolute base URL (works from any subfolder depth)
$doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$proj_root = str_replace('\\', '/', dirname(__DIR__));
$base_url = substr($proj_root, strlen($doc_root));


// Keep $conn as alias for backward compatibility (PDO)
$conn = $pdo;

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? 1;
}

function getCurrentUserName() {
    return $_SESSION['user_name'] ?? 'Admin User';
}

function getCurrentUserRole() {
    return $_SESSION['user_role'] ?? 'HR Manager';
}
