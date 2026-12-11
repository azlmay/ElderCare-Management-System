<?php include 'components/header.php'; ?>
<?php include 'components/navbar.php'; ?>

<!-- Hero Section -->
<section class="hero-section d-flex align-items-center" style="min-height: 70vh; background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                <h1 class="display-4 mb-4 fw-bold">Welcome to ElderCare Management System</h1>
                <p class="lead mb-4">Providing comprehensive care solutions for elderly with compassion and dedication</p>
                <a href="register.php" class="btn btn-lg btn-custom shadow">Get Started</a>
            </div>
            <div class="col-md-6 text-center">
                <img src="assets/images/carevec.png" alt="Elderly Care Vector" class="img-fluid" style="max-height: 550px;">
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Our Services</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <img src="assets/images/medicine.png" alt="Medical Care" class="mb-3" style="height: 80px;">
                        <h5 class="card-title">Medical Care</h5>
                        <p class="card-text">24/7 medical supervision and care by qualified healthcare professionals.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <img src="assets/images/emergency.png" alt="Assisted Living" class="mb-3" style="height: 80px;">
                        <h5 class="card-title">Emergency Support</h5>
                        <p class="card-text">House host can send an emergency message to both the doctor and nurse with one click.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <img src="assets/images/booking.png" alt="Wellness Programs" class="mb-3" style="height: 80px;">
                        <h5 class="card-title">Appointment Booking</h5>
                        <p class="card-text">Book a doctor visit or nurse visit easily through the system..</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Why Choose Us</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="text-center">
                    <i class="bi bi-people-fill fs-1 text-primary mb-3"></i>
                    <h4>Expert Staff</h4>
                    <p>Qualified and experienced healthcare professionals</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <i class="bi bi-shield-check fs-1 text-primary mb-3"></i>
                    <h4>Safe Environment</h4>
                    <p>Secure and monitored living spaces</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <i class="bi bi-clock-history fs-1 text-primary mb-3"></i>
                    <h4>24/7 Care</h4>
                    <p>Round-the-clock medical assistance</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <i class="bi bi-heart-fill fs-1 text-primary mb-3"></i>
                    <h4>Personalized Care</h4>
                    <p>Individual care plans for each resident</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'components/footer.php'; ?>