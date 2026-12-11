<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Nurse.php';

use Classes\DbConnector;
use Classes\Nurse;
use Classes\User;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$nurseId = isset($_GET['id']) ? $_GET['id'] : null;

if ($nurseId) {
    $nurse = Nurse::getNurseById($con, $nurseId);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'components/head.php'; ?>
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
                            <span class="page-title-icon bg-gradient-primary text-white me-2">
                                <i class="mdi mdi-account-edit"></i>
                            </span> Edit Nurse
                        </h3>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="manage_nurses.php">Nurses</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit Nurse</li>
                            </ul>
                        </nav>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Edit Nurse Details</h4>
                                    <form action="controllers/edit_nurse_process.php" method="POST" class="needs-validation" novalidate>
                                        <input type="hidden" name="nurse_id" value="<?php echo $nurse->getUserId(); ?>">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="firstname" class="form-label">First Name</label>
                                                <input type="text" class="form-control" id="firstname" name="firstname" required value="<?php echo htmlspecialchars($nurse->getFirstName()); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="lastname" class="form-label">Last Name</label>
                                                <input type="text" class="form-control" id="lastname" name="lastname" required value="<?php echo htmlspecialchars($nurse->getLastName()); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($nurse->getEmail()); ?>">
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label for="phone" class="form-label">Phone Number</label>
                                                <input type="tel" class="form-control" id="phone" name="phone" pattern="[0-9]{10,15}" required value="<?php echo htmlspecialchars($nurse->getContactNumber()); ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="dob" class="form-label">Date of Birth</label>
                                                <input type="date" class="form-control" id="dob" name="dob" required value="<?php echo htmlspecialchars($nurse->getDob()); ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="address" class="form-label">Address</label>
                                                <input type="text" class="form-control" id="address" name="address" required value="<?php echo htmlspecialchars($nurse->getAddress()); ?>">
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label for="nurse_license" class="form-label">Nursing License Number</label>
                                                <input type="text" class="form-control" id="nurse_license" name="nurse_license" required value="<?php echo htmlspecialchars($nurse->getLicenseNumber()); ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="nurse_experience" class="form-label">Years of Experience</label>
                                                <input type="number" min="0" class="form-control" id="nurse_experience" name="nurse_experience" required value="<?php echo (int)$nurse->getExperienceYears(); ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-select" id="status" name="status">
                                                    <option value="Active" <?php echo $nurse->getStatus() === 'Active' ? 'selected' : ''; ?>>Active</option>
                                                    <option value="Inactive" <?php echo $nurse->getStatus() === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-gradient-primary">Update Nurse</button>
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
            const urlParams = new URLSearchParams(window.location.search);
            const msg = urlParams.get('msg');
            const icon = urlParams.get('icon') || 'info';
            if (msg) {
                Swal.fire({
                    icon: icon,
                    title: msg,
                    confirmButtonColor: '#9358ac'
                });
            }
        })();
    </script>
</body>

</html>