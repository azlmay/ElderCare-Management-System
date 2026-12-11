<?php
session_start();

require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Doctor.php';
require_once '../classes/Nurse.php';
require_once '../classes/Patient.php';
require_once '../classes/Host.php';
require_once '../classes/Appoinment.php';
require_once '../classes/Notification.php';

use Classes\DbConnector;
use Classes\User;
use Classes\Doctor;
use Classes\Nurse;
use Classes\Patient;
use Classes\Host;
use Classes\Appointment;
use Classes\Notification;

$con = DbConnector::getConnection();
$hostId = $_SESSION['id'];

// Fetch data for this host
$patients = Patient::getPatientByHostId($con, $hostId);
$appointments = Appointment::getAppointmentsByHostId($con, $hostId);
$doctors = Doctor::getAllDoctors($con);
$nurses = Nurse::getAllNurses($con);
$notifications = Notification::getNotificationsByReceiverId($con, $hostId);

// Gender counts for this host's patients
$genderCounts = ['male' => 0, 'female' => 0, 'other' => 0];
foreach ($patients as $p) {
    $g = strtolower($p->getGender());
    if (isset($genderCounts[$g])) $genderCounts[$g]++;
    else $genderCounts['other']++;
}

// Build appointment data grouped by year -> month -> status
$appointmentDataByYear = [];

foreach ($appointments as $a) {
    $status = strtolower($a->getStatus());
    $date = new DateTime($a->getAppointmentDate());
    $year = $date->format('Y');
    $month = (int)$date->format('n'); // 1-12

    if (!isset($appointmentDataByYear[$year])) {
        $appointmentDataByYear[$year] = [];
    }
    if (!isset($appointmentDataByYear[$year][$month])) {
        $appointmentDataByYear[$year][$month] = ['completed' => 0, 'pending' => 0, 'cancelled' => 0];
    }

    if ($status === 'completed') {
        $appointmentDataByYear[$year][$month]['completed']++;
    } elseif ($status === 'pending') {
        $appointmentDataByYear[$year][$month]['pending']++;
    } elseif ($status === 'cancelled') {
        $appointmentDataByYear[$year][$month]['cancelled']++;
    }
}

// Fill missing months for each year with zero counts
foreach ($appointmentDataByYear as $year => &$months) {
    for ($m = 1; $m <= 12; $m++) {
        if (!isset($months[$m])) {
            $months[$m] = ['completed' => 0, 'pending' => 0, 'cancelled' => 0];
        }
    }
    // Sort months ascending for consistent JS order
    ksort($months);
}
unset($months);

// Prepare years array for dropdown
$years = array_keys($appointmentDataByYear);
sort($years);
$currentYear = date('Y');
if (!in_array($currentYear, $years)) {
    $years[] = $currentYear;
    sort($years);
}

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
                            </span> Host Dashboard
                        </h3>
                    </div>
                    <div class="row">
                        <!-- Overview Cards -->
                        <div class="col-md-3 stretch-card grid-margin">
                            <div class="card bg-gradient-info card-img-holder text-white">
                                <div class="card-body">
                                    <img src="../assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Patients <i class="mdi mdi-account-multiple mdi-24px float-right"></i></h4>
                                    <h2 class="mb-2"><?php echo is_array($patients) ? count($patients) : 0; ?></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 stretch-card grid-margin">
                            <div class="card bg-gradient-danger card-img-holder text-white">
                                <div class="card-body">
                                    <img src="../assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Doctors <i class="mdi mdi-stethoscope mdi-24px float-right"></i></h4>
                                    <h2 class="mb-2"><?php echo count($doctors); ?></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 stretch-card grid-margin">
                            <div class="card bg-gradient-success card-img-holder text-white">
                                <div class="card-body">
                                    <img src="../assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Nurses <i class="mdi mdi-nurse mdi-24px float-right"></i></h4>
                                    <h2 class="mb-2"><?php echo count($nurses); ?></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 stretch-card grid-margin">
                            <div class="card bg-gradient-primary card-img-holder text-white">
                                <div class="card-body">
                                    <img src="../assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Appointments <i class="mdi mdi-calendar-check mdi-24px float-right"></i></h4>
                                    <h2 class="mb-2"><?php echo count($appointments); ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Charts -->
                    <div class="row">
                        <div class="col-md-7 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h4 class="card-title mb-0">Appointments Status (Monthly)</h4>
                                        <select id="yearSelect" class="form-select w-auto">
                                            <?php foreach ($years as $y) {
                                                echo '<option value="' . $y . '"' . ($y == $currentYear ? ' selected' : '') . '>' . $y . '</option>';
                                            } ?>
                                        </select>
                                    </div>
                                    <canvas id="appointmentStatusBarChart"></canvas>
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
                    <!-- Recent Appointments Table -->
                    <div class="row">
                        <div class="col-12 grid-margin">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Recent Appointments</h4>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Patient Name</th>
                                                    <th>Doctor Name</th>
                                                    <th>Nurse Name</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach (array_slice($appointments, 0, 5) as $a):
                                                    $patient = Patient::getPatientById($con, $a->getPatientId());
                                                    $doctor = is_int($a->getDoctorId()) ? Doctor::getDoctorById($con, $a->getDoctorId()) : null;
                                                    $nurse = is_int($a->getNurseId()) ? Nurse::getNurseById($con, $a->getNurseId()) : null;
                                                ?>
                                                    <tr>
                                                        <td><?php echo $patient ? htmlspecialchars($patient->getFirstName() . ' ' . $patient->getLastName()) : '-'; ?></td>
                                                        <td><?php echo $doctor ? 'Dr. ' . htmlspecialchars($doctor->getFirstName() . ' ' . $doctor->getLastName()) : '-'; ?></td>
                                                        <td><?php echo $nurse ? htmlspecialchars($nurse->getFirstName() . ' ' . $nurse->getLastName()) : '-'; ?></td>
                                                        <td><?php echo htmlspecialchars($a->getAppointmentDate()); ?></td>
                                                        <td>
                                                            <?php $status = strtolower($a->getStatus()); ?>
                                                            <span class="badge badge-gradient-<?php
                                                                                                if ($status === 'confirmed' || $status === 'completed') echo 'success';
                                                                                                elseif ($status === 'pending') echo 'warning';
                                                                                                elseif ($status === 'cancelled') echo 'danger';
                                                                                                elseif ($status === 'rescheduled') echo 'info';
                                                                                                else echo 'secondary';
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
                    <!-- Recent Notifications Table -->
                    <div class="row">
                        <div class="col-12 grid-margin">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Recent Notifications</h4>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Sender</th>
                                                    <th>Receiver</th>
                                                    <th>Message</th>
                                                    <th>Time</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach (array_slice($notifications, 0, 5) as $n): ?>
                                                    <?php
                                                    $sender = User::getUserById($con, $n->getSenderId());
                                                    $receiver = User::getUserById($con, $n->getReceiverId());
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $sender ? htmlspecialchars($sender->getFirstName() . ' ' . $sender->getLastName()) : '-'; ?></td>
                                                        <td><?php echo $receiver ? htmlspecialchars($receiver->getFirstName() . ' ' . $receiver->getLastName()) : '-'; ?></td>
                                                        <td><?php echo htmlspecialchars($n->getMessage()); ?></td>
                                                        <td><?php echo htmlspecialchars(date('M d, Y H:i', strtotime($n->getDateSent()))); ?></td>
                                                        <td>
                                                            <?php if ($n->getIsRead() == 1): ?>
                                                                <span class="badge rounded-pill bg-success">Readed</span>
                                                            <?php else: ?>
                                                                <span class="badge rounded-pill bg-warning text-dark">Sent</span>
                                                            <?php endif; ?>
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
                </div>
                <?php include 'components/footer.php'; ?>
            </div>
        </div>
    </div>
    <?php include 'components/js_files.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const rawAppointmentData = <?php echo json_encode($appointmentDataByYear); ?>;
        const genderCounts = <?php echo json_encode($genderCounts); ?>;
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
        ];
        let appointmentStatusChart;

        function buildAppointmentChart(year) {
            const statuses = ['completed', 'pending', 'cancelled'];
            const colors = {
                completed: '#28a745', // green
                pending: '#ffc107', // yellow
                cancelled: '#dc3545', // red
            };

            const yearData = rawAppointmentData[year] || {};
            const datasets = statuses.map(status => ({
                label: status.charAt(0).toUpperCase() + status.slice(1),
                backgroundColor: colors[status],
                data: months.map((_, i) => yearData[i + 1]?.[status] || 0)
            }));

            if (appointmentStatusChart) appointmentStatusChart.destroy();
            const ctx = document.getElementById('appointmentStatusBarChart').getContext('2d');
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