<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header('Location: ../../login.php');
    exit();
}
require_once '../../classes/DbConnector.php';
require_once '../../classes/Patient.php';

use Classes\DbConnector;
use Classes\Patient;

$redirect = "../manage_patients.php";

function redirectWithMsg($baseUrl, $msg, $icon = 'info')
{
    $msg = urlencode($msg);
    header("Location: {$baseUrl}?msg={$msg}&icon={$icon}");
    exit();
}

if (
    isset($_POST["patient_id"], $_POST["firstname"], $_POST["lastname"], $_POST["age"], $_POST["gender"], $_POST["contact_number"], $_POST["dob"], $_POST["address"])
) {
    $patientId = trim($_POST["patient_id"]);
    $firstname = trim($_POST["firstname"]);
    $lastname = trim($_POST["lastname"]);
    $age = trim($_POST["age"]);
    $gender = trim($_POST["gender"]);
    $contactNumber = trim($_POST["contact_number"]);
    $dob = trim($_POST["dob"]);
    $address = trim($_POST["address"]);
    $medicalNotes = $_POST["medical_notes"] ?? null;
    $medicalConditions = $_POST["medical_conditions"] ?? null;
    $allergies = $_POST["allergies"] ?? null;
    $bloodGroup = $_POST["blood_group"] ?? null;
    $emergencyContactName = $_POST["emergency_contact_name"] ?? null;
    $emergencyContactNumber = $_POST["emergency_contact_number"] ?? null;
    $insuranceProvider = $_POST["insurance_provider"] ?? null;
    $insuranceNumber = $_POST["insurance_number"] ?? null;
    $nationalId = $_POST["national_id"] ?? null;
    $photo = null;

    // Handle photo upload if provided
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/patient_photos/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $filename = uniqid('patient_', true) . '.' . $ext;
        $target = $uploadDir . $filename;
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']) && move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            $photo = $filename;
        }
    } else if (!empty($_POST['existing_photo'])) {
        $photo = $_POST['existing_photo'];
    }

    try {
        $con = DbConnector::getConnection();
        $patientData = Patient::getPatientById($con, (int)$patientId);
        if (!$patientData) {
            redirectWithMsg($redirect, 'Patient not found!', 'error');
        }
        $patient = new Patient(
            $patientId,
            $firstname,
            $lastname,
            $age,
            $gender,
            $contactNumber,
            $dob,
            $address,
            $medicalNotes,
            $medicalConditions,
            $allergies,
            $bloodGroup,
            $emergencyContactName,
            $emergencyContactNumber,
            $insuranceProvider,
            $insuranceNumber,
            $nationalId,
            $photo,
            $patientData->getHostId()
        );
        if ($patient->updatePatient($con)) {
            redirectWithMsg($redirect, 'Patient updated successfully!', 'success');
        } else {
            redirectWithMsg($redirect, 'Failed to update patient.', 'error');
        }
    } catch (PDOException $e) {
        redirectWithMsg($redirect, 'Database error occurred.', 'error');
    }
} else {
    redirectWithMsg($redirect, 'Please fill all required fields!', 'warning');
}
