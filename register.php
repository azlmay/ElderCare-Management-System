<?php include 'components/header.php'; ?>
<?php include 'components/navbar.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #f6e7f1 0%, #e5c8e5 40%, #b583c9 70%, #9358ac 90%, #782986 100%) !important;
    }

    .register-card {
        background: rgba(255, 255, 255, 0.95);
        border: none;
        box-shadow: 0 8px 32px 0 rgba(120, 41, 134, 0.15);
    }

    .btn-custom {
        background: linear-gradient(90deg, #b583c9 0%, #9358ac 100%);
        color: #fff;
        border: none;
    }

    .btn-custom:hover {
        background: linear-gradient(90deg, #9358ac 0%, #782986 100%);
        color: #fff;
    }

    .form-label {
        color: #782986;
        font-weight: 500;
    }

    .register-title {
        color: #782986;
        font-weight: 700;
    }

    .register-link a {
        color: #9358ac;
        text-decoration: underline;
    }

    .register-link a:hover {
        color: #782986;
    }
</style>



<section class="vh-100 d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-12">
                <div class="card register-card rounded-4 overflow-hidden w-100">
                    <div class="row g-0">
                        <!-- Vector Image -->
                        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #e5c8e5 0%, #b583c9 100%);">
                            <img src="assets/images/registration/registration.png" alt="Register Vector" class="img-fluid p-4" style="max-height:auto;">
                        </div>
                        <!-- Register Form -->
                        <div class="col-md-6 p-5">
                            <h2 class="mb-4 text-center register-title">Create Your Account</h2>
                            <form action="controllers/register_process.php" method="POST" class="needs-validation" novalidate>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="firstname" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="firstname" name="firstname" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="lastname" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="lastname" name="lastname" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="email" class="form-label">Email address</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required pattern="[0-9]{10,15}">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="dob" class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" id="dob" name="dob" required>
                                    </div>
                                    <div class="col-md-8">
                                        <label for="address" class="form-label">Address</label>
                                        <textarea class="form-control" id="address" name="address" rows="1" required></textarea>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="role" class="form-label">Register As</label>
                                        <select class="form-select" id="role" name="role" required>
                                            <option value="">Select Role</option>
                                            <option value="doctor">Doctor</option>
                                            <option value="nurse">Nurse</option>
                                            <option value="host">House Host</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- Doctor Unique Fields -->
                                <div id="doctor-fields" class="role-fields mt-2" style="display:none;">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label for="doctor_specialization" class="form-label">Specialization</label>
                                            <input type="text" class="form-control" id="doctor_specialization" name="doctor_specialization">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="doctor_license" class="form-label">License Number</label>
                                            <input type="text" class="form-control" id="doctor_license" name="doctor_license">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="doctor_experience" class="form-label">Years of Experience</label>
                                            <input type="number" min="0" class="form-control" id="doctor_experience" name="doctor_experience">
                                        </div>
                                    </div>
                                </div>
                                <!-- Nurse Unique Fields -->
                                <div id="nurse-fields" class="role-fields mt-2" style="display:none;">
                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <label for="nurse_license" class="form-label">License Number</label>
                                            <input type="text" class="form-control" id="nurse_license" name="nurse_license">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="nurse_experience" class="form-label">Years of Experience</label>
                                            <input type="number" min="0" class="form-control" id="nurse_experience" name="nurse_experience">
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3 mt-1">
                                    <div class="col-md-6">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="confirm_password" class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-custom w-100 mt-4">Register</button>
                            </form>
                            <p class="mt-3 text-center register-link">Already have an account? <a href="login.php">Login here</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function() {
        'use strict';
        // Bootstrap validation
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms)
            .forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });

        // Role-based dynamic fields
        var roleSelect = document.getElementById('role');
        var doctorFields = document.getElementById('doctor-fields');
        var nurseFields = document.getElementById('nurse-fields');

        function handleRoleChange() {
            var role = roleSelect.value;
            doctorFields.style.display = (role === 'doctor') ? 'block' : 'none';
            nurseFields.style.display = (role === 'nurse') ? 'block' : 'none';
        }

        roleSelect.addEventListener('change', handleRoleChange);
        // On page load, ensure correct fields are shown if form is repopulated
        handleRoleChange();

        // SweetAlert for status messages
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        if (status) {
            let msg = '',
                icon = 'info';
            switch (status) {
                case '1':
                    msg = 'You must fill all fields!';
                    icon = 'warning';
                    break;
                case '2':
                    msg = 'You have successfully registered!';
                    icon = 'success';
                    break;
                case '3':
                    msg = 'Password must be at least 8 characters!';
                    icon = 'warning';
                    break;
                case '4':
                    msg = 'Passwords do not match!';
                    icon = 'error';
                    break;
                case '5':
                    msg = 'Email already exists!';
                    icon = 'error';
                    break;
                case '6':
                    msg = 'Invalid phone number!';
                    icon = 'error';
                    break;
                case '7':
                    msg = 'Registration failed!';
                    icon = 'error';
                    break;
                default:
                    msg = 'Something went wrong!';
                    icon = 'error';
                    break;
            }
            Swal.fire({
                icon: icon,
                title: msg,
                confirmButtonColor: '#9358ac',
            });
        }
    })();
</script>

<?php include 'components/footer.php'; ?>