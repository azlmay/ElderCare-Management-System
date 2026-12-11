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

// Fetch patients for this host
$hostId = $_SESSION['id'];
$patients = Patient::getAllPatients($con);
$hostPatients = array_filter($patients, function ($p) use ($hostId) {
    return $p->getHostId() == $hostId;
});

// Fetch doctors and nurses
$doctor = Doctor::getDoctorById($con, $_GET['id'] ?? null);
$nurses = Nurse::getAllNurses($con);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'components/head.php'; ?>
    <title>Create Appointment</title>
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
                                <i class="mdi mdi-calendar-plus"></i>
                            </span> Create Appointment
                        </h3>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="appointments.php">Appointments</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Create</li>
                            </ul>
                        </nav>
                    </div>
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-body">
                            <?php if (!empty($success)): ?>
                                <script>
                                    Swal.fire('Success', '<?php echo $success; ?>', 'success');
                                </script>
                            <?php elseif (!empty($error)): ?>
                                <script>
                                    Swal.fire('Error', '<?php echo $error; ?>', 'error');
                                </script>
                            <?php endif; ?>
                            <form action="controllers/create_appointment_process.php" method="post" class="row g-3">
                                <div class="col-md-6">
                                    <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
                                    <select class="form-select" id="patient_id" name="patient_id" required>
                                        <option value="">Select Patient</option>
                                        <?php foreach ($hostPatients as $p): ?>
                                            <option value="<?php echo $p->getPatientId(); ?>"><?php echo htmlspecialchars($p->getFirstName() . ' ' . $p->getLastName()); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="doctor_name" class="form-label">Doctor <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="doctor_name" value="<?php echo htmlspecialchars($doctor->getFirstName() . ' ' . $doctor->getLastName()); ?>" readonly>
                                    <input type="hidden" name="doctor_id" value="<?php echo $doctor->getUserId(); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label for="nurse_id" class="form-label">Nurse</label>
                                    <select class="form-select" id="nurse_id" name="nurse_id">
                                        <option value="">Select Nurse (optional)</option>
                                        <?php foreach ($nurses as $n): ?>
                                            <option value="<?php echo $n->getUserId(); ?>"><?php echo htmlspecialchars($n->getFirstName() . ' ' . $n->getLastName()); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="date" name="date" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="time" class="form-label">Time <span class="text-danger">*</span></label>
                                    <input list="time-options" type="time" class="form-control" id="time" name="time" required>
                                    <datalist id="time-options">
                                        <?php
                                        $start = strtotime('08:00');
                                        $end = strtotime('18:00');
                                        for ($time = $start; $time <= $end; $time += 30 * 60): // every 30 minutes
                                            $formattedTime = date('H:i', $time);
                                        ?>
                                            <option value="<?php echo $formattedTime; ?>">
                                            <?php endfor; ?>
                                    </datalist>
                                </div>

                                <div class="col-md-12">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-gradient-primary px-4">Create Appointment</button>
                                    <a href="appointments.php" class="btn btn-secondary ms-2">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php include 'components/footer.php'; ?>
            </div>
        </div>
    </div>
    <?php include 'components/js_files.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>