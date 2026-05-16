<?php
require_once 'config/db.php';
$pageTitle='About'; $basePath='';
include 'includes/header.php'; include 'includes/navbar.php';
?>
<section class="hero" style="padding:60px 0">
  <div class="container text-center">
    <h1>About <span class="grad">SNS Hospital</span></h1>
    <p class="lead text-muted mt-2">Built on trust, technology, and total patient care.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <img src="assets/images/patient-care.jpg" class="img-fluid rounded-4 shadow-sm" alt="Patient care">
      </div>
      <div class="col-lg-6">
        <h2 class="section-title">A modern hospital with a human heart</h2>
        <p class="text-muted">SNS Hospital is a multi-specialty healthcare center committed to delivering compassionate, technology-driven care. Our smart hospital experience platform connects every patient touchpoint - from booking to billing - in one seamless system.</p>
        <ul class="list-unstyled mt-3">
          <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Multi-specialty care across 6+ departments</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>NABH-aligned quality protocols</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>24/7 emergency and ICU services</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Digital records, prescriptions and reports</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section bg-white">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-md-4"><div class="feature-card"><div class="icon-circle mx-auto"><i class="bi bi-bullseye"></i></div><h5 class="fw-bold">Our Mission</h5><p class="text-muted mb-0">Make quality healthcare accessible, transparent and patient-friendly.</p></div></div>
      <div class="col-md-4"><div class="feature-card"><div class="icon-circle mx-auto"><i class="bi bi-eye"></i></div><h5 class="fw-bold">Our Vision</h5><p class="text-muted mb-0">To be the most trusted smart hospital experience in the region.</p></div></div>
      <div class="col-md-4"><div class="feature-card"><div class="icon-circle mx-auto"><i class="bi bi-award"></i></div><h5 class="fw-bold">Our Values</h5><p class="text-muted mb-0">Empathy, excellence, integrity and innovation in every interaction.</p></div></div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
