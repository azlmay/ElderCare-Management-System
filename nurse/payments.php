<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Appoinment.php';
require_once '../classes/Patient.php';
require_once '../classes/Doctor.php';
require_once '../classes/Nurse.php';
require_once '../classes/Payment.php';

use Classes\DbConnector;
use Classes\User;
use Classes\Appointment;
use Classes\Patient;
use Classes\Doctor;
use Classes\Nurse;
use Classes\Payment;

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'nurse') {
    if (isset($_GET['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
    header('Location: ../index.php');
    exit();
}

$con = DbConnector::getConnection();
$nurse_id = $_SESSION['id'];

// Handle AJAX request for payment data
if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    header('Content-Type: application/json');
    $filter = $_GET['filter'] ?? 'pending';

    if ($filter === 'all') {
        $stmt = $con->prepare("SELECT * FROM payments WHERE nurse_id = :nurse_id AND status = 'completed' ORDER BY payment_date DESC");
        $stmt->execute([':nurse_id' => $nurse_id]);
    } else {
        $stmt = $con->prepare("SELECT * FROM payments WHERE nurse_id = :nurse_id AND status = 'pending' ORDER BY payment_date DESC");
        $stmt->execute([':nurse_id' => $nurse_id]);
    }

    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'payments' => $payments]);
    exit();
}

// Initial page load: load pending payments by default
$payments = Payment::getPendingPaymentsByNurseId($con, $nurse_id);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'components/head.php'; ?>
    <style>
        .btn-group-top {
            float: right;
            margin-bottom: 15px;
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
                    <div class="page-header clearfix">
                        <h3 class="page-title float-start">
                            <span class="page-title-icon bg-gradient-primary text-white me-2">
                                <i class="mdi mdi-cash-multiple"></i>
                            </span> Payments
                        </h3>
                        <div class="btn-group btn-group-top" role="group" aria-label="Payment filters">
                            <button id="btnPending" class="btn btn-outline-primary active">View Pending Payments</button>
                            <button id="btnAll" class="btn btn-outline-secondary">Received Payments</button>
                        </div>
                    </div>

                    <div class="card shadow border-0 rounded-4">
                        <div class="card-body">
                            <h4 class="mb-4">Payments from your Patients</h4>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle" id="paymentsTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Payment ID</th>
                                            <th>Appointment ID</th>
                                            <th>Amount (Rs.)</th>
                                            <th>Status</th>
                                            <th>Created At At</th>
                                            <th>Paid At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($payments)): ?>
                                            <?php foreach ($payments as $i => $p): ?>
                                                <tr>
                                                    <td><?= $i + 1 ?></td>
                                                    <td><?= htmlspecialchars($p->getPaymentId()) ?></td>
                                                    <td><?= htmlspecialchars($p->getAppointmentId()) ?></td>
                                                    <td><?= is_numeric($p->getAmount()) ? number_format((float)$p->getAmount(), 2) : '0.00' ?></td>
                                                    <td>
                                                        <?php
                                                        $status = $p->getStatus();
                                                        $badge = 'badge-secondary';
                                                        if ($status === 'completed') $badge = 'badge-gradient-success';
                                                        elseif ($status === 'pending') $badge = 'badge-gradient-warning';
                                                        elseif ($status === 'failed') $badge = 'badge-gradient-danger';
                                                        ?>
                                                        <span class="badge <?= $badge ?>"><?= ucfirst($status) ?></span>
                                                    </td>
                                                    <td><?= $p->getPaymentDate() ? htmlspecialchars($p->getPaymentDate()) : '—' ?></td>
                                                    <td>
                                                        <?php
                                                        if ($p->getCreatedAt() === $p->getUpdatedAt()) {
                                                            echo '—';
                                                        } else {
                                                            echo htmlspecialchars($p->getUpdatedAt());
                                                        }
                                                        ?>
                                                    </td>

                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center">No payments found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div> <!-- content-wrapper -->
                <?php include 'components/footer.php'; ?>
            </div> <!-- main-panel -->
        </div> <!-- page-body-wrapper -->
    </div> <!-- container-scroller -->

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

        // Buttons and AJAX for filtering payments
        const btnPending = document.getElementById('btnPending');
        const btnAll = document.getElementById('btnAll');
        const paymentsTableBody = document.querySelector('#paymentsTable tbody');

        btnPending.addEventListener('click', () => {
            loadPayments('pending');
            setActiveButton(btnPending);
        });

        btnAll.addEventListener('click', () => {
            loadPayments('all');
            setActiveButton(btnAll);
        });

        function setActiveButton(activeBtn) {
            [btnPending, btnAll].forEach(btn => {
                if (btn === activeBtn) {
                    btn.classList.add('active');
                    btn.classList.remove('btn-outline-secondary');
                    btn.classList.add('btn-outline-primary');
                } else {
                    btn.classList.remove('active');
                    btn.classList.remove('btn-outline-primary');
                    btn.classList.add('btn-outline-secondary');
                }
            });
        }

        function loadPayments(filter) {
            fetch('?ajax=1&filter=' + filter)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderPaymentsTable(data.payments);
                    } else {
                        paymentsTableBody.innerHTML = '<tr><td colspan="6" class="text-center">No payments found.</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error loading payments:', error);
                    paymentsTableBody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Error loading payments.</td></tr>';
                });
        }

        function renderPaymentsTable(payments) {
            if (!payments.length) {
                paymentsTableBody.innerHTML = '<tr><td colspan="7" class="text-center">No payments found.</td></tr>';
                return;
            }

            let rows = '';
            payments.forEach((p, i) => {
                const status = p.status;
                let badgeClass = 'badge-secondary';
                if (status === 'completed') badgeClass = 'badge-gradient-success';
                else if (status === 'pending') badgeClass = 'badge-gradient-warning';
                else if (status === 'failed') badgeClass = 'badge-gradient-danger';

                // Show updated_at only if different from created_at; else show '—'
                const updatedAt = (p.created_at === p.updated_at) ? '—' : p.updated_at;

                rows += `
        <tr>
            <td>${i + 1}</td>
            <td>${p.payment_id}</td>
            <td>${p.appointment_id}</td>
            <td>${parseFloat(p.amount).toFixed(2)}</td>
            <td><span class="badge ${badgeClass}">${capitalize(status)}</span></td>
            <td>${p.created_at ? p.created_at : '—'}</td>
            <td>${updatedAt ? updatedAt : '—'}</td>
        </tr>`;
            });

            paymentsTableBody.innerHTML = rows;
        }


        function capitalize(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
    </script>
</body>

</html>