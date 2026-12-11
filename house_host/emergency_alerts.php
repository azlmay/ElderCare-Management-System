<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Doctor.php';
require_once '../classes/Nurse.php';

use Classes\DbConnector;
use Classes\User;
use Classes\Doctor;
use Classes\Nurse;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header('Location: ../index.php');
    exit();
}

$doctors = Doctor::getAllDoctors($con);
$nurses = Nurse::getAllNurses($con);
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
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="card shadow-lg border-0 rounded-4">
                                <div class="card-body p-5">
                                    <h4 class="mb-4 text-center text-danger">Send Emergency Message</h4>
                                    <form action="controllers/emergency_alerts_process.php" method="POST" class="row g-4 needs-validation" novalidate>
                                        <div class="col-md-6">
                                            <label for="doctor_id" class="form-label">Select Doctor </span></label>
                                            <select class="form-select" id="doctor_id" name="doctor_id">
                                                <option value="">Select Doctor</option>
                                                <?php foreach ($doctors as $d): ?>
                                                    <option value="<?php echo $d->getUserId(); ?>"><?php echo htmlspecialchars($d->getFirstName() . ' ' . $d->getLastName()); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="nurse_id" class="form-label">Select Nurse </span></label>
                                            <select class="form-select" id="nurse_id" name="nurse_id">
                                                <option value="">Select Nurse</option>
                                                <?php foreach ($nurses as $n): ?>
                                                    <option value="<?php echo $n->getUserId(); ?>"><?php echo htmlspecialchars($n->getFirstName() . ' ' . $n->getLastName()); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                            <textarea class="form-control" id="message" name="message" rows="4" required placeholder="Type your emergency message here..."></textarea>
                                        </div>
                                        <div class="col-12 text-center">
                                            <button type="submit" class="btn btn-gradient-danger px-5 py-2">Send Alert</button>
                                        </div>
                                    </form>
                                </div>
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
    <script>
        (function() {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms)
                .forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
        })();
    </script>
    <?php include 'components/js_files.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        (function() {
            const urlParams = new URLSearchParams(window.location.search);
            const msg = urlParams.get('msg');
            const icon = urlParams.get('icon') || 'info';

            if (msg) {
                Swal.fire({
                    icon: icon,
                    title: decodeURIComponent(msg),
                    confirmButtonColor: '#dc3545'
                });
            }
        })();
    </script>
    <script>
        (function() {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms)
                .forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
        })();
    </script>
</body>

</body>

</html>