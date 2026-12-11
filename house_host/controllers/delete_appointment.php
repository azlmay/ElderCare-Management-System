<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header('Location: ../../login.php');
    exit();
}
require_once '../../classes/Appoinment.php';
require_once '../../classes/DbConnector.php';

use Classes\Appointment;
use Classes\DbConnector;

$redirect = "../appointments.php"; // Change this to your actual redirect page

if (isset($_GET['id'])) {
    $appointmentId = (int)$_GET['id'];
    try {
        $con = DbConnector::getConnection();

        $appointment = Appointment::getAppointmentById($con, $appointmentId);
        if ($appointment && $appointment->removeAppointment($con)) {
            $msg = urlencode("Appointment deleted successfully!");
            $icon = "success";
        } else {
            $msg = urlencode("Failed to delete appointment.");
            $icon = "error";
        }
    } catch (PDOException $e) {
        $msg = urlencode("Database error occurred.");
        $icon = "error";
    }
} else {
    $msg = urlencode("Missing Appointment ID.");
    $icon = "warning";
}

header("Location: $redirect?msg=$msg&icon=$icon");
exit();
