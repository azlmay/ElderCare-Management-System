<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';

use classes\DbConnector;
use classes\User;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$user = User::getUserById($con, $_SESSION['id']);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'components/head.php'; ?>
</head>

<body>
    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?php include 'components/header.php'; ?>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_sidebar.html -->
            <?php include 'components/sidebar.php'; ?>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="page-header">
                        <h3 class="page-title">
                            <span class="page-title-icon bg-gradient-primary text-white me-2">
                                <i class="mdi mdi-account-plus"></i>
                            </span> Create Doctor
                        </h3>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Create Doctor</li>
                            </ul>
                        </nav>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="card shadow-lg border-0 rounded-4">
                                <div class="card-body p-5">
                                    <h4 class="mb-4 text-center">Doctor Registration</h4>
                                    <form action="controllers/create_doctor_process.php" method="POST" class="needs-validation" novalidate>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="firstname" class="form-label">First Name</label>
                                                <input type="text" class="form-control" id="firstname" name="firstname" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="lastname" class="form-label">Last Name</label>
                                                <input type="text" class="form-control" id="lastname" name="lastname" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="email" class="form-label">Email address</label>
                                                <input type="email" class="form-control" id="email" name="email" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="phone" class="form-label">Phone Number</label>
                                                <input type="tel" class="form-control" id="phone" name="phone" required pattern="[0-9]{10,15}">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="dob" class="form-label">Date of Birth</label>
                                                <input type="date" class="form-control" id="dob" name="dob" required>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="address" class="form-label">Address</label>
                                                <textarea class="form-control" id="address" name="address" rows="1" required></textarea>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="doctor_specialization" class="form-label">Specialization</label>
                                                <input type="text" class="form-control" id="doctor_specialization" name="doctor_specialization" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="doctor_license" class="form-label">Medical License Number</label>
                                                <input type="text" class="form-control" id="doctor_license" name="doctor_license" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="doctor_experience" class="form-label">Years of Experience</label>
                                                <input type="number" min="0" class="form-control" id="doctor_experience" name="doctor_experience" required>
                                            </div>
                                            <input type="hidden" name="role" value="doctor">
                                            <div class="col-md-6">
                                                <label for="password" class="form-label">Password</label>
                                                <input type="password" class="form-control" id="password" name="password" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-gradient-primary w-100 mt-4">Create Doctor</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <?php include 'components/footer.php'; ?>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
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
            // SweetAlert for status messages
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');
            if (status) {
                let msg = '',
                    icon = 'info';
                switch (status) {
                    case '2':
                        msg = 'Doctor registered successfully!';
                        icon = 'success';
                        break;
                    case '3':
                        msg = 'Password must be at least 8 characters!';
                        icon = 'warning';
                        break;
                    case '4':
                        msg = 'Passwords do not match!';
                        icon = 'error';
                        break;
                    case '5':
                        msg = 'Email already exists!';
                        icon = 'error';
                        break;
                    case '6':
                        msg = 'Invalid phone number!';
                        icon = 'error';
                        break;
                    case '7':
                        msg = 'Registration failed!';
                        icon = 'error';
                        break;
                    case '1':
                        msg = 'You must fill all fields!';
                        icon = 'warning';
                        break;
                    default:
                        msg = 'Something went wrong!';
                        icon = 'error';
                        break;
                }
                Swal.fire({
                    icon: icon,
                    title: msg,
                    confirmButtonColor: '#9358ac',
                });
            }
        })();
    </script>
</body>

</html>