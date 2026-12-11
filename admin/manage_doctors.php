<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Doctor.php';

use Classes\DbConnector;
use Classes\Doctor;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$allDoctors = Doctor::getAllDoctors($con);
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
                    <h2 class="mb-0"><i class="bi bi-person-lines-fill"></i> Manage Doctors</h2>
                    <a href="create_doctor.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Doctor</a>
                </div>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                        <th>Specialization</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($allDoctors)): ?>
                                        <?php foreach ($allDoctors as $index => $doctor): ?>
                                            <tr>
                                                <td><?php echo $index + 1; ?></td>
                                                <td><?php echo htmlspecialchars($doctor->getFirstName() . ' ' . $doctor->getLastName()); ?></td>
                                                <td><?php echo htmlspecialchars($doctor->getEmail()); ?></td>
                                                <td><?php echo htmlspecialchars($doctor->getAddress()); ?></td>
                                                <td><?php echo htmlspecialchars($doctor->getSpecialization()); ?></td>
                                                <td><?php echo htmlspecialchars($doctor->getContactNumber()); ?></td>
                                                <td>
                                                    <?php if ($doctor->getStatus() === "active"): ?>
                                                        <span class="badge bg-success">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="edit_doctor.php?id=<?php echo $doctor->getUserId(); ?>" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </a>
                                                    <a href="controllers/delete_doctor.php?id=<?php echo $doctor->getUserId(); ?>"
                                                        class="btn btn-sm btn-outline-danger btn-delete-doctor">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center">No doctors found.</td>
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