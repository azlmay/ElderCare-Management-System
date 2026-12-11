<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}
require_once '../../classes/User.php';
require_once '../../classes/Host.php';
require_once '../../classes/DbConnector.php';

use Classes\User;
use Classes\Host;
use Classes\DbConnector;

$redirect = "../manage_hosts.php";

function redirectWithMsg($baseUrl, $msg, $icon = 'info')
{
    $msg = urlencode($msg);
    header("Location: {$baseUrl}?msg={$msg}&icon={$icon}");
    exit();
}

if (
    isset($_POST["host_id"], $_POST["firstname"], $_POST["lastname"], $_POST["email"], $_POST["phone"], $_POST["dob"], $_POST["address"], $_POST["status"])
) {
    $hostId = trim($_POST["host_id"]);
    $firstname = trim($_POST["firstname"]);
    $lastname = trim($_POST["lastname"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $dob = trim($_POST["dob"]);
    $address = trim($_POST["address"]);
    $status = $_POST["status"];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirectWithMsg($redirect, 'Invalid email address!', 'error');
    } elseif (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        redirectWithMsg($redirect, 'Invalid phone number!', 'error');
    } else {
        try {
            $con = DbConnector::getConnection();
            // Check for duplicate email (except current host)
            $checkQuery = "SELECT user_id FROM users WHERE email = ? AND user_id != ?";
            $stmt = $con->prepare($checkQuery);
            $stmt->execute([$email, $hostId]);
            if ($stmt->fetch()) {
                redirectWithMsg($redirect, 'Email already exists!', 'error');
            } else {
                // Get current host password hash from DB to keep password unchanged here
                $hostData = Host::getHostById($con, (int)$hostId);
                if (!$hostData) {
                    redirectWithMsg($redirect, 'Host not found!', 'error');
                }
                $host = new Host(
                    $hostId,
                    $firstname,
                    $lastname,
                    $email,
                    $hostData->getPassword(), // Keep existing hashed password
                    $phone,
                    $dob,
                    $address,
                    $status,
                    'host',
                    $hostData->getRegisteredDate()
                );
                if (Host::updateHost($con, $host)) {
                    redirectWithMsg($redirect, 'Host updated successfully!', 'success');
                } else {
                    redirectWithMsg($redirect, 'Failed to update host.', 'error');
                }
            }
        } catch (PDOException $e) {
            redirectWithMsg($redirect, 'Database error occurred.', 'error');
        }
    }
} else {
    redirectWithMsg($redirect, 'Please fill all required fields!', 'warning');
}
