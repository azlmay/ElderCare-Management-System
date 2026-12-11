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

function redirectWithMsg($baseUrl, $msg, $icon = 'info')
{
    $msg = urlencode($msg);
    header("Location: {$baseUrl}?msg={$msg}&icon={$icon}");
    exit();
}

if (
    isset($_POST["doctor_id"], $_POST["firstname"], $_POST["lastname"], $_POST["email"], $_POST["phone"], $_POST["dob"], $_POST["address"], $_POST["doctor_specialization"], $_POST["doctor_license"], $_POST["doctor_experience"], $_POST["status"])
) {
    $doctorId = trim($_POST["doctor_id"]);
    $firstname = trim($_POST["firstname"]);
    $lastname = trim($_POST["lastname"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $dob = trim($_POST["dob"]);
    $address = trim($_POST["address"]);
    $specialization = trim($_POST["doctor_specialization"]);
    $license = trim($_POST["doctor_license"]);
    $experience = (int)$_POST["doctor_experience"];
    $status = $_POST["status"];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirectWithMsg($redirect, 'Invalid email address!', 'error');
    } elseif (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        redirectWithMsg($redirect, 'Invalid phone number!', 'error');
    } else {
        try {
            $con = DbConnector::getConnection();

            // Check for duplicate email (except current doctor)
            $checkQuery = "SELECT user_id FROM users WHERE email = ? AND user_id != ?";
            $stmt = $con->prepare($checkQuery);
            $stmt->execute([$email, $doctorId]);

            if ($stmt->fetch()) {
                redirectWithMsg($redirect, 'Email already exists!', 'error');
            } else {
                // Get current doctor password hash from DB to keep password unchanged here
                $doctorData = Doctor::getDoctorById($con, (int)$doctorId);
                if (!$doctorData) {
                    redirectWithMsg($redirect, 'Doctor not found!', 'error');
                }

                $doctor = new Doctor(
                    $doctorId,
                    $firstname,
                    $lastname,
                    $email,
                    $doctorData->getPassword(),  // Keep existing hashed password
                    $phone,
                    $dob,
                    $address,
                    $status,
                    "doctor",
                    $doctorData->getRegisteredDate(),
                    $specialization,
                    $license,
                    $experience
                );

                if ($doctor->updateDoctor($con)) {
                    redirectWithMsg($redirect, 'Doctor updated successfully!', 'success');
                } else {
                    redirectWithMsg($redirect, 'Failed to update doctor.', 'error');
                }
            }
        } catch (PDOException $e) {
            redirectWithMsg($redirect, 'Database error occurred.', 'error');
        }
    }
} else {
    redirectWithMsg($redirect, 'Please fill all required fields!', 'warning');
}
