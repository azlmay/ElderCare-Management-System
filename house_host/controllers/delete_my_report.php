<?php
session_start();

require_once '../../classes/DbConnector.php';
require_once '../../classes/MyReport.php';

use Classes\DbConnector;
use Classes\MyReport;

$redirect = "../manage_reports.php";

// Check login and role
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header("Location: ../index.php");
    exit();
}

$hostId = $_SESSION['id'];

// Validate report ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: $redirect?msg=" . urlencode("Invalid report ID.") . "&icon=warning");
    exit();
}

$reportId = (int) $_GET['id'];

try {
    $con = DbConnector::getConnection();

    $report = MyReport::getReportById($con, $reportId);

    if (!$report) {
        header("Location: $redirect?msg=" . urlencode("Report not found.") . "&icon=error");
        exit();
    }

    // ✅ Check if the report belongs to the logged-in host
    if ($report->getHostId() !== $hostId) {
        header("Location: $redirect?msg=" . urlencode("You are not allowed to delete this report.") . "&icon=error");
        exit();
    }

    $file = $report->getReportFile();
    $filePath = '../../uploads/my_reports/' . $file;

    // Delete file
    if ($file && file_exists($filePath)) {
        unlink($filePath);
    }

    // Delete DB record
    if (MyReport::deleteReport($con, $reportId)) {
        header("Location: $redirect?msg=" . urlencode("Report deleted successfully.") . "&icon=success");
    } else {
        header("Location: $redirect?msg=" . urlencode("Failed to delete report from database.") . "&icon=error");
    }
} catch (PDOException $e) {
    header("Location: $redirect?msg=" . urlencode("Database error.") . "&icon=error");
}

exit();
