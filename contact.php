<?php include 'components/header.php'; ?>
<?php include 'components/navbar.php'; ?>

<!-- Contact Hero Section -->
<section class="hero-section d-flex align-items-center" style="min-height: 50vh; background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                <h1 class="display-4 mb-4 fw-bold">Contact Us</h1>
                <p class="lead">We're here to answer any questions you may have</p>
            </div>
            <div class="col-md-6 text-center">
                <img src="assets/images/contact.png" alt="Contact Vector" class="img-fluid" style="max-height: 300px;">
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <h2>Get in Touch</h2>
                <p class="mb-4">Fill out the form below and we'll get back to you as soon as possible.</p>

                <form action="#" method="POST" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-custom">Send Message</button>
                </form>
            </div>

            <div class="col-lg-6 mb-4">
                <h2>Contact Information</h2>
                <p class="mb-4">You can also reach us using the following contact information:</p>

                <div class="d-flex mb-4">
                    <i class="bi bi-geo-alt-fill text-primary fs-4 me-3"></i>
                    <div>
                        <h5>Address</h5>
                        <p>123 Care Street, Medical City<br>State, Country, ZIP</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <i class="bi bi-telephone-fill text-primary fs-4 me-3"></i>
                    <div>
                        <h5>Phone</h5>
                        <p>Main: +1 234 567 8900<br>Emergency: +1 234 567 8911</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <i class="bi bi-envelope-fill text-primary fs-4 me-3"></i>
                    <div>
                        <h5>Email</h5>
                        <p>info@eldercare.com<br>support@eldercare.com</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <i class="bi bi-clock-fill text-primary fs-4 me-3"></i>
                    <div>
                        <h5>Hours of Operation</h5>
                        <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 1:00 PM<br>Sunday: Closed</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">Our Location</h2>
        <div class="ratio ratio-16x9">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.137279271816!2d81.04652937506702!3d6.993108017527933!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae4626c3f29e4f1%3A0x9dcd243c10fd7087!2sFamily%20Care%20Medical%20Center!5e0!3m2!1sen!2slk!4v1754192924400!5m2!1sen!2slk" width="600" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>


        </div>
    </div>
</section>

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Form Validation Script -->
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
</script>

<?php include 'components/footer.php'; ?>