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

if (isset($_GET['id'])) {
    $hostId = (int)$_GET['id'];
    try {
        $con = DbConnector::getConnection();
        if (Host::deleteHost($con, $hostId)) {
            redirectWithMsg($redirect, 'Host deleted successfully!', 'success');
        } else {
            redirectWithMsg($redirect, 'Failed to delete host.', 'error');
        }
    } catch (PDOException $e) {
        redirectWithMsg($redirect, 'Database error occurred.', 'error');
    }
} else {
    redirectWithMsg($redirect, 'Invalid request!', 'warning');
}
