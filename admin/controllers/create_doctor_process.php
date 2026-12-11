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

if (
    isset($_POST["firstname"], $_POST["lastname"], $_POST["email"], $_POST["phone"], $_POST["dob"], $_POST["address"], $_POST["role"], $_POST["password"], $_POST["confirm_password"]) &&
    !empty($_POST["firstname"]) &&
    !empty($_POST["lastname"]) &&
    !empty($_POST["email"]) &&
    !empty($_POST["phone"]) &&
    !empty($_POST["dob"]) &&
    !empty($_POST["address"]) &&
    !empty($_POST["role"]) &&
    !empty($_POST["password"]) &&
    !empty($_POST["confirm_password"])
) {
    $firstname = trim($_POST["firstname"]);
    $lastname = trim($_POST["lastname"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $dob = trim($_POST["dob"]);
    $address = trim($_POST["address"]);
    $status = "Active"; // Default status
    $role = $_POST["role"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];
    $registeredDate = date("Y-m-d H:i:s");

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Invalid email address.";
        $icon = "error";
    }
    // Validate phone number (10-15 digits)
    elseif (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        $msg = "Invalid phone number.";
        $icon = "error";
    }
    // Password match check
    elseif ($password !== $confirm) {
        $msg = "Passwords do not match.";
        $icon = "error";
    }
    // Password length check
    elseif (strlen($password) < 8) {
        $msg = "Password must be at least 8 characters.";
        $icon = "warning";
    } else {
        try {
            $con = DbConnector::getConnection();

            // Check if email already exists
            $stmt = $con->prepare("SELECT user_id FROM users WHERE email = ?");
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $msg = "Email already exists.";
                $icon = "error";
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                // Doctor-specific fields
                $specialization = isset($_POST['doctor_specialization']) ? trim($_POST['doctor_specialization']) : null;
                $license = isset($_POST['doctor_license']) ? trim($_POST['doctor_license']) : null;
                $experience = isset($_POST['doctor_experience']) ? intval($_POST['doctor_experience']) : null;

                $doctor = new Doctor(
                    null,
                    $firstname,
                    $lastname,
                    $email,
                    $passwordHash,
                    $phone,
                    $dob,
                    $address,
                    $status,
                    $role,
                    $registeredDate,
                    $specialization,
                    $license,
                    $experience
                );

                if ($doctor->register($con)) {
                    $msg = "Doctor registered successfully!";
                    $icon = "success";
                } else {
                    $msg = "Failed to register doctor.";
                    $icon = "error";
                }
            }
        } catch (PDOException $e) {
            $msg = "Database error occurred.";
            $icon = "error";
        }
    }
} else {
    $msg = "Please fill all required fields.";
    $icon = "warning";
}

// Redirect with message and icon for SweetAlert
header("Location: $redirect?msg=" . urlencode($msg) . "&icon=" . $icon);
exit();
