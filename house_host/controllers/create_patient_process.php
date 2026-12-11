<?php
session_start();
require_once '../../classes/DbConnector.php';
require_once '../../classes/Patient.php';

use Classes\DbConnector;
use Classes\Patient;

$redirect = '../manage_patients.php';

$msg = '';
$icon = 'info';

if (
    isset(
        $_POST['firstname'],
        $_POST['lastname'],
        $_POST['age'],
        $_POST['gender'],
        $_POST['phone'],
        $_POST['dob'],
        $_POST['address'],
        $_POST['medical_notes'],
        $_POST['password'],
        $_POST['confirm_password']
    ) &&
    !empty($_POST['firstname']) &&
    !empty($_POST['lastname']) &&
    !empty($_POST['age']) &&
    !empty($_POST['gender']) &&
    !empty($_POST['phone']) &&
    !empty($_POST['dob']) &&
    !empty($_POST['address']) &&
    !empty($_POST['medical_notes']) &&
    !empty($_POST['password']) &&
    !empty($_POST['confirm_password'])
) {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $age = trim($_POST['age']);
    $gender = trim($_POST['gender']);
    $phone = trim($_POST['phone']);
    $dob = trim($_POST['dob']);
    $address = trim($_POST['address']);
    $medicalNotes = trim($_POST['medical_notes']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validate phone number
    if (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        $msg = 'Invalid phone number.';
        $icon = 'error';
    }
    // Password length check
    elseif (strlen($password) < 8) {
        $msg = 'Password must be at least 8 characters.';
        $icon = 'warning';
    }
    // Password match check
    elseif ($password !== $confirmPassword) {
        $msg = 'Passwords do not match.';
        $icon = 'error';
    } else {
        try {
            $con = DbConnector::getConnection();

            // You can add extra checks here (e.g. email uniqueness if you use email)

            // Handle photo upload
            $photo = null;
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = '../../uploads/patient_photos/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
                $filename = uniqid('patient_', true) . '.' . $ext;
                $target = $uploadDir . $filename;
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']) && move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
                    $photo = $filename;
                }
            }

            // Hash password if you want to store it in Patient class (or handle login differently)
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $patient = new Patient(
                null,
                $firstname,
                $lastname,
                $age,
                $gender,
                $phone,
                $dob,
                $address,
                $medicalNotes,
                $_POST['medical_conditions'] ?? null,
                $_POST['allergies'] ?? null,
                $_POST['blood_group'] ?? null,
                $_POST['emergency_name'] ?? null,
                $_POST['emergency_phone'] ?? null,
                $_POST['insurance_provider'] ?? null,
                $_POST['insurance_number'] ?? null,
                $_POST['national_id'] ?? null,
                $photo,
                $_SESSION['id'] ?? null
            );

            if ($patient->addPatient($con)) {
                $msg = 'Patient registered successfully!';
                $icon = 'success';
                // You may want to save passwordHash somewhere if needed for login
            } else {
                $msg = 'Failed to register patient.';
                $icon = 'error';
            }
        } catch (PDOException $e) {
            $msg = 'Database error occurred.';
            $icon = 'error';
        }
    }
} else {
    $msg = 'Please fill all required fields.';
    $icon = 'warning';
}

header("Location: $redirect?msg=" . urlencode($msg) . "&icon=" . $icon);
exit();
