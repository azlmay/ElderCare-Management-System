<?php
session_start();
require_once '../../classes/DbConnector.php';
require_once '../../classes/Appoinment.php';
require_once '../../classes/Medication.php';
require_once '../../classes/Notification.php';
require_once '../../classes/Payment.php';

use Classes\DbConnector;
use Classes\Appointment;
use Classes\Medication;
use Classes\Notification;
use Classes\Payment;

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'doctor') {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../appointments.php?msg=' . urlencode('Invalid request method') . '&icon=error');
    exit();
}

$con = DbConnector::getConnection();

// Get and sanitize inputs
$appointment_id = filter_input(INPUT_POST, 'appointment_id', FILTER_VALIDATE_INT);
$patient_id = filter_input(INPUT_POST, 'patient_id', FILTER_VALIDATE_INT);
$host_id = filter_input(INPUT_POST, 'host_id', FILTER_VALIDATE_INT);
$condition_summary = trim($_POST['condition_summary'] ?? '');
$treatment_notes = trim($_POST['treatment_notes'] ?? '');
$med_names = $_POST['med_name'] ?? [];
$med_dosages = $_POST['med_dosage'] ?? [];
$med_instructions = $_POST['med_instructions'] ?? [];
$med_start = $_POST['med_start'] ?? [];
$med_end = $_POST['med_end'] ?? [];
$amount = $_POST['price'];
$doctor_id = $_SESSION['id'];

// Basic validation
if (!$appointment_id || !$patient_id || empty($condition_summary) || empty($treatment_notes)) {
    header('Location: ../appointments.php?msg=' . urlencode('Missing required fields') . '&icon=error');
    exit();
}

try {
    $con->beginTransaction();

    $appointment = Appointment::getAppointmentById($con, $appointment_id);
    $hostIdFromDB = $appointment ? $appointment->getHostId() : null;

    // Safety fallback: prefer POSTed host_id, fallback to DB
    $host_id = $host_id ?: $hostIdFromDB;

    if (!$host_id) {
        throw new Exception('Host ID not available.');
    }

    // Insert treatment
    $stmt = $con->prepare("INSERT INTO treatments (appointment_id, patient_id, doctor_id, condition_summary, treatment_notes, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$appointment_id, $patient_id, $doctor_id, $condition_summary, $treatment_notes]);

    // Insert medications
    $medCount = count($med_names);
    for ($i = 0; $i < $medCount; $i++) {
        $name = trim($med_names[$i] ?? '');
        $dosage = trim($med_dosages[$i] ?? '');
        $instructions = trim($med_instructions[$i] ?? '');
        $start_date = $med_start[$i] ?? null;
        $end_date = $med_end[$i] ?? null;

        if (!$name || !$dosage || !$instructions || !$start_date || !$end_date) {
            continue;
        }

        Medication::addMedication($con, $patient_id, $appointment_id, $doctor_id, $name, $dosage, $instructions, $start_date, $end_date);
    }

    // Update appointment status
    if ($appointment) {
        $appointment->setStatus('completed');
        $appointment->updateAppointment($con);
    }

    // Mark notification as checked out
    Notification::markAsCheckoutByAppointmentId($con, $appointment_id);

    // Add payment
    $newPayment = new Payment(null, $appointment_id, $host_id, $doctor_id, null, $amount, null, 'pending', null, null);
    $newPayment->addPayment($con);

    // Send checkout notification
    $senderId = $doctor_id;
    $message = "Appointment No: $appointment_id has been checked out by the Doctor.";
    $sent = Notification::sendNotification($con, $senderId, $host_id, $appointment_id, $message, true, true);

    if (!$sent) {
        throw new Exception('Failed to send checkout notification.');
    }

    // Commit once everything is successful
    $con->commit();

    header('Location: ../appointments.php?msg=' . urlencode('Appointment completed successfully') . '&icon=success');
    exit();
} catch (Exception $e) {
    if ($con->inTransaction()) {
        $con->rollBack();
    }

    header('Location: ../appointments.php?msg=' . urlencode('Error: ' . $e->getMessage()) . '&icon=error');
    exit();
}
