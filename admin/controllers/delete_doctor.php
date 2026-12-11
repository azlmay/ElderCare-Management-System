<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}
require_once '../../classes/User.php';
require_once '../../classes/Doctor.php';
require_once '../../classes/DbConnector.php';

use Classes\User;
use Classes\Doctor;
use Classes\DbConnector;

$redirect = "../manage_doctors.php";

if (isset($_GET['id'])) {
    $doctorId = (int)$_GET['id'];
    try {
        $con = DbConnector::getConnection();
        if (Doctor::deleteDoctor($con, $doctorId)) {
            // Success message
            $msg = urlencode("Doctor deleted successfully!");
            $icon = "success";
        } else {
            // Failure message
            $msg = urlencode("Failed to delete doctor.");
            $icon = "error";
        }
    } catch (PDOException $e) {
        $msg = urlencode("Database error occurred.");
        $icon = "error";
    }
} else {
    $msg = urlencode("Missing doctor ID.");
    $icon = "warning";
}

header("Location: $redirect?msg=$msg&icon=$icon");
exit();
