<?php
session_start();

require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Appoinment.php';
require_once '../classes/Patient.php';
require_once '../classes/Doctor.php';
require_once '../classes/Nurse.php';
require_once '../classes/HealthReport.php';
require_once '../classes/MyReport.php';

use Classes\DbConnector;
use Classes\User;
use Classes\Appointment;
use Classes\Patient;
use Classes\Doctor;
use Classes\Nurse;
use Classes\HealthReport;
use Classes\MyReport;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header('Location: ../index.php');
    exit();
}

$hostId = $_SESSION['id'];
$allPatients = Patient::getAllPatients($con);
$patients = array_filter($allPatients, fn($p) => $p->getHostId() == $hostId);
$patientIds = array_map(fn($p) => $p->getPatientId(), $patients);

// Get reports from doctor
$reports = HealthReport::getReportsByHostId($con, $hostId);

// Get My Reports
$myReports = [];
$reportsFromDb = MyReport::getAllReportsByHostId($con, $hostId);

foreach ($reportsFromDb as $report) {
    $patientName = 'Unknown';
    foreach ($patients as $p) {
        if ($p->getPatientId() == $report->getPatientId()) {
            $patientName = $p->getFirstName() . ' ' . $p->getLastName();
            break;
        }
    }

    $myReports[] = [
        'id' => $report->getReportId(), // ✅ FIX: Include report ID for delete
        'patient_id' => $report->getPatientId(),
        'patient_name' => $patientName,
        'file' => $report->getReportFile()
    ];
}

function getDoctorName($id, $con)
{
    $doc = Doctor::getDoctorById($con, $id);
    return $doc ? $doc->getFirstName() . ' ' . $doc->getLastName() : 'Unknown';
}
function getNurseName($id, $con)
{
    if (!$id) return '';
    $nurse = Nurse::getNurseById($con, $id);
    return $nurse ? $nurse->getFirstName() . ' ' . $nurse->getLastName() : '';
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
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'components/head.php'; ?>
    <title>Manage Reports</title>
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
                                <i class="mdi mdi-file-document"></i>
                            </span> Manage Reports
                        </h3>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Reports</li>
                            </ul>
                        </nav>
                    </div>

                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-body">
                            <h4 class="mb-4">Patient Medical Reports (PDF)</h4>
                            <div class="mb-4">
                                <form action="controllers/upload_report.php" method="POST" enctype="multipart/form-data" class="row g-2 align-items-center w-100">
                                    <div class="col-md-3 col-12">
                                        <label class="mb-0 fw-bold">Add Patient's Report (PDF):</label>
                                    </div>
                                    <div class="col-md-3 col-12">
                                        <select name="patient_id" class="form-select form-select-sm w-100" required>
                                            <option value="">Select Patient</option>
                                            <?php foreach ($patients as $p): ?>
                                                <option value="<?php echo $p->getPatientId(); ?>"><?php echo htmlspecialchars($p->getFirstName() . ' ' . $p->getLastName()); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <input type="file" name="report_pdf" accept="application/pdf" class="form-control form-control-sm w-100" required>
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <button type="submit" class="btn btn-gradient-primary w-100">Upload</button>
                                    </div>
                                </form>
                            </div>

                            <div class="mb-4">
                                <button id="btnAllReports" class="btn btn-outline-primary btn-sm me-2">All Reports</button>
                                <button id="btnMyReports" class="btn btn-outline-secondary btn-sm">My Reports</button>
                            </div>

                            <!-- All Reports -->
                            <div id="tableAllReports">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Patient</th>
                                                <th>Doctor</th>
                                                <th>Nurse</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Summary</th>
                                                <th>Upload New</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($reports)): ?>
                                                <?php foreach ($reports as $i => $r): ?>
                                                    <tr>
                                                        <td><?= $i + 1 ?></td>
                                                        <td><?= htmlspecialchars(getPatientName($r->getPatientId(), $patients)) ?></td>
                                                        <td><?= htmlspecialchars(getDoctorName($r->getDoctorId(), $con)) ?></td>
                                                        <td><?= htmlspecialchars(getNurseName($r->getNurseId(), $con)) ?></td>
                                                        <td><?= htmlspecialchars($r->getReportDate()) ?></td>
                                                        <td>-</td>
                                                        <td>
                                                            <?php if ($r->getReportFile()): ?>
                                                                <a href="../uploads/reports/<?= htmlspecialchars($r->getReportFile()) ?>" target="_blank" class="btn btn-sm btn-success">View PDF</a>
                                                            <?php else: ?>
                                                                <span class="text-muted">No report</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <form action="controllers/upload_report.php" method="POST" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                                                                <input type="hidden" name="patient_id" value="<?= $r->getPatientId() ?>">
                                                                <input type="file" name="report_pdf" accept="application/pdf" class="form-control form-control-sm" required style="max-width: 160px;">
                                                                <button type="submit" class="btn btn-sm btn-primary">Upload</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="8" class="text-center text-muted">No reports found.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- My Reports -->
                            <div id="tableMyReports" style="display: none;">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Patient ID</th>
                                                <th>Patient Name</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($myReports)): ?>
                                                <?php foreach ($myReports as $r): ?>
                                                    <tr>
                                                        <td><?= $r['patient_id'] ?></td>
                                                        <td><?= htmlspecialchars($r['patient_name']) ?></td>
                                                        <td>
                                                            <a href="../uploads/my_reports/<?= $r['file'] ?>" class="btn btn-sm btn-success">View</a>
                                                            <a href="controllers/delete_my_report.php?id=<?= $r['id'] ?>"
                                                                class="btn btn-sm btn-danger btn-delete-report"
                                                                data-id="<?= $r['id'] ?>">
                                                                Delete
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted">No personal reports found.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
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
        const btnAllReports = document.getElementById("btnAllReports");
        const btnMyReports = document.getElementById("btnMyReports");
        const tableAll = document.getElementById("tableAllReports");
        const tableMine = document.getElementById("tableMyReports");

        btnAllReports.onclick = () => {
            tableAll.style.display = "block";
            tableMine.style.display = "none";
            btnAllReports.classList.add("btn-primary");
            btnMyReports.classList.remove("btn-primary");
        };

        btnMyReports.onclick = () => {
            tableAll.style.display = "none";
            tableMine.style.display = "block";
            btnMyReports.classList.add("btn-primary");
            btnAllReports.classList.remove("btn-primary");
        };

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
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const deleteButtons = document.querySelectorAll(".btn-delete-report");

            deleteButtons.forEach(btn => {
                btn.addEventListener("click", function(e) {
                    e.preventDefault();
                    const reportId = this.getAttribute("data-id");
                    const url = this.getAttribute("href");

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to recover this report!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = url;
                        }
                    });
                });
            });
        });
    </script>

</body>

</html>