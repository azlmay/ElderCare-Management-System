<?php
session_start();

require_once '../../classes/DbConnector.php';
require_once '../../classes/Appoinment.php';
require_once '../../classes/Payment.php';
require_once '../../classes/Notification.php';

use Classes\DbConnector;
use Classes\Appointment;
use Classes\Payment;
use Classes\Notification;

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'nurse') {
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
$amount = $_POST['price'];
$nurse_id = $_SESSION['id'];

// Basic validation
if (!$appointment_id || !$patient_id || !$host_id || empty($condition_summary) || empty($treatment_notes) || $amount === null) {
    header('Location: ../appointments.php?msg=' . urlencode('Missing required fields') . '&icon=error');
    exit();
}

try {
    $con->beginTransaction();

    // Get appointment
    $appointment = Appointment::getAppointmentById($con, $appointment_id);
    if (!$appointment) {
        throw new Exception('Appointment not found.');
    }

    // Insert treatment record
    $stmt = $con->prepare("
        INSERT INTO treatments (appointment_id, patient_id, doctor_id, condition_summary, treatment_notes, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        $appointment_id,
        $patient_id,
        null, // no doctor in this case
        $condition_summary,
        $treatment_notes
    ]);

    // Update appointment status
    $appointment->setStatus('completed');
    $appointment->updateAppointment($con);

    // Add payment
    $newPayment = new Payment(
        null,
        $appointment_id,
        $host_id,
        null,
        $nurse_id,
        $amount,
        null,
        'pending',
        null,
        null
    );
    $newPayment->addPayment($con);

    // Mark existing notification as checkout
    Notification::markAsCheckoutByAppointmentId($con, $appointment_id);

    // Send new notification
    $senderId = $nurse_id;
    $message = "Appointment No: $appointment_id has been checked out by the Nurse.";
    $sent = Notification::sendNotification($con, $senderId, $host_id, $appointment_id, $message, true, true);

    if (!$sent) {
        throw new Exception('Failed to send checkout notification.');
    }

    $con->commit();

    header('Location: ../appointments.php?msg=' . urlencode('Appointment completed successfully') . '&icon=success');
    exit();
} catch (Exception $e) {
    $con->rollBack();
    header('Location: ../appointments.php?msg=' . urlencode('Error: ' . $e->getMessage()) . '&icon=error');
    exit();
}
