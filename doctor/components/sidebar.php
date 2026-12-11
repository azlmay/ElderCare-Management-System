<?php
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';

use classes\DbConnector;
use classes\User;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'doctor') {
    header('Location: ../index.php');
    exit();
}

$user = User::getUserById($con, $_SESSION['id']);

?>

<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-profile">
            <a href="#" class="nav-link">
                <div class="nav-profile-image">
                    <img src="../assets/images/faces/face1.jpg" alt="profile">
                    <span class="login-status online"></span>
                </div>
                <div class="nav-profile-text d-flex flex-column">
                    <span class="font-weight-bold mb-2"><?php echo $user->getFirstName() . ' ' . $user->getLastName(); ?></span>
                    <span class="text-secondary text-small">Doctor</span>
                </div>
                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="dashboard.php">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="patients.php">
                <span class="menu-title">Patients</span>
                <i class="mdi mdi-account-multiple menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="appointments.php">
                <span class="menu-title">Appointments</span>
                <i class="mdi mdi-calendar-check menu-icon"></i>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="emergency_alerts.php">
                <span class="menu-title">Emergency Alerts</span>
                <i class="mdi mdi-alert menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="payments.php">
                <span class="menu-title">Payments</span>
                <i class="mdi mdi-cash-multiple menu-icon"></i>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="../../controllers/logout.php">
                <span class="menu-title">Logout</span>
                <i class="mdi mdi-logout menu-icon"></i>
            </a>
        </li>
    </ul>
</nav>