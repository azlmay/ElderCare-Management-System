<?php
session_start();

require_once '../../classes/DbConnector.php';
require_once '../../classes/EmergencyAlert.php';

use Classes\DbConnector;
use Classes\EmergencyAlert;

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header('Location: ../../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctorId = !empty($_POST['doctor_id']) ? (int)$_POST['doctor_id'] : null;
    $nurseId = !empty($_POST['nurse_id']) ? (int)$_POST['nurse_id'] : null;
    $message = trim($_POST['message'] ?? '');

    if (empty($message)) {
        $msg = urlencode("Message cannot be empty.");
        header("Location: ../emergency_alerts.php?msg=$msg&icon=error");
        exit();
    }

    // At least one recipient must be selected
    if ($doctorId === null && $nurseId === null) {
        $msg = urlencode("Select at least a doctor or a nurse.");
        header("Location: ../emergency_alerts.php?msg=$msg&icon=error");
        exit();
    }

    $con = DbConnector::getConnection();
    $hostId = $_SESSION['id'];

    $alert = new EmergencyAlert(null, $doctorId, $nurseId, $hostId, $message);

    if ($alert->addAlert($con)) {
        $msg = urlencode("Emergency alert sent successfully.");
        header("Location: ../emergency_alerts.php?msg=$msg&icon=success");
        exit();
    } else {
        $msg = urlencode("Failed to send emergency alert. Try again.");
        header("Location: ../emergency_alerts.php?msg=$msg&icon=error");
        exit();
    }
} else {
    header('Location: ../emergency_alerts.php');
    exit();
}
