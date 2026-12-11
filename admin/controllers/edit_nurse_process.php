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

function redirectWithMsg($baseUrl, $msg, $icon = 'info')
{
    $msg = urlencode($msg);
    header("Location: {$baseUrl}?msg={$msg}&icon={$icon}");
    exit();
}

if (
    isset($_POST["nurse_id"], $_POST["firstname"], $_POST["lastname"], $_POST["email"], $_POST["phone"], $_POST["dob"], $_POST["address"], $_POST["nurse_license"], $_POST["nurse_experience"], $_POST["status"])
) {
    $nurseId = trim($_POST["nurse_id"]);
    $firstname = trim($_POST["firstname"]);
    $lastname = trim($_POST["lastname"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $dob = trim($_POST["dob"]);
    $address = trim($_POST["address"]);
    $license = trim($_POST["nurse_license"]);
    $experience = (int)$_POST["nurse_experience"];
    $status = $_POST["status"];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirectWithMsg($redirect, 'Invalid email address!', 'error');
    } elseif (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        redirectWithMsg($redirect, 'Invalid phone number!', 'error');
    } else {
        try {
            $con = DbConnector::getConnection();

            // Check for duplicate email (except current nurse)
            $checkQuery = "SELECT user_id FROM users WHERE email = ? AND user_id != ?";
            $stmt = $con->prepare($checkQuery);
            $stmt->execute([$email, $nurseId]);

            if ($stmt->fetch()) {
                redirectWithMsg($redirect, 'Email already exists!', 'error');
            } else {
                // Get current nurse password hash from DB to keep password unchanged here
                $nurseData = Nurse::getNurseById($con, (int)$nurseId);
                if (!$nurseData) {
                    redirectWithMsg($redirect, 'Nurse not found!', 'error');
                }

                $nurse = new Nurse(
                    $nurseId,
                    $firstname,
                    $lastname,
                    $email,
                    $nurseData->getPassword(), // Keep existing hashed password
                    $phone,
                    $dob,
                    $address,
                    $status,
                    "nurse",
                    $nurseData->getRegisteredDate(),
                    $license,
                    $experience
                );

                if (Nurse::updateNurse($con, $nurse)) {
                    redirectWithMsg($redirect, 'Nurse updated successfully!', 'success');
                } else {
                    redirectWithMsg($redirect, 'Failed to update nurse.', 'error');
                }
            }
        } catch (PDOException $e) {
            redirectWithMsg($redirect, 'Database error occurred.', 'error');
        }
    }
} else {
    redirectWithMsg($redirect, 'Please fill all required fields!', 'warning');
}
