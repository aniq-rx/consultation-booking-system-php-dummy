<?php
session_start();
// TODO: require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../lecturer/slots.php");
    exit;
}

$courseCode = trim($_POST['course_code'] ?? '');
$slotDate = trim($_POST['slot_date'] ?? '');
$startTime = trim($_POST['start_time'] ?? '');
$endTime = trim($_POST['end_time'] ?? '');
$type = $_POST['consultation_type'] ?? 'Face-to-Face';
$location = trim($_POST['location'] ?? '');
$meetingLink = trim($_POST['meeting_link'] ?? '');

if ($courseCode === '' || $slotDate === '' || $startTime === '' || $endTime === '') {
    $_SESSION['flash_error'] = "Please fill in all required date, time, and course fields.";
    header("Location: ../lecturer/slots.php");
    exit;
}

// MODIFICATION 3 — CONSULTATION TYPE VALIDATION
if ($type === 'Online' && $meetingLink === '') {
    $_SESSION['flash_error'] = "Please provide a meeting link for Online consultations.";
    header("Location: ../lecturer/slots.php");
    exit;
}

// TODO: INSERT INTO consultation_slots (...) VALUES (...)
$_SESSION['flash_success'] = "Dummy {$type} slot created for {$courseCode} on {$slotDate}. Connect MySQL in actions/lecturer_create_slot.php.";
header("Location: ../lecturer/slots.php");
exit;
