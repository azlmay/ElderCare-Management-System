<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Doctor.php';

use classes\DbConnector;
use Classes\Doctor;
use classes\User;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$doctorId = isset($_GET['id']) ? $_GET['id'] : null;

if ($doctorId) {
    $doctor = Doctor::getDoctorById($con, $doctorId);
}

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
                                <i class="mdi mdi-account-edit"></i>
                            </span> Edit Doctor
                        </h3>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="manage_doctors.php">Doctors</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit Doctor</li>
                            </ul>
                        </nav>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Edit Doctor Details</h4>
                                    <form action="controllers/edit_doctor_process.php" method="POST" class="needs-validation" novalidate>
                                        <input type="hidden" name="doctor_id" value="<?php echo $doctor->getUserId(); ?>">

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="firstname" class="form-label">First Name</label>
                                                <input type="text" class="form-control" id="firstname" name="firstname" required value="<?php echo htmlspecialchars($doctor->getFirstName()); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="lastname" class="form-label">Last Name</label>
                                                <input type="text" class="form-control" id="lastname" name="lastname" required value="<?php echo htmlspecialchars($doctor->getLastName()); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($doctor->getEmail()); ?>">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label for="phone" class="form-label">Phone Number</label>
                                                <input type="tel" class="form-control" id="phone" name="phone" pattern="[0-9]{10,15}" required value="<?php echo htmlspecialchars($doctor->getContactNumber()); ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="dob" class="form-label">Date of Birth</label>
                                                <input type="date" class="form-control" id="dob" name="dob" required value="<?php echo htmlspecialchars($doctor->getDob()); ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="address" class="form-label">Address</label>
                                                <input type="text" class="form-control" id="address" name="address" required value="<?php echo htmlspecialchars($doctor->getAddress()); ?>">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label for="doctor_specialization" class="form-label">Specialization</label>
                                                <input type="text" class="form-control" id="doctor_specialization" name="doctor_specialization" required value="<?php echo htmlspecialchars($doctor->getSpecialization()); ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="doctor_license" class="form-label">Medical License Number</label>
                                                <input type="text" class="form-control" id="doctor_license" name="doctor_license" required value="<?php echo htmlspecialchars($doctor->getLicenseNumber()); ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="doctor_experience" class="form-label">Years of Experience</label>
                                                <input type="number" min="0" class="form-control" id="doctor_experience" name="doctor_experience" required value="<?php echo (int)$doctor->getExperienceYears(); ?>">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-select" id="status" name="status">
                                                    <option value="Active" <?php echo $doctor->getStatus() === 'Active' ? 'selected' : ''; ?>>Active</option>
                                                    <option value="Inactive" <?php echo $doctor->getStatus() === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                                </select>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-gradient-primary">Update Doctor</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- You can keep the rest of the dashboard content or remove as needed -->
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
</body>

</html>