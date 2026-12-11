<?php
session_start();
require_once '../../classes/DbConnector.php';
require_once '../../classes/Appoinment.php';

use Classes\DbConnector;
use Classes\Appointment;

$redirect = '../appointments.php';
$msg = '';
$icon = 'info';

if (
    isset(
        $_POST['patient_id'],
        $_POST['doctor_id'],
        $_POST['date'],
        $_POST['time']
    ) &&
    !empty($_POST['patient_id']) &&
    !empty($_POST['doctor_id']) ?: null &&
    !empty($_POST['date']) &&
    !empty($_POST['time'])
) {
    $patientId = trim($_POST['patient_id']);
    $doctorId = trim($_POST['doctor_id']) ? trim($_POST['doctor_id']) : null;
    $nurseId = !empty($_POST['nurse_id']) ? trim($_POST['nurse_id']) : null;
    $appointmentDate = trim($_POST['date']);
    $appointmentTime = trim($_POST['time']);
    $notes = isset($_POST['notes']) ? trim($_POST['notes']) : null;
    $status = "pending"; // Default status
    $hostId = $_SESSION['id'];

    // Validate date and time (basic)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $appointmentDate)) {
        $msg = 'Invalid date format.';
        $icon = 'error';
    } elseif (!preg_match('/^\d{2}:\d{2}$/', $appointmentTime)) {
        $msg = 'Invalid time format.';
        $icon = 'error';
    } else {
        try {
            $con = DbConnector::getConnection();
            $appointment = new Appointment(
                null,
                $patientId,
                $doctorId,
                $nurseId,
                $hostId,
                $appointmentDate,
                $appointmentTime,
                $notes,
                $status
            );
            if (Appointment::addAppointment($con, $appointment)) {
                $msg = 'Appointment created successfully!';
                $icon = 'success';
            } else {
                $msg = 'Failed to create appointment.';
                $icon = 'error';
            }
        } catch (PDOException $e) {
            $msg = 'Database error occurred.';
            $icon = 'error';
        }
    }
} else {
    $msg = 'Please fill all required fields.';
    $icon = 'warning';
}

header("Location: $redirect?msg=" . urlencode($msg) . "&icon=" . $icon);
exit();
