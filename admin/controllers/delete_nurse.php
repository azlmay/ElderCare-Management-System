<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}
require_once '../../classes/User.php';
require_once '../../classes/Nurse.php';
require_once '../../classes/DbConnector.php';

use Classes\User;
use Classes\Nurse;
use Classes\DbConnector;

$redirect = "../manage_nurses.php";

if (isset($_GET['id'])) {
    $nurseId = (int)$_GET['id'];
    try {
        $con = DbConnector::getConnection();
        if (Nurse::deleteNurse($con, $nurseId)) {
            // Success message
            $msg = urlencode("Nurse deleted successfully!");
            $icon = "success";
        } else {
            // Failure message
            $msg = urlencode("Failed to delete nurse.");
            $icon = "error";
        }
    } catch (PDOException $e) {
        $msg = urlencode("Database error occurred.");
        $icon = "error";
    }
} else {
    $msg = urlencode("Missing Nurse ID.");
    $icon = "warning";
}

header("Location: $redirect?msg=$msg&icon=$icon");
exit();
