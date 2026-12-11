<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/Patient.php';

use Classes\DbConnector;
use Classes\Patient;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header('Location: ../index.php');
    exit();
}

$patientId = isset($_GET['id']) ? $_GET['id'] : null;
if ($patientId) {
    $patient = Patient::getPatientById($con, $patientId);
    if (!$patient) {
        header('Location: manage_patients.php?msg=Patient not found!&icon=error');
        exit();
    }
} else {
    header('Location: manage_patients.php?msg=No patient selected!&icon=warning');
    exit();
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
                            </span> Edit Patient
                        </h3>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit Patient</li>
                            </ul>
                        </nav>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="card shadow-lg border-0 rounded-4">
                                <div class="card-body p-5">
                                    <h4 class="mb-4 text-center">Edit Patient Details</h4>
                                    <form action="controllers/edit_patient_process.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                        <input type="hidden" name="patient_id" value="<?php echo $patient->getPatientId(); ?>">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="firstname" class="form-label">First Name</label>
                                                <input type="text" class="form-control" id="firstname" name="firstname" required value="<?php echo htmlspecialchars($patient->getFirstName()); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="lastname" class="form-label">Last Name</label>
                                                <input type="text" class="form-control" id="lastname" name="lastname" required value="<?php echo htmlspecialchars($patient->getLastName()); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="phone" class="form-label">Phone Number</label>
                                                <input type="tel" class="form-control" id="phone" name="contact_number" required pattern="[0-9]{10,15}" value="<?php echo htmlspecialchars($patient->getContactNumber()); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="dob" class="form-label">Date of Birth</label>
                                                <input type="date" class="form-control" id="dob" name="dob" required value="<?php echo htmlspecialchars($patient->getDob()); ?>">
                                            </div>
                                            <div class="col-md-12">
                                                <label for="address" class="form-label">Address</label>
                                                <textarea class="form-control" id="address" name="address" rows="1" required><?php echo htmlspecialchars($patient->getAddress()); ?></textarea>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="age" class="form-label">Age</label>
                                                <input type="text" class="form-control" id="age" name="age" required value="<?php echo htmlspecialchars($patient->getAge()); ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="gender" class="form-label">Gender</label>
                                                <select class="form-select" id="gender" name="gender" required>
                                                    <option value="" disabled>Select Gender</option>
                                                    <option value="male" <?php if ($patient->getGender() === 'male') echo 'selected'; ?>>Male</option>
                                                    <option value="female" <?php if ($patient->getGender() === 'female') echo 'selected'; ?>>Female</option>
                                                    <option value="other" <?php if ($patient->getGender() === 'other') echo 'selected'; ?>>Other</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="blood_group" class="form-label">Blood Group</label>
                                                <select class="form-select" id="blood_group" name="blood_group">
                                                    <option value="" disabled>Select Blood Group</option>
                                                    <?php $bgroups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
                                                    foreach ($bgroups as $bg) {
                                                        $sel = ($patient->getBloodGroup() === $bg) ? 'selected' : '';
                                                        echo "<option value='$bg' $sel>$bg</option>";
                                                    } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="medical_notes" class="form-label">Current Medications</label>
                                                <textarea class="form-control" id="medical_notes" name="medical_notes" rows="2"><?php echo htmlspecialchars($patient->getMedicalNotes()); ?></textarea>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="medical_conditions" class="form-label">Medical Conditions</label>
                                                <textarea class="form-control" id="medical_conditions" name="medical_conditions" rows="2"><?php echo htmlspecialchars($patient->getMedicalConditions()); ?></textarea>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="allergies" class="form-label">Allergies</label>
                                                <textarea class="form-control" id="allergies" name="allergies" rows="2"><?php echo htmlspecialchars($patient->getAllergies()); ?></textarea>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="emergency_name" class="form-label">Emergency Contact Name</label>
                                                <input type="text" class="form-control" id="emergency_name" name="emergency_contact_name" value="<?php echo htmlspecialchars($patient->getEmergencyContactName()); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="emergency_phone" class="form-label">Emergency Contact Number</label>
                                                <input type="tel" class="form-control" id="emergency_phone" name="emergency_contact_number" pattern="[0-9]{10,15}" value="<?php echo htmlspecialchars($patient->getEmergencyContactNumber()); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="insurance_provider" class="form-label">Insurance Provider</label>
                                                <input type="text" class="form-control" id="insurance_provider" name="insurance_provider" value="<?php echo htmlspecialchars($patient->getInsuranceProvider()); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="insurance_number" class="form-label">Insurance Number / Policy ID</label>
                                                <input type="text" class="form-control" id="insurance_number" name="insurance_number" value="<?php echo htmlspecialchars($patient->getInsuranceNumber()); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="national_id" class="form-label">NIC / Passport Number</label>
                                                <input type="text" class="form-control" id="national_id" name="national_id" value="<?php echo htmlspecialchars($patient->getNationalId()); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="photo" class="form-label">Patient Photo</label>
                                                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                                                <input type="hidden" name="existing_photo" value="<?php echo htmlspecialchars($patient->getPhoto()); ?>">
                                                <?php if ($patient->getPhoto()): ?>
                                                    <img src="../uploads/patient_photos/<?php echo htmlspecialchars($patient->getPhoto()); ?>" alt="Patient Photo" class="img-thumbnail mt-2" width="100">
                                                <?php endif; ?>
                                            </div>

                                        </div>
                                        <button type="submit" class="btn btn-gradient-primary w-100 mt-4">Update Patient</button>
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
            // SweetAlert for status messages
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');
            if (status) {
                let msg = '',
                    icon = 'info';
                switch (status) {
                    case '2':
                        msg = 'Patient updated successfully!';
                        icon = 'success';
                        break;
                    case '3':
                        msg = 'Invalid phone number!';
                        icon = 'error';
                        break;
                    case '4':
                        msg = 'Patient update failed!';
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