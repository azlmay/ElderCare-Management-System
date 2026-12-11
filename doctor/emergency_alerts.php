<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Host.php';
require_once '../classes/EmergencyAlert.php';

use Classes\DbConnector;
use Classes\User;
use Classes\EmergencyAlert;
use Classes\Host;

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'doctor') {
    header('Location: ../index.php');
    exit();
}

$con = DbConnector::getConnection();
$doctorId = $_SESSION['id'];

// Use the EmergencyAlert class method
$alerts = EmergencyAlert::getAlertsByDoctorId($con, $doctorId);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'components/head.php'; ?>
    <title>Emergency Alerts</title>
</head>

<body>
    <div class="container-scroller">
        <?php include 'components/header.php'; ?>
        <div class="container-fluid page-body-wrapper">
            <?php include 'components/sidebar.php'; ?>
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="page-header">
                        <h3 class="page-title">
                            <span class="page-title-icon bg-gradient-danger text-white me-2">
                                <i class="mdi mdi-alert"></i>
                            </span> Emergency Alerts
                        </h3>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Emergency Alerts</li>
                            </ul>
                        </nav>
                    </div>

                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-body">
                            <h4 class="mb-4 text-danger">Emergency Messages from House Hosts</h4>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Host ID</th>
                                            <th>Host Name</th>
                                            <th>Email</th>
                                            <th>Address</th>
                                            <th>Message</th>
                                            <th>Sent At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($alerts)): ?>
                                            <?php foreach ($alerts as $i => $alert): ?>
                                                <?php
                                                $hostId = $alert->getHostId();
                                                $host = Host::getHostById($con, $hostId);
                                                ?>
                                                <tr>
                                                    <td><?= $i + 1 ?></td>
                                                    <td><?= htmlspecialchars($hostId) ?></td>
                                                    <td>
                                                        <?= $host ? htmlspecialchars($host->getFirstName() . " " . $host->getLastName()) : 'N/A' ?>
                                                    </td>
                                                    <td>
                                                        <?= $host ? htmlspecialchars($host->getEmail()) : 'N/A' ?>
                                                    </td>
                                                    <td>
                                                        <?= $host ? htmlspecialchars($host->getAddress()) : 'N/A' ?>
                                                    </td>
                                                    <td><?= nl2br(htmlspecialchars($alert->getMessage())) ?></td>
                                                    <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($alert->getCreatedAt()))) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">No emergency alerts found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>
                <?php include 'components/footer.php'; ?>
            </div>
        </div>
    </div>
    <?php include 'components/js_files.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>