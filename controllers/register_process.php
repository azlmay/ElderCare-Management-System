<?php
require_once '../classes/User.php';
require_once '../classes/Doctor.php';
require_once '../classes/Nurse.php';
require_once '../classes/DbConnector.php';

use Classes\User;
use Classes\Doctor;
use Classes\Nurse;
use Classes\DbConnector;

$location = "../register.php"; // Default redirect on failure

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
    $status = "Active"; // Default status for new users
    $role = $_POST["role"];
    if (!in_array($role, ['doctor', 'nurse', 'host'], true)) {
        header("Location: ../register.php?status=7");
        exit();
    }

    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];
    $registeredDate = date("Y-m-d H:i:s");

    // Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $location .= "?status=0"; // Invalid email
    } elseif (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        $location .= "?status=6"; // Invalid phone number
    } elseif ($password !== $confirm) {
        $location .= "?status=4"; // Passwords do not match
    } elseif (strlen($password) < 8) {
        $location .= "?status=3"; // Password must be at least 8 characters
    } else {
        $con = DbConnector::getConnection();

        // Check if email already exists
        $existingUserQuery = "SELECT user_id FROM users WHERE email = ?";
        $stmt = $con->prepare($existingUserQuery);
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $location .= "?status=5"; // Email already exists
        } else {
            // Use password_hash for security
            $passwordHash = $password;

            $result = false;

            if ($role === 'doctor') {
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
                $result = $doctor->register($con);
            } elseif ($role === 'nurse') {
                $license = isset($_POST['nurse_license']) ? trim($_POST['nurse_license']) : null;
                $experience = isset($_POST['nurse_experience']) ? intval($_POST['nurse_experience']) : null;

                $nurse = new Nurse(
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
                    $license,
                    $experience
                );
                $result = $nurse->register($con);
            } else {
                // General user or host
                $user = new User(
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
                    $registeredDate
                );
                $result = $user->register($con);
            }

            if ($result) {
                $location = "../login.php?status=2"; // Success
            } else {
                $location .= "?status=7"; // Registration failed
            }
        }
    }
} else {
    $location .= "?status=1"; // You must fill all fields
}

header("Location: " . $location);
exit();
