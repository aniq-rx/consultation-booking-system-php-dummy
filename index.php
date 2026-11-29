<?php
session_start();

$role = $_SESSION['role'] ?? '';
if ($role === 'student') {
    header("Location: student/dashboard.php");
    exit;
}
if ($role === 'lecturer') {
    header("Location: lecturer/dashboard.php");
    exit;
}
if ($role === 'admin') {
    header("Location: admin/dashboard.php");
    exit;
}

header("Location: login.php");
exit;
