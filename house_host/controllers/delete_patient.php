<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header('Location: ../../login.php');
    exit();
}
require_once '../../classes/Patient.php';
require_once '../../classes/DbConnector.php';

use Classes\Patient;
use Classes\DbConnector;

$redirect = "../manage_patients.php";

if (isset($_GET['id'])) {
    $patientId = (int)$_GET['id'];
    try {
        $con = DbConnector::getConnection();
        if (Patient::removePatient($con, $patientId)) {
            $msg = urlencode("Patient deleted successfully!");
            $icon = "success";
        } else {
            $msg = urlencode("Failed to delete patient.");
            $icon = "error";
        }
    } catch (PDOException $e) {
        $msg = urlencode("Database error occurred.");
        $icon = "error";
    }
} else {
    $msg = urlencode("Missing Patient ID.");
    $icon = "warning";
}

header("Location: $redirect?msg=$msg&icon=$icon");
exit();
