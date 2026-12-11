<?php
session_start();
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Patient.php';
require_once '../classes/Medication.php';

use Classes\DbConnector;
use Classes\Medication;
use Classes\Patient;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'doctor') {
    header('Location: ../index.php');
    exit();
}

$allPatients = Patient::getAppointedPatientsByDoctorId($con, $_SESSION['id']);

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

                                        <?php foreach ($allPatients as $index => $patient):
                                            $PatientId = $patient->getPatientId();
                                            $medications = Medication::getByPatientId($con, $PatientId);
                                        ?>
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
                                                                            'national_id' => $patient->getNationalId(),
                                                                            'medications' => array_map(function ($med) {
                                                                                return [
                                                                                    'name' => $med->getName(),
                                                                                    'dosage' => $med->getDosage(),
                                                                                    'instructions' => $med->getInstructions(),
                                                                                    'start_date' => $med->getStartDate(),
                                                                                    'end_date' => $med->getEndDate()
                                                                                ];
                                                                            }, $medications)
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

                    // Build medications table
                    let medsHtml = '';
                    if (data.medications && data.medications.length > 0) {
                        medsHtml = `
                <table class="table table-sm table-bordered mt-3">
                    <thead class="table-light">
                        <tr>
                            <th>Medication</th>
                            <th>Dosage</th>
                            <th>Instructions</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                        </tr>
                    </thead>
                    <tbody>
                `;

                        data.medications.forEach(med => {
                            medsHtml += `
                    <tr>
                        <td>${med.name}</td>
                        <td>${med.dosage}</td>
                        <td>${med.instructions || 'N/A'}</td>
                        <td>${med.start_date}</td>
                        <td>${med.end_date}</td>
                    </tr>
                    `;
                        });

                        medsHtml += `</tbody></table>`;
                    } else {
                        medsHtml = '<p class="mt-3">No medications prescribed for this appointment</p>';
                    }

                    Swal.fire({
                        title: data.name,
                        width: '85%',
                        html: `
                <div class="d-flex flex-column flex-lg-row" style="gap: 2rem;">
                    <div class="text-center">
                        <img src="${imageUrl}" alt="Patient Photo" 
                             class="img-thumbnail mb-3" style="width: 180px;">
                        <div class="patient-info text-start">
                            <p><strong>Age:</strong> ${data.age}</p>
                            <p><strong>DOB:</strong> ${data.dob}</p>
                            <p><strong>Gender:</strong> ${data.gender}</p>
                            <p><strong>Blood Group:</strong> ${data.blood_group || 'N/A'}</p>
                        </div>
                    </div>
                    
                    <div class="flex-grow-1">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Contact Info</h5>
                                <p><strong>Address:</strong> ${data.address}</p>
                                <p><strong>Phone:</strong> ${data.contact}</p>
                                <p><strong>Emergency Contact:</strong><br>
                                    ${data.emergency_name} (${data.emergency_contact})
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h5>Medical Info</h5>
                                <p><strong>Allergies:</strong> ${data.allergies || 'None'}</p>
                                <p><strong>Conditions:</strong> ${data.conditions || 'None'}</p>
                                <p><strong>Notes:</strong> ${data.notes || 'None'}</p>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h5>Insurance & ID</h5>
                            <p><strong>Provider:</strong> ${data.insurance_provider || 'N/A'}</p>
                            <p><strong>Policy #:</strong> ${data.insurance_number || 'N/A'}</p>
                            <p><strong>National ID:</strong> ${data.national_id || 'N/A'}</p>
                        </div>
                        
                        <div class="mt-4">
                            <h5>Current Medications</h5>
                            ${medsHtml}
                        </div>
                    </div>
                </div>
                `,
                        showCloseButton: true,
                        confirmButtonText: 'Close',
                        confirmButtonColor: '#9358ac',
                        customClass: {
                            popup: 'border-radius-20',
                            htmlContainer: 'text-start'
                        }
                    });
                });
            });
        });
    </script>

</body>

</html>