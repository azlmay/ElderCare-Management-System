<?php
session_start();
require_once '../../classes/DbConnector.php';
require_once '../../classes/Notification.php';

use Classes\DbConnector;
use Classes\Notification;

$con = DbConnector::getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentId = $_POST['appointment_id'] ?? null;
    $hostId = $_POST['host_id'] ?? null;

    if ($appointmentId && $hostId) {
        $senderId = $_SESSION['id']; // Nurse ID or whoever sends notification
        $sender = $_SESSION['role'];
        $receiverId = $hostId;       // Host user ID

        if ($sender == "nurse") {
            $message = "Appointment No :$appointmentId is under checking by Nurse";
        } else {
            $message = "Appointment No :$appointmentId is under checking by the Doctor";
        }


        $sent = Notification::sendNotification($con, $senderId, $receiverId, $appointmentId, $message, true, false);

        if ($sent) {
            header('Location: ../appointments.php?msg=' . urlencode('Notification sent successfully') . '&icon=success');
            exit();
        } else {
            header('Location: ../appointments.php?msg=' . urlencode('Failed to send notification') . '&icon=error');
            exit();
        }
    } else {
        header('Location: ../appointments.php?msg=' . urlencode('Invalid data') . '&icon=error');
        exit();
    }
}
