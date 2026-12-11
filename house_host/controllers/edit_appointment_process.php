<?php
session_start();
require_once '../../classes/DbConnector.php';
require_once '../../classes/Appoinment.php';

use Classes\DbConnector;
use Classes\Appointment;

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header('Location: ../index.php');
    exit();
}

$con = DbConnector::getConnection();

$appointmentId = $_POST['appointment_id'] ?? null;
$patientId     = $_POST['patient_id'] ?? null;
$doctorId      = $_POST['doctor_id'] ?? null;
$nurseId       = $_POST['nurse_id'] ?? null;
$date          = $_POST['date'] ?? null;
$time          = $_POST['time'] ?? null;
$notes         = $_POST['notes'] ?? null;

$redirect = "../appointments.php";

if (!$appointmentId || !$patientId || !$doctorId || !$date || !$time) {
    $msg = urlencode("Required fields are missing.");
    $icon = "warning";
    header("Location: $redirect?msg=$msg&icon=$icon");
    exit();
}

try {
    $appointment = Appointment::getAppointmentById($con, $appointmentId);

    if (!$appointment) {
        $msg = urlencode("Appointment not found.");
        $icon = "error";
        header("Location: $redirect?msg=$msg&icon=$icon");
        exit();
    }

    $appointment->setPatientId($patientId);
    $appointment->setDoctorId($doctorId);
    $appointment->setNurseId($nurseId ?: null);
    $appointment->setAppointmentDate($date);
    $appointment->setAppointmentTime($time);
    $appointment->setNotes($notes);

    if ($appointment->updateAppointment($con)) {
        $msg = urlencode("Appointment updated successfully!");
        $icon = "success";
    } else {
        $msg = urlencode("Failed to update appointment.");
        $icon = "error";
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $msg = urlencode("Database error occurred.");
    $icon = "error";
}

header("Location: $redirect?msg=$msg&icon=$icon");
exit();
