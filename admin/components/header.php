<?php
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';

use Classes\DbConnector;
use Classes\User;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$user = User::getUserById($con, $_SESSION['id']);
?>

<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo">
            <img src="../assets/images/logo.svg" alt="logo" style="height: 120px; width: 180px" />
        </a>
        <a class="navbar-brand brand-logo-mini">
            <img src="../assets/images/logo-mini.svg" alt="logo" />
        </a>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
        </button>

        <ul class="navbar-nav navbar-nav-right ms-auto">
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="nav-profile-img">
                        <img src="../assets/images/faces/face1.jpg" alt="image" />
                        <span class="availability-status online"></span>
                    </div>
                    <div class="nav-profile-text">
                        <p class="mb-1 text-black"><?= htmlspecialchars($user->getFirstName()) ?></p>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                    <li><a class="dropdown-item" href="#"><i class="mdi mdi-cached me-2 text-success"></i>Activity Log</a></li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li><a class="dropdown-item" href="../../controllers/logout.php"><i class="mdi mdi-logout me-2 text-primary"></i>Sign Out</a></li>
                </ul>
            </li>

            <li class="nav-item d-none d-lg-block full-screen-link">
                <a class="nav-link" href="#" id="fullscreen-button">
                    <i class="mdi mdi-fullscreen"></i>
                </a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link count-indicator dropdown-toggle" id="messageDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="mdi mdi-email-outline"></i>
                    <span class="count-symbol bg-warning"></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end navbar-dropdown preview-list" aria-labelledby="messageDropdown" style="min-width: 320px;">
                    <li>
                        <h6 class="p-3 mb-0">Messages</h6>
                    </li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li class="text-center p-2">No new messages</li>
                </ul>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="mdi mdi-bell-outline"></i>
                    <span class="count-symbol bg-danger"></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end navbar-dropdown preview-list" aria-labelledby="notificationDropdown" style="min-width: 360px; max-height: 400px; overflow-y: auto;">
                    <li>
                        <h6 class="p-3 mb-0">Notifications</h6>
                    </li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li class="text-center p-2">No new notifications</li>
                </ul>
            </li>

            <li class="nav-item nav-settings d-none d-lg-block">
                <a class="nav-link" href="#">
                    <i class="mdi mdi-format-line-spacing"></i>
                </a>
            </li>
        </ul>

        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas" aria-label="Toggle sidebar">
            <span class="mdi mdi-menu"></span>
        </button>
    </div>
</nav>