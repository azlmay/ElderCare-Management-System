<?php include 'components/header.php'; ?>
<?php include 'components/navbar.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #f6e7f1 0%, #e5c8e5 40%, #b583c9 70%, #9358ac 90%, #782986 100%) !important;
    }

    .about-hero {
        background: linear-gradient(135deg, #f6e7f1 0%, #e5c8e5 40%, #b583c9 100%);
    }

    .about-title {
        color: #782986;
        font-weight: 700;
    }

    .section-title {
        color: #9358ac;
        font-weight: 700;
    }

    .card {
        border: none;
        box-shadow: 0 8px 32px 0 rgba(120, 41, 134, 0.10);
    }

    .card-title {
        color: #782986;
        font-weight: 600;
    }

    .text-primary {
        color: #9358ac !important;
    }
</style>

<!-- About Hero Section -->
<section class="hero-section about-hero d-flex align-items-center" style="min-height: 50vh;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                <h1 class="display-4 mb-4 fw-bold about-title">About Us</h1>
                <p class="lead">Learn more about our commitment to elderly care excellence</p>
            </div>
            <div class="col-md-6 text-center">
                <img src="assets/images/about.png" alt="About Vector" class="img-fluid" style="max-height: 250px;">
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <h2 class="section-title">Our Mission</h2>
                <p>At ElderCare Management System, our mission is to provide exceptional care and support to elderly individuals, ensuring their comfort, dignity, and well-being in a safe and nurturing environment.</p>
                <p>We strive to create a home-like atmosphere where residents can maintain their independence while receiving the necessary medical care and assistance they need.</p>
            </div>
            <div class="col-lg-6 mb-4">
                <h2 class="section-title">Our Vision</h2>
                <p>We envision being the leading provider of elderly care services, recognized for our excellence in healthcare, compassionate staff, and innovative approaches to senior living and wellness.</p>
                <p>Our goal is to set new standards in elderly care by combining professional medical services with a warm, community-oriented environment.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-5" style="background: #f6e7f1;">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold section-title">Our Leadership Team</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <img src="assets/images/doc.png" alt="Medical Director" class="mb-3" style="height: 70px;">
                        <h5 class="card-title">Dr. John Smith</h5>
                        <p class="card-text text-muted">Medical Director</p>
                        <p class="card-text">Over 20 years of experience in geriatric care</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <img src="assets/images/nurse.png" alt="Head of Nursing" class="mb-3" style="height: 70px;">
                        <h5 class="card-title">Sarah Johnson</h5>
                        <p class="card-text text-muted">Head of Nursing</p>
                        <p class="card-text">Specialized in elderly care management</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <img src="assets/images/caregiver.png" alt="Facility Manager" class="mb-3" style="height: 70px;">
                        <h5 class="card-title">Michael Brown</h5>
                        <p class="card-text text-muted">Facility Manager</p>
                        <p class="card-text">Expert in healthcare facility management</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <h2 class="display-4 text-primary">15+</h2>
                <p class="text-muted">Years of Service</p>
            </div>
            <div class="col-md-3 mb-4">
                <h2 class="display-4 text-primary">100+</h2>
                <p class="text-muted">Professional Staff</p>
            </div>
            <div class="col-md-3 mb-4">
                <h2 class="display-4 text-primary">500+</h2>
                <p class="text-muted">Happy Residents</p>
            </div>
            <div class="col-md-3 mb-4">
                <h2 class="display-4 text-primary">24/7</h2>
                <p class="text-muted">Care Available</p>
            </div>
        </div>
    </div>
</section>

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'components/footer.php'; ?>