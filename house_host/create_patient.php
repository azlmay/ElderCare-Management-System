<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';

use classes\DbConnector;
use classes\User;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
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
                            </span> Add Patient
                        </h3>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Add Patient</li>
                            </ul>
                        </nav>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="card shadow-lg border-0 rounded-4">
                                <div class="card-body p-5">
                                    <h4 class="mb-4 text-center">Patient Registration</h4>
                                    <!-- inside your form (replace from <form> section onward) -->
                                    <form action="controllers/create_patient_process.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                        <div class="row g-3">

                                            <!-- Personal Info -->
                                            <div class="col-md-6">
                                                <label for="firstname" class="form-label">First Name</label>
                                                <input type="text" class="form-control" id="firstname" name="firstname" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="lastname" class="form-label">Last Name</label>
                                                <input type="text" class="form-control" id="lastname" name="lastname" required>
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
                                                <label for="age" class="form-label">Age</label>
                                                <input type="text" class="form-control" id="age" name="age" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="gender" class="form-label">Gender</label>
                                                <select class="form-select" id="gender" name="gender" required>
                                                    <option value="" disabled selected>Select Gender</option>
                                                    <option value="male">Male</option>
                                                    <option value="female">Female</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="blood_group" class="form-label">Blood Group</label>
                                                <select class="form-select" id="blood_group" name="blood_group">
                                                    <option value="" disabled selected>Select Blood Group</option>
                                                    <option value="A+">A+</option>
                                                    <option value="A-">A-</option>
                                                    <option value="B+">B+</option>
                                                    <option value="B-">B-</option>
                                                    <option value="O+">O+</option>
                                                    <option value="O-">O-</option>
                                                    <option value="AB+">AB+</option>
                                                    <option value="AB-">AB-</option>
                                                </select>
                                            </div>
                                            <!-- Medical & Health -->
                                            <div class="col-md-12">
                                                <label for="medical_notes" class="form-label">Current Medications</label>
                                                <textarea class="form-control" id="medical_notes" name="medical_notes" rows="2" required></textarea>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="medical_conditions" class="form-label">Medical Conditions</label>
                                                <textarea class="form-control" id="medical_conditions" name="medical_conditions" rows="2"></textarea>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="allergies" class="form-label">Allergies</label>
                                                <textarea class="form-control" id="allergies" name="allergies" rows="2"></textarea>
                                            </div>


                                            <!-- Emergency Contact -->
                                            <div class="col-md-6">
                                                <label for="emergency_name" class="form-label">Emergency Contact Name</label>
                                                <input type="text" class="form-control" id="emergency_name" name="emergency_name">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="emergency_phone" class="form-label">Emergency Contact Number</label>
                                                <input type="tel" class="form-control" id="emergency_phone" name="emergency_phone" pattern="[0-9]{10,15}">
                                            </div>

                                            <!-- Insurance -->
                                            <div class="col-md-6">
                                                <label for="insurance_provider" class="form-label">Insurance Provider</label>
                                                <input type="text" class="form-control" id="insurance_provider" name="insurance_provider">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="insurance_number" class="form-label">Insurance Number / Policy ID</label>
                                                <input type="text" class="form-control" id="insurance_number" name="insurance_number">
                                            </div>

                                            <!-- Identity -->
                                            <div class="col-md-6">
                                                <label for="national_id" class="form-label">NIC / Passport Number</label>
                                                <input type="text" class="form-control" id="national_id" name="national_id">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="photo" class="form-label">Patient Photo</label>
                                                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                                            </div>

                                            <!-- Login Info -->
                                            <input type="hidden" name="role" value="patient">
                                            <div class="col-md-6">
                                                <label for="password" class="form-label">Password</label>
                                                <input type="password" class="form-control" id="password" name="password" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-gradient-primary w-100 mt-4">Add Patient</button>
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
                        msg = 'Patient registered successfully!';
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
                        msg = 'Patient Registration failed!';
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