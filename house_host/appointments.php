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

// Fetch all appointments for patients belonging to this host
$hostId = $_SESSION['id'];

// Get all patients for this host as objects
$allPatients = Patient::getAllPatients($con);
$patients = array_filter($allPatients, function ($p) use ($hostId) {
    return $p->getHostId() == $hostId;
});
$patientIds = array_map(function ($p) {
    return $p->getPatientId();
}, $patients);

// Get all appointments for these patients using Appointment class
$appointments = [];
if (!empty($patientIds)) {
    foreach ($patientIds as $pid) {
        $apts = Appointment::getAllAppointments($con, ['patient_id' => $pid]);
        $appointments = array_merge($appointments, $apts);
    }
    // Sort by date DESC, time DESC
    usort($appointments, function ($a, $b) {
        if ($a->getAppointmentDate() === $b->getAppointmentDate()) {
            return strcmp($b->getAppointmentTime(), $a->getAppointmentTime());
        }
        return strcmp($b->getAppointmentDate(), $a->getAppointmentDate());
    });
}

function getPatientName($id, $patients)
{
    foreach ($patients as $p) {
        if ($p->getPatientId() == $id) {
            return $p->getFirstName() . ' ' . $p->getLastName();
        }
    }
    return 'Unknown';
}

function getDoctorName($id, $con)
{
    if ($id === null) {
        return '-';
    }

    $doc = Doctor::getDoctorById($con, $id);
    return $doc ? $doc->getFirstName() . ' ' . $doc->getLastName() : '-';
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
                                            <th>Doctor</th>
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
                                                <tr>
                                                    <td><?php echo $i + 1; ?></td>
                                                    <td><?php echo htmlspecialchars(getPatientName($a->getPatientId(), $patients) ?? '-'); ?></td>
                                                    <td><?php echo htmlspecialchars(getDoctorName($a->getDoctorId(), $con) ?? '-'); ?></td>
                                                    <td><?php echo htmlspecialchars(getNurseName($a->getNurseId(), $con) ?? '-'); ?></td>
                                                    <td><?php echo htmlspecialchars($a->getAppointmentDate() ?? '-'); ?></td>
                                                    <td><?php echo htmlspecialchars($a->getAppointmentTime() ?? '-'); ?></td>

                                                    <td>
                                                        <?php
                                                        $status = strtolower($a->getStatus());
                                                        $badge = 'badge-secondary';
                                                        if ($status === 'confirmed') $badge = 'badge-gradient-success';
                                                        elseif ($status === 'pending') $badge = 'badge-gradient-warning';
                                                        elseif ($status === 'cancelled') $badge = 'badge-gradient-danger';
                                                        elseif ($status === 'rescheduled') $badge = 'badge-gradient-info';
                                                        ?>
                                                        <span class="badge <?php echo $badge; ?>"><?php echo ucfirst($status); ?></span>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($a->getNotes()); ?></td>
                                                    <td>
                                                        <a href="edit_appointment.php?id=<?php echo $a->getAppointmentId(); ?>" class="btn btn-sm btn-primary">Edit</a>
                                                        <a href="controllers/delete_appointment.php?id=<?php echo $a->getAppointmentId(); ?>"
                                                            class="btn btn-sm btn-danger btn-delete-appointment">
                                                            Delete
                                                        </a>

                                                    </td>
                                                </tr>

                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="8" class="text-center">No appointments found.</td>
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
        });
    </script>

</body>

</html>