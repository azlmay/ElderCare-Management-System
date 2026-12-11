<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Doctor.php';
require_once '../classes/Patient.php';
require_once '../classes/Host.php';
require_once '../classes/Nurse.php';
require_once '../classes/Appoinment.php';
require_once '../classes/HealthReport.php';
require_once '../classes/EmergencyAlert.php';

use Classes\DbConnector;
use Classes\User;
use Classes\Doctor;
use Classes\Patient;
use Classes\Host;
use Classes\Nurse;
use Classes\Appointment;
use Classes\HealthReport;
use Classes\EmergencyAlert;

$con = DbConnector::getConnection();

$doctors = Doctor::getAllDoctors($con);
$patients = Patient::getAllPatients($con);
$hosts = Host::getAllHosts($con);
$nurses = Nurse::getAllNurses($con);
$appointments = Appointment::getAllAppointments($con);
$reports = HealthReport::getAllReports($con);
$alerts = EmergencyAlert::getAllAlerts($con);

// Prepare appointment data by year and month
$appointmentDataByYear = [];
foreach ($appointments as $a) {
    $status = strtolower($a->getStatus());
    $date = new DateTime($a->getAppointmentDate());
    $year = $date->format('Y');
    $month = (int)$date->format('n');

    if (!isset($appointmentDataByYear[$year])) {
        $appointmentDataByYear[$year] = [];
    }
    if (!isset($appointmentDataByYear[$year][$month])) {
        $appointmentDataByYear[$year][$month] = ['completed' => 0, 'confirmed' => 0, 'pending' => 0, 'cancelled' => 0];
    }

    if (in_array($status, ['completed', 'confirmed', 'pending', 'cancelled'])) {
        $appointmentDataByYear[$year][$month][$status]++;
    }
}

$availableYears = array_keys($appointmentDataByYear);
sort($availableYears);
$currentYear = date('Y');

// Gender counts
$genderCounts = ['male' => 0, 'female' => 0, 'other' => 0];
foreach ($patients as $p) {
    $g = strtolower($p->getGender());
    if (isset($genderCounts[$g])) {
        $genderCounts[$g]++;
    } else {
        $genderCounts['other']++;
    }
}

// Recent appointments and alerts
$recentAppointments = array_slice($appointments, 0, 5);
$recentAlerts = array_slice($alerts, 0, 3);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'components/head.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                                <i class="mdi mdi-home"></i>
                            </span> Dashboard
                        </h3>
                    </div>

                    <div class="row">
                        <div class="col-md-3 stretch-card grid-margin">
                            <div class="card bg-gradient-danger text-white">
                                <div class="card-body">
                                    <h4 class="mb-3">Doctors <i class="mdi mdi-stethoscope float-end"></i></h4>
                                    <h2><?php echo count($doctors); ?></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 stretch-card grid-margin">
                            <div class="card bg-gradient-info text-white">
                                <div class="card-body">
                                    <h4 class="mb-3">Patients <i class="mdi mdi-account-multiple float-end"></i></h4>
                                    <h2><?php echo count($patients); ?></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 stretch-card grid-margin">
                            <div class="card bg-gradient-success text-white">
                                <div class="card-body">
                                    <h4 class="mb-3">Hosts <i class="mdi mdi-home-account float-end"></i></h4>
                                    <h2><?php echo count($hosts); ?></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 stretch-card grid-margin">
                            <div class="card bg-gradient-primary text-white">
                                <div class="card-body">
                                    <h4 class="mb-3">Nurses <i class="mdi mdi-nurse float-end"></i></h4>
                                    <h2><?php echo count($nurses); ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Appointment and Gender Charts -->
                    <div class="row">
                        <div class="col-md-7 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title d-flex justify-content-between">
                                        Appointments per Month
                                        <select id="yearSelect" class="form-select form-select-sm w-auto">
                                            <?php foreach ($availableYears as $year): ?>
                                                <option value="<?php echo $year; ?>" <?php echo $year == $currentYear ? 'selected' : ''; ?>>
                                                    <?php echo $year; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </h4>
                                    <canvas id="appointmentStatusChart"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Patient Gender Distribution</h4>
                                    <canvas id="genderChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Appointments -->
                    <div class="row">
                        <div class="col-12 grid-margin">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Recent Appointments</h4>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Patient</th>
                                                    <th>Doctor</th>
                                                    <th>Host</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recentAppointments as $a):
                                                    $patient = Patient::getPatientById($con, $a->getPatientId());
                                                    $doctor = is_int($a->getDoctorId()) ? Doctor::getDoctorById($con, $a->getDoctorId()) : null;

                                                    $host = Host::getHostById($con, $a->getHostId());
                                                    $status = strtolower($a->getStatus());
                                                ?>
                                                    <tr>
                                                        <td><?php echo $patient ? htmlspecialchars($patient->getFirstName() . ' ' . $patient->getLastName()) : '-'; ?></td>
                                                        <td><?php echo $doctor ? 'Dr. ' . htmlspecialchars($doctor->getFirstName() . ' ' . $doctor->getLastName()) : '-'; ?></td>
                                                        <td><?php echo $host ? htmlspecialchars($host->getFirstName() . ' ' . $host->getLastName()) : '-'; ?></td>
                                                        <td><?php echo htmlspecialchars($a->getAppointmentDate()); ?></td>
                                                        <td>
                                                            <span class="badge badge-gradient-<?php
                                                                                                echo match ($status) {
                                                                                                    'confirmed', 'completed' => 'success',
                                                                                                    'pending' => 'warning',
                                                                                                    'cancelled' => 'danger',
                                                                                                    'rescheduled' => 'info',
                                                                                                    default => 'secondary',
                                                                                                };
                                                                                                ?>"><?php echo ucfirst($status); ?></span>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Emergency Alerts -->
                    <div class="row">
                        <div class="col-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Recent Emergency Alerts</h4>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Time</th>
                                                    <th>Host</th>
                                                    <th>Doctor</th>
                                                    <th>Message</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recentAlerts as $alert):
                                                    $host = Host::getHostById($con, $alert->getHostId());
                                                    $doctor = $alert->getDoctorId() ? Doctor::getDoctorById($con, $alert->getDoctorId()) : null;
                                                ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars(date('M d, Y H:i', strtotime($alert->getCreatedAt()))); ?></td>
                                                        <td><?php echo $host ? htmlspecialchars($host->getFirstName() . ' ' . $host->getLastName()) : '-'; ?></td>
                                                        <td><?php echo $doctor ? 'Dr. ' . htmlspecialchars($doctor->getFirstName() . ' ' . $doctor->getLastName()) : '-'; ?></td>
                                                        <td><?php echo htmlspecialchars($alert->getMessage()); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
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
    <!-- JS -->
    <script>
        const rawAppointmentData = <?php echo json_encode($appointmentDataByYear); ?>;
        const genderCounts = <?php echo json_encode($genderCounts); ?>;
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
        ];
        let appointmentStatusChart;

        function buildAppointmentChart(year) {
            const statuses = ['completed', 'confirmed', 'pending', 'cancelled'];
            const colors = {
                completed: '#20c997',
                confirmed: '#28a745',
                pending: '#ffc107',
                cancelled: '#dc3545',
            };

            const yearData = rawAppointmentData[year] || {};
            const datasets = statuses.map(status => ({
                label: status.charAt(0).toUpperCase() + status.slice(1),
                backgroundColor: colors[status],
                data: months.map((_, i) => yearData[i + 1]?.[status] || 0)
            }));

            if (appointmentStatusChart) appointmentStatusChart.destroy();
            const ctx = document.getElementById('appointmentStatusChart').getContext('2d');
            appointmentStatusChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        title: {
                            display: true,
                            text: 'Appointments in ' + year
                        }
                    },
                    scales: {
                        x: {
                            stacked: false
                        },
                        y: {
                            stacked: false,
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                stepSize: 1
                            }
                        }
                    }
                }

            });
        }

        document.getElementById('yearSelect').addEventListener('change', function() {
            buildAppointmentChart(this.value);
        });

        buildAppointmentChart(document.getElementById('yearSelect').value);

        // Gender chart
        const genderCtx = document.getElementById('genderChart').getContext('2d');
        new Chart(genderCtx, {
            type: 'pie',
            data: {
                labels: ['Male', 'Female', 'Other'],
                datasets: [{
                    data: [genderCounts.male, genderCounts.female, genderCounts.other],
                    backgroundColor: ['#007bff', '#e83e8c', '#6c757d']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
</body>

</html>