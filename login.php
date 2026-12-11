<?php include 'components/header.php'; ?>
<?php include 'components/navbar.php'; ?>

<section class="vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    <div class="row g-0">
                        <!-- Vector Image -->
                        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center bg-light">
                            <img src="assets/images/login/login.png" alt="Login Vector" class="img-fluid p-4" style="max-height: 400px;">
                        </div>
                        <!-- Login Form -->
                        <div class="col-md-6 p-5">
                            <h2 class="mb-4 text-center">Sign In to Your Account</h2>
                            <form action="controllers/authenticate.php" method="POST" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email address</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <button type="submit" class="btn btn-custom w-100">Login</button>
                            </form>
                            <p class="mt-3 text-center">Don't have an account? <a href="register.php">Register here</a></p>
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
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
            .forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()

    // SweetAlert for status messages
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    if (status) {
        let msg = '',
            icon = 'info';
        switch (status) {
            case '2':
                msg = 'You have successfully registered! Please login.';
                icon = 'success';
                break;
            case '3':
                msg = 'Invalid email or password!';
                icon = 'error';
                break;
            case '9':
                msg = 'Account not found!';
                icon = 'error';
                break;
            default:
                msg = '';
        }
        if (msg !== '') {
            Swal.fire({
                icon: icon,
                title: msg,
                confirmButtonColor: '#9358ac',
            });
        }
    }
</script>

<?php include 'components/footer.php'; ?>