<?php
session_start();
// TODO: require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

$userId = trim($_POST['user_id'] ?? '');
$password = trim($_POST['password'] ?? '');

// TODO: Replace dummy accounts with MySQL SELECT + password_verify()
$dummyAccounts = [
    '294812' => ['password' => 'student123', 'role' => 'student', 'name' => 'Aina Sofea', 'redirect' => '../student/dashboard.php'],
    'LEC101' => ['password' => 'lecturer123', 'role' => 'lecturer', 'name' => 'Dr. Nurul Huda', 'redirect' => '../lecturer/dashboard.php'],
    'ADM001' => ['password' => 'admin123', 'role' => 'admin', 'name' => 'System Administrator', 'redirect' => '../admin/dashboard.php'],
];

if (isset($dummyAccounts[$userId]) && $dummyAccounts[$userId]['password'] === $password) {
    $_SESSION['user_code'] = $userId;
    $_SESSION['user_name'] = $dummyAccounts[$userId]['name'];
    $_SESSION['role'] = $dummyAccounts[$userId]['role'];
    header("Location: " . $dummyAccounts[$userId]['redirect']);
    exit;
}

$_SESSION['login_error'] = "Invalid ID or password. Use the quick-fill dummy buttons below.";
header("Location: ../login.php");
exit;
