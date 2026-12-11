<?php
session_start();

require_once '../../classes/DbConnector.php';
require_once '../../classes/MyReport.php';

use Classes\DbConnector;
use Classes\MyReport;

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header("Location: ../index.php");
    exit();
}

$con = DbConnector::getConnection();

$patientId = $_POST['patient_id'] ?? null;
$file = $_FILES['report_pdf'] ?? null;
$hostId = $_SESSION['id'];

if (!$patientId || !$file || $file['error'] !== UPLOAD_ERR_OK) {
    header("Location: ../manage_reports.php?msg=Missing required fields&icon=warning");
    exit();
}

// File upload
$uploadDir = '../../uploads/my_reports/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if ($ext !== 'pdf') {
    header("Location: ../manage_reports.php?msg=Only PDF files are allowed&icon=error");
    exit();
}$uniqueName = uniqid('report_', true) . '.' . $ext;
$targetPath = $uploadDir . $uniqueName;

if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    header("Location: ../manage_reports.php?msg=File upload failed&icon=error");
    exit();
}

// Save to DB
$report = new MyReport(
    null,
    $patientId,
    $hostId,
    $uniqueName
);

if ($report->addReport($con)) {
    header("Location: ../manage_reports.php?msg=Report uploaded successfully!&icon=success");
} else {
    header("Location: ../manage_reports.php?msg=Failed to save report&icon=error");
}
exit();
