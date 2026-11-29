<?php
session_start();
// TODO: require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../lecturer/slots.php");
    exit;
}

$slotId = (int) ($_POST['slot_id'] ?? 0);
// TODO: DELETE FROM consultation_slots WHERE slot_id = ? AND is_booked = 0
$_SESSION['flash_success'] = "Dummy slot #{$slotId} deleted. Connect MySQL in actions/lecturer_delete_slot.php.";
header("Location: ../lecturer/slots.php");
exit;
