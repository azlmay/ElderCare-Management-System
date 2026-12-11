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
    isset($_POST["firstname"], $_POST["lastname"], $_POST["email"], $_POST["phone"], $_POST["dob"], $_POST["address"])
) {
    $firstname = trim($_POST["firstname"]);
    $lastname = trim($_POST["lastname"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $dob = trim($_POST["dob"]);
    $address = trim($_POST["address"]);
    $status = "Active"; // Default status
    $role = 'host';
    $password = isset($_POST["password"]) ? $_POST["password"] : '';
    $confirm_password = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirectWithMsg($redirect, 'Invalid email address!', 'error');
    } elseif (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        redirectWithMsg($redirect, 'Invalid phone number!', 'error');
    } elseif (strlen($password) < 8) {
        redirectWithMsg($redirect, 'Password must be at least 8 characters!', 'warning');
    } elseif ($password !== $confirm_password) {
        redirectWithMsg($redirect, 'Passwords do not match!', 'error');
    } else {
        try {
            $con = DbConnector::getConnection();
            // Check for duplicate email
            $checkQuery = "SELECT user_id FROM users WHERE email = ?";
            $stmt = $con->prepare($checkQuery);
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                redirectWithMsg($redirect, 'Email already exists!', 'error');
            } else {
                $host = new Host(
                    null,
                    $firstname,
                    $lastname,
                    $email,
                    $password,
                    $phone,
                    $dob,
                    $address,
                    $status,
                    $role

                );
                if ($host->register($con)) {
                    redirectWithMsg($redirect, 'Host registered successfully!', 'success');
                } else {
                    redirectWithMsg($redirect, 'Failed to register host.', 'error');
                }
            }
        } catch (PDOException $e) {
            redirectWithMsg($redirect, 'Database error occurred.', 'error');
        }
    }
} else {
    redirectWithMsg($redirect, 'Please fill all required fields!', 'warning');
}
