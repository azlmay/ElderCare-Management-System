<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Appoinment.php';
require_once '../classes/Patient.php';
require_once '../classes/Doctor.php';
require_once '../classes/Nurse.php';

use Classes\DbConnector;
use Classes\User;
use Classes\Appointment;
use Classes\Patient;
use Classes\Doctor;
use Classes\Nurse;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header('Location: ../index.php');
    exit();
}

$appointmentId = isset($_GET['id']) ? $_GET['id'] : null;
if ($appointmentId) {
    $appointment = Appointment::getAppointmentById($con, $appointmentId);
    if (!$appointment) {
        header('Location: appointments.php?msg=Appointment not found!&icon=error');
        exit();
    }
} else {
    header('Location: appointments.php?msg=No appointment selected!&icon=warning');
    exit();
}

// Fetch patients for this host
$hostId = $_SESSION['id'];
$patients = array_filter(Patient::getAllPatients($con), function ($p) use ($hostId) {
    return $p->getHostId() == $hostId;
});
$doctors = Doctor::getAllDoctors($con);
$nurses = Nurse::getAllNurses($con);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'components/head.php'; ?>
    <title>Edit Appointment</title>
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
                                <i class="mdi mdi-calendar-edit"></i>
                            </span> Edit Appointment
                        </h3>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="appointments.php">Appointments</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit</li>
                            </ul>
                        </nav>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <div class="card shadow-lg border-0 rounded-4">
                                <div class="card-body p-5">
                                    <h4 class="mb-4 text-center">Edit Appointment Details</h4>
                                    <form action="controllers/edit_appointment_process.php" method="POST" class="row g-3 needs-validation" novalidate>
                                        <input type="hidden" name="appointment_id" value="<?php echo $appointment->getAppointmentId(); ?>">
                                        <div class="col-md-6">
                                            <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
                                            <select class="form-select" id="patient_id" name="patient_id" required>
                                                <option value="">Select Patient</option>
                                                <?php foreach ($patients as $p): ?>
                                                    <option value="<?php echo $p->getPatientId(); ?>" <?php if ($appointment->getPatientId() == $p->getPatientId()) echo 'selected'; ?>><?php echo htmlspecialchars($p->getFirstName() . ' ' . $p->getLastName()); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="doctor_id" class="form-label">Doctor <span class="text-danger">*</span></label>
                                            <select class="form-select" id="doctor_id" name="doctor_id" required>
                                                <option value="">Select Doctor</option>
                                                <?php foreach ($doctors as $d): ?>
                                                    <option value="<?php echo $d->getUserId(); ?>" <?php if ($appointment->getDoctorId() == $d->getUserId()) echo 'selected'; ?>><?php echo htmlspecialchars($d->getFirstName() . ' ' . $d->getLastName() . '-' . $d->getSpecialization()); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="nurse_id" class="form-label">Nurse</label>
                                            <select class="form-select" id="nurse_id" name="nurse_id">
                                                <option value="">Select Nurse (optional)</option>
                                                <?php foreach ($nurses as $n): ?>
                                                    <option value="<?php echo $n->getUserId(); ?>" <?php if ($appointment->getNurseId() == $n->getUserId()) echo 'selected'; ?>><?php echo htmlspecialchars($n->getFirstName() . ' ' . $n->getLastName()); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="date" name="date" required value="<?php echo htmlspecialchars($appointment->getAppointmentDate()); ?>">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="time" class="form-label">Time <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control" id="time" name="time" required value="<?php echo htmlspecialchars($appointment->getAppointmentTime()); ?>">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="notes" class="form-label">Notes</label>
                                            <textarea class="form-control" id="notes" name="notes" rows="2"><?php echo htmlspecialchars($appointment->getNotes()); ?></textarea>
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn btn-gradient-primary px-4">Update Appointment</button>
                                            <a href="appointments.php" class="btn btn-secondary ms-2">Cancel</a>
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
            // SweetAlert for status messages
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');
            if (status) {
                let msg = '',
                    icon = 'info';
                switch (status) {
                    case '2':
                        msg = 'Appointment updated successfully!';
                        icon = 'success';
                        break;
                    case '3':
                        msg = 'Invalid date or time!';
                        icon = 'error';
                        break;
                    case '4':
                        msg = 'Appointment update failed!';
                        icon = 'error';
                        break;
                    case '1':
                        msg = 'You must fill all required fields!';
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