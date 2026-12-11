<?php
session_start();

require_once '../../classes/DbConnector.php';
require_once '../../classes/Appoinment.php';

use Classes\DbConnector;
use Classes\Appointment;

if (!isset($_SESSION['id']) || ($_SESSION['role'] !== 'doctor')) {
    header('Location: ../index.php');
    exit();
}


try {
    $con = DbConnector::getConnection();
    $appointmentId = intval($_GET['id']);

    if (Appointment::approveAppointment($con, $appointmentId)) {
        $_SESSION['message'] = 'Appointment approved successfully.';
    } else {
        $_SESSION['error'] = 'Failed to approve appointment.';
    }
} catch (Exception $e) {
    $_SESSION['error'] = 'Error: ' . $e->getMessage();
}


header('Location: ../appointments.php');
exit();
