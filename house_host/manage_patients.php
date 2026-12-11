<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Patient.php';

use Classes\DbConnector;
use Classes\Patient;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header('Location: ../index.php');
    exit();
}

$allPatients = Patient::getAllPatients($con);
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

            <main class="col-md-10 ms-sm-auto px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0"><i class="bi bi-person-lines-fill"></i> Manage Patients</h2>
                    <a href="create_patient.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Patient</a>
                </div>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Address</th>
                                        <th>Phone</th>
                                        <th>Gender</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($allPatients)): ?>
                                        <?php foreach ($allPatients as $index => $patient): ?>
                                            <tr>
                                                <td><?php echo $index + 1; ?></td>
                                                <td>
                                                    <?php if ($patient->getPhoto()): ?>
                                                        <img src="../../uploads/patient_photos/<?php echo $patient->getPhoto(); ?>" alt="Patient Photo" class="img-fluid" style="max-width: 100px;">
                                                    <?php else: ?>
                                                        <img src="../../uploads/patient_photos/default.png" alt="Default Photo" class="img-fluid" style="max-width: 100px;">
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($patient->getFirstName() . ' ' . $patient->getLastName()); ?></td>
                                                <td><?php echo htmlspecialchars($patient->getAddress()); ?></td>
                                                <td><?php echo htmlspecialchars($patient->getContactNumber()); ?></td>
                                                <td><?php echo htmlspecialchars($patient->getGender()); ?></td>

                                                <td>
                                                    <a href="edit_patient.php?id=<?php echo $patient->getPatientId(); ?>" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </a>
                                                    <a href="controllers/delete_patient.php?id=<?php echo $patient->getPatientId(); ?>"
                                                        class="btn btn-sm btn-outline-danger btn-delete-doctor">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center">No Patients found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php include '../components/footer.php'; ?>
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

        document.addEventListener('DOMContentLoaded', () => {
            const deleteButtons = document.querySelectorAll('.btn-delete-doctor');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    const href = this.getAttribute('href');

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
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