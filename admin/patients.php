<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Patient.php';

use Classes\DbConnector;
use Classes\Patient;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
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
                                        <th>Age</th>
                                        <th>DOB</th>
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
                                                <td><?php echo htmlspecialchars($patient->getAge()); ?></td>
                                                <td><?php echo htmlspecialchars($patient->getDob()); ?></td>
                                                <td><?php echo htmlspecialchars($patient->getAddress()); ?></td>
                                                <td><?php echo htmlspecialchars($patient->getContactNumber()); ?></td>
                                                <td><?php echo htmlspecialchars($patient->getGender()); ?></td>
                                                <td>
                                                    <a href="#"
                                                        class="btn btn-sm btn-outline-primary btn-view-patient"
                                                        data-patient='<?php echo json_encode([
                                                                            'photo' => $patient->getPhoto(),
                                                                            'name' => $patient->getFirstName() . ' ' . $patient->getLastName(),
                                                                            'age' => $patient->getAge(),
                                                                            'dob' => $patient->getDob(),
                                                                            'gender' => $patient->getGender(),
                                                                            'address' => $patient->getAddress(),
                                                                            'contact' => $patient->getContactNumber(),
                                                                            'blood_group' => $patient->getBloodGroup(),
                                                                            'allergies' => $patient->getAllergies(),
                                                                            'conditions' => $patient->getMedicalConditions(),
                                                                            'notes' => $patient->getMedicalNotes(),
                                                                            'emergency_name' => $patient->getEmergencyContactName(),
                                                                            'emergency_contact' => $patient->getEmergencyContactNumber(),
                                                                            'insurance_provider' => $patient->getInsuranceProvider(),
                                                                            'insurance_number' => $patient->getInsuranceNumber(),
                                                                            'national_id' => $patient->getNationalId()
                                                                        ]); ?>'>
                                                        <i class="bi bi-eye"></i> View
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
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.btn-view-patient').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    const data = JSON.parse(this.dataset.patient);

                    const imageUrl = data.photo ?
                        `../../uploads/patient_photos/${data.photo}` :
                        `../../uploads/patient_photos/default.png`;

                    Swal.fire({
                        title: data.name,
                        html: `
        <div class="text-start swal-scroll" style="max-height: 60vh; overflow-y: auto;">
            <img src="${imageUrl}" alt="Patient Photo" class="img-thumbnail mb-3" style="max-width: 150px;">
            <p><strong>Age:</strong> ${data.age}</p>
            <p><strong>DOB:</strong> ${data.dob}</p>
            <p><strong>Gender:</strong> ${data.gender}</p>
            <p><strong>Address:</strong> ${data.address}</p>
            <p><strong>Contact:</strong> ${data.contact}</p>
            <hr>
            <p><strong>Blood Group:</strong> ${data.blood_group || 'N/A'}</p>
            <p><strong>Allergies:</strong> ${data.allergies || 'None'}</p>
            <p><strong>Medical Conditions:</strong> ${data.conditions || 'None'}</p>
            <p><strong>Notes:</strong> ${data.notes || 'None'}</p>
            <hr>
            <p><strong>Emergency Contact:</strong> ${data.emergency_name} (${data.emergency_contact})</p>
            <p><strong>Insurance:</strong> ${data.insurance_provider || 'N/A'} - ${data.insurance_number || ''}</p>
            <p><strong>National ID:</strong> ${data.national_id || 'N/A'}</p>
        </div>
    `,
                        width: '75%',
                        showCloseButton: true,
                        confirmButtonText: 'Close',
                        confirmButtonColor: '#9358ac'
                    });

                });
            });
        });
    </script>

</body>

</html>