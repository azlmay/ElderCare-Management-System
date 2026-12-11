<?php
session_start();

require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Appoinment.php';
require_once '../classes/Patient.php';
require_once '../classes/Doctor.php';
require_once '../classes/Nurse.php';
require_once '../classes/Notification.php';

use Classes\DbConnector;
use Classes\User;
use Classes\Appointment;
use Classes\Patient;
use Classes\Doctor;
use Classes\Nurse;
use Classes\Notification;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'doctor') {
    header('Location: ../index.php');
    exit();
}

// Fetch all appointments for this doctor using the Appointment class
$doctorId = $_SESSION['id'];
$appointments = Appointment::getAllAppointments($con, ['doctor_id' => $doctorId]);

// Get all patients for this doctor as objects (for name resolution)
$patients = Patient::getAppointedPatientsByDoctorId($con, $doctorId);

// Get appointment IDs
$appointmentIds = array_map(fn($a) => $a->getAppointmentId(), $appointments);

// Fetch notifications linked to these appointments
$notificationsByAppointment = Notification::getNotificationsByAppointmentIds($con, $appointmentIds);

// Helper functions
function getPatientName($id, $patients)
{
    foreach ($patients as $p) {
        if ($p->getPatientId() == $id) {
            return $p->getFirstName() . ' ' . $p->getLastName();
        }
    }
    return 'Unknown';
}

function getNurseName($id, $con)
{
    if (!$id) return '';
    $nurse = Nurse::getNurseById($con, $id);
    return $nurse ? $nurse->getFirstName() . ' ' . $nurse->getLastName() : '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'components/head.php'; ?>
    <style>
        .disabled-link {
            pointer-events: none;
            cursor: not-allowed;
            opacity: 0.6;
        }

        button[disabled] {
            cursor: not-allowed !important;
            opacity: 0.4 !important;
        }
    </style>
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
                                <i class="mdi mdi-calendar"></i>
                            </span> Appointments
                        </h3>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Appointments</li>
                            </ul>
                        </nav>
                    </div>

                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-body">
                            <h4 class="mb-4">All Appointments for Your Patients</h4>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Patient</th>
                                            <th>Nurse</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Status</th>
                                            <th>Notes</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($appointments)): ?>
                                            <?php foreach ($appointments as $i => $a): ?>
                                                <?php
                                                $notification = $notificationsByAppointment[$a->getAppointmentId()] ?? null;
                                                $isChecked = $notification ? $notification->getIsChecked() : false;
                                                ?>
                                                <tr>
                                                    <td><?php echo $i + 1; ?></td>
                                                    <td><?php echo htmlspecialchars(getPatientName($a->getPatientId(), $patients)); ?></td>
                                                    <td><?php echo htmlspecialchars(getNurseName($a->getNurseId(), $con)); ?></td>
                                                    <td><?php echo htmlspecialchars($a->getAppointmentDate()); ?></td>
                                                    <td><?php echo htmlspecialchars($a->getAppointmentTime()); ?></td>
                                                    <td>
                                                        <?php
                                                        $status = strtolower($a->getStatus());
                                                        $badge = 'badge-secondary';
                                                        if ($status === 'confirmed') $badge = 'badge-gradient-info';
                                                        elseif ($status === 'pending') $badge = 'badge-gradient-warning';
                                                        elseif ($status === 'cancelled') $badge = 'badge-gradient-danger';
                                                        elseif ($status === 'completed') $badge = 'badge-gradient-info';
                                                        ?>
                                                        <span class="badge <?php echo $badge; ?>"><?php echo ucfirst($status); ?></span>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($a->getNotes()); ?></td>
                                                    <td>
                                                        <?php
                                                        // Recalculate inside for clarity
                                                        $status = strtolower($a->getStatus());
                                                        $appointmentId = $a->getAppointmentId();
                                                        $hostId = $a->getHostId();
                                                        $patientId = $a->getPatientId();

                                                        // Disable buttons if status is NOT pending and notification isChecked = true
                                                        $disableApproveRejectChecking = ($status !== 'pending' && $isChecked);
                                                        ?>

                                                        <!-- Approve -->
                                                        <a href="<?php echo $disableApproveRejectChecking || $status !== 'pending' ? '#' : 'controllers/approve_appointment.php?id=' . $appointmentId; ?>"
                                                            class="btn btn-sm btn-primary <?php echo $disableApproveRejectChecking || $status !== 'pending' ? 'disabled-link' : ''; ?>"
                                                            <?php echo $disableApproveRejectChecking || $status !== 'pending' ? 'onclick="return false;"' : ''; ?>>
                                                            Approve
                                                        </a>

                                                        <!-- Reject -->
                                                        <a href="<?php echo $disableApproveRejectChecking || $status !== 'pending' ? '#' : 'controllers/reject_appointment.php?id=' . $appointmentId; ?>"
                                                            class="btn btn-sm btn-danger <?php echo $disableApproveRejectChecking || $status !== 'pending' ? 'disabled-link' : ''; ?>"
                                                            <?php echo $disableApproveRejectChecking || $status !== 'pending' ? 'onclick="return false;"' : ''; ?>>
                                                            Reject
                                                        </a>

                                                        <!-- Checking -->
                                                        <form action="controllers/send_checking_notification.php" method="post" style="display:inline;">
                                                            <input type="hidden" name="appointment_id" value="<?php echo $appointmentId; ?>">
                                                            <input type="hidden" name="host_id" value="<?php echo $hostId; ?>">
                                                            <button type="submit" class="btn btn-sm btn-warning" <?php echo $disableApproveRejectChecking ? 'disabled' : ''; ?>>
                                                                <?php echo $isChecked ? 'Checked' : 'Checking'; ?>
                                                            </button>
                                                        </form>

                                                        <!-- Completed -->
                                                        <a href="#"
                                                            class="btn btn-sm btn-success btn-complete-appointment"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#completeModal"
                                                            data-appointment-id="<?php echo $appointmentId; ?>"
                                                            data-patient-id="<?php echo $patientId; ?>"
                                                            data-host-id="<?php echo $hostId; ?>">
                                                            Completed
                                                        </a>

                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="9" class="text-center">No appointments found.</td>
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

    <!-- Complete Appointment Modal -->
    <div class="modal fade" id="completeModal" tabindex="-1" aria-labelledby="completeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 75%;">
            <div class="modal-content">
                <form action="controllers/complete_appointment_process.php" method="post" id="completeForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="completeModalLabel">Complete Appointment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden" name="appointment_id" id="modal_appointment_id">
                        <input type="hidden" name="patient_id" id="modal_patient_id">
                        <input type="hidden" name="host_id" id="modal_host_id">


                        <div class="mb-3">
                            <label for="condition_summary" class="form-label">Condition Summary</label>
                            <textarea class="form-control" name="condition_summary" id="condition_summary" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="treatment_notes" class="form-label">Treatment Notes</label>
                            <textarea class="form-control" name="treatment_notes" id="treatment_notes" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" class="form-control" name="price" id="price" min="0" step="0.01" placeholder="Enter price" required>
                        </div>

                        <hr>

                        <h6>Prescribed Medications</h6>
                        <div id="medications-wrapper">
                            <div class="medication-group row g-2 mb-2">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="med_name[]" placeholder="Medication Name" required>
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" name="med_dosage[]" placeholder="Dosage" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="med_instructions[]" placeholder="Instructions" required>
                                </div>
                                <div class="col-md-2">
                                    <input type="date" class="form-control" name="med_start[]" required>
                                </div>
                                <div class="col-md-2">
                                    <input type="date" class="form-control" name="med_end[]" required>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="addMedication()">+ Add Medication</button>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Save & Complete</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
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
                    title: decodeURIComponent(msg),
                    confirmButtonColor: '#9358ac'
                });
            }
        })();

        document.addEventListener('DOMContentLoaded', () => {
            const deleteButtons = document.querySelectorAll('.btn-delete-appointment');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const href = this.getAttribute('href');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "This appointment will be permanently deleted.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = href;
                        }
                    });
                });
            });

            const completeButtons = document.querySelectorAll('.btn-complete-appointment');
            completeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const appointmentId = this.getAttribute('data-appointment-id');
                    const patientId = this.getAttribute('data-patient-id');
                    const hostId = this.getAttribute('data-host-id');

                    document.getElementById('modal_appointment_id').value = appointmentId;
                    document.getElementById('modal_patient_id').value = patientId;
                    document.getElementById('modal_host_id').value = hostId;

                    document.getElementById('condition_summary').value = '';
                    document.getElementById('treatment_notes').value = '';
                    document.getElementById('price').value = '';
                    document.getElementById('medications-wrapper').innerHTML = getMedicationInputGroup();
                });
            });
        });

        function getMedicationInputGroup() {
            return `
            <div class="medication-group row g-2 mb-2">
                <div class="col-md-3">
                    <input type="text" class="form-control" name="med_name[]" placeholder="Medication Name" required>
                </div>
                <div class="col-md-2">
                    <input type="text" class="form-control" name="med_dosage[]" placeholder="Dosage" required>
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control" name="med_instructions[]" placeholder="Instructions" required>
                </div>
                <div class="col-md-2">
                    <input type="date" class="form-control" name="med_start[]" required>
                </div>
                <div class="col-md-2">
                    <input type="date" class="form-control" name="med_end[]" required>
                </div>
            </div>`;
        }

        function addMedication() {
            const wrapper = document.getElementById('medications-wrapper');
            wrapper.insertAdjacentHTML('beforeend', getMedicationInputGroup());
        }
    </script>

</body>

</html>