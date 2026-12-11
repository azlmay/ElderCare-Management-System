<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Patient.php';
require_once '../classes/Appoinment.php';
require_once '../classes/Medication.php';
require_once '../classes/Payment.php';

use Classes\DbConnector;
use Classes\Patient;
use Classes\Appointment;
use Classes\Medication;
use Classes\Payment;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'doctor') {
    header('Location: ../index.php');
    exit();
}
$doctorId = $_SESSION['id'];

// Fetch data for this doctor
$patients = Patient::getAppointedPatientsByDoctorId($con, $doctorId);
$appointments = Appointment::getAppointmentsByDoctorId($con, $doctorId);
$medications = Medication::getByDoctorId($con, $doctorId);
$payments = Payment::getPaymentsByDoctorId($con, $doctorId, 'completed'); // only completed payments

// Gender counts
$genderCounts = ['male' => 0, 'female' => 0, 'other' => 0];
foreach ($patients as $p) {
    $g = strtolower($p->getGender());
    if (isset($genderCounts[$g])) $genderCounts[$g]++;
    else $genderCounts['other']++;
}

// Appointments by status/month/year for chart
$monthlyStatus = [];
foreach ($appointments as $a) {
    $date = strtotime($a->getAppointmentDate());
    $year = date('Y', $date);
    $month = (int)date('n', $date);
    $status = strtolower($a->getStatus());
    if (!isset($monthlyStatus[$year])) {
        $monthlyStatus[$year] = array_fill(1, 12, ['completed' => 0, 'pending' => 0, 'cancelled' => 0]);
    }
    if (!isset($monthlyStatus[$year][$month][$status])) {
        $monthlyStatus[$year][$month][$status] = 0;
    }
    if (in_array($status, ['completed', 'pending', 'cancelled'])) {
        $monthlyStatus[$year][$month][$status]++;
    }
}
$years = array_keys($monthlyStatus);
rsort($years);
$currentYear = date('Y');

// Prepare real monthly payments aggregation for line chart
$monthlyPayments = [];
foreach ($years as $year) {
    $monthlyPayments[$year] = array_fill(1, 12, 0.0);
}
foreach ($payments as $payment) {
    $payDate = strtotime($payment->getPaymentDate());
    $year = date('Y', $payDate);
    $month = (int)date('n', $payDate);
    if (isset($monthlyPayments[$year][$month])) {
        $monthlyPayments[$year][$month] += floatval($payment->getAmount());
    }
}

// Today's appointments count
$today = date('Y-m-d');
$todaysAppointments = array_filter($appointments, function ($a) use ($today) {
    return strpos($a->getAppointmentDate(), $today) === 0;
});
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'components/head.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        #genderChartContainer {
            height: 250px;
        }

        #paymentsChartContainer {
            height: 250px;
        }

        .right-card-content {
            display: flex;
            flex-direction: column;
            height: 510px;
            gap: 15px;
        }

        .chart-section {
            flex: 1;
            padding: 10px 15px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 0 8px rgb(0 0 0 / 0.1);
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
                                <i class="mdi mdi-home"></i>
                            </span> Doctor Dashboard
                        </h3>
                    </div>
                    <div class="row">
                        <!-- Overview Cards -->
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-info card-img-holder text-white">
                                <div class="card-body">
                                    <img src="../assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">My Patients <i class="mdi mdi-account-multiple mdi-24px float-right"></i></h4>
                                    <h2 class="mb-2"><?php echo count($patients); ?></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-success card-img-holder text-white">
                                <div class="card-body">
                                    <img src="../assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Today's Appointments <i class="mdi mdi-calendar-check mdi-24px float-right"></i></h4>
                                    <h2 class="mb-2"><?php echo count($todaysAppointments); ?></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-primary card-img-holder text-white">
                                <div class="card-body">
                                    <img src="../assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Medications Prescribed <i class="mdi mdi-pill mdi-24px float-right"></i></h4>
                                    <h2 class="mb-2"><?php echo count($medications); ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts -->
                    <div class="row">
                        <!-- Left: Appointment Bar Chart -->
                        <div class="col-md-7 grid-margin stretch-card">
                            <div class="card" style="height:510px;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h4 class="card-title mb-0">Appointments Status (Monthly)</h4>
                                        <select id="yearSelect" class="form-select w-auto">
                                            <?php foreach ($years as $y) {
                                                echo '<option value="' . $y . '"' . ($y == $currentYear ? ' selected' : '') . '>' . $y . '</option>';
                                            } ?>
                                        </select>
                                    </div>
                                    <canvas id="appointmentStatusBarChart" style="height:400px;"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Gender Pie & Payment Line Chart stacked -->
                        <div class="col-md-5 grid-margin stretch-card">
                            <div class="card right-card-content">
                                <div class="chart-section">
                                    <h4 class="card-title mb-3">Patient Gender Distribution</h4>
                                    <canvas id="genderChart" style="max-height: 200px;"></canvas>
                                </div>
                                <div class="chart-section">
                                    <h4 class="card-title mb-3">Monthly Received Payment</h4>
                                    <canvas id="paymentsChart" style="max-height: 200px;"></canvas>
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
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach (array_slice($appointments, 0, 5) as $a):
                                                    $patient = Patient::getPatientById($con, $a->getPatientId());
                                                ?>
                                                    <tr>
                                                        <td><?php echo $patient ? htmlspecialchars($patient->getFirstName() . ' ' . $patient->getLastName()) : '-'; ?></td>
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

                    <!-- Recent Medications Table -->
                    <div class="row">
                        <div class="col-12 grid-margin">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Recent Medications</h4>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Patient Name</th>
                                                    <th>Medication</th>
                                                    <th>Dosage</th>
                                                    <th>Instructions</th>
                                                    <th>Start Date</th>
                                                    <th>End Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach (array_slice($medications, 0, 5) as $m):
                                                    $patient = Patient::getPatientById($con, $m->getPatientId());
                                                ?>
                                                    <tr>
                                                        <td><?php echo $patient ? htmlspecialchars($patient->getFirstName() . ' ' . $patient->getLastName()) : '-'; ?></td>
                                                        <td><?php echo htmlspecialchars($m->getName()); ?></td>
                                                        <td><?php echo htmlspecialchars($m->getDosage()); ?></td>
                                                        <td><?php echo htmlspecialchars($m->getInstructions()); ?></td>
                                                        <td><?php echo htmlspecialchars($m->getStartDate()); ?></td>
                                                        <td><?php echo htmlspecialchars($m->getEndDate()); ?></td>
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
        // Appointment status bar chart data
        const rawAppointmentData = <?php echo json_encode($monthlyStatus); ?>;
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
        ];
        let appointmentStatusChart;

        function buildAppointmentChart(year) {
            const statuses = ['completed', 'pending', 'cancelled'];
            const colors = {
                completed: '#28a745',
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
            buildPaymentsChart(this.value);
        });

        buildAppointmentChart(document.getElementById('yearSelect').value);

        // Gender Pie Chart
        const genderCounts = <?php echo json_encode($genderCounts); ?>;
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

        // Monthly Received Payment Line Chart with real data
        const rawPaymentsData = <?php echo json_encode($monthlyPayments); ?>;
        let paymentsChart;

        function buildPaymentsChart(year) {
            const paymentsData = rawPaymentsData[year] || {};
            const dataPoints = months.map((_, i) => paymentsData[i + 1] || 0);

            if (paymentsChart) paymentsChart.destroy();
            const ctx = document.getElementById('paymentsChart').getContext('2d');
            paymentsChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Received Payment',
                        data: dataPoints,
                        borderColor: '#007bff',
                        backgroundColor: 'rgba(0, 123, 255, 0.3)',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        title: {
                            display: true,
                            text: 'Monthly Received Payment in ' + year
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 50
                            }
                        }
                    }
                }
            });
        }

        buildPaymentsChart(document.getElementById('yearSelect').value);
    </script>
</body>

</html>