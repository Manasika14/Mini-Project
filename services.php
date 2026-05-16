<?php
require_once 'config/db.php';
$pageTitle='Services'; $basePath='';
$departments = $conn->query("SELECT * FROM departments ORDER BY id");
include 'includes/header.php'; include 'includes/navbar.php';
?>
<section class="hero" style="padding:60px 0">
  <div class="container text-center">
    <h1>Our <span class="grad">Services</span></h1>
    <p class="lead text-muted mt-2">Comprehensive medical specialties for every stage of life.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <?php while($d=$departments->fetch_assoc()): ?>
      <div class="col-md-6 col-lg-4">
        <div class="dept-card">
          <div class="icon-circle"><i class="bi <?= e($d['icon']) ?>"></i></div>
          <h5 class="fw-bold"><?= e($d['name']) ?></h5>
          <p class="text-muted"><?= e($d['description']) ?></p>
          <a href="appointment.php" class="btn btn-sm btn-outline-primary">Book Consultation</a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<section class="section bg-white">
  <div class="container">
    <h2 class="section-title text-center">Smart Hospital Features</h2>
    <p class="section-sub">Designed to make healthcare faster, safer and more transparent.</p>
    <div class="row g-4">
      <?php
      $smart=[
        ['bi-calendar-check','Digital Booking'],['bi-people-fill','Live Queue Status'],
        ['bi-bell','Appointment Reminders'],['bi-file-earmark-medical','Digital Prescriptions'],
        ['bi-graph-up','Health Analytics'],['bi-shield-lock','Secure Records'],
        ['bi-truck-front','Emergency Response'],['bi-credit-card','Online Billing'],
      ];
      foreach($smart as $s): ?>
        <div class="col-6 col-md-3">
          <div class="feature-card text-center">
            <div class="icon-circle mx-auto"><i class="bi <?= $s[0] ?>"></i></div>
            <strong><?= $s[1] ?></strong>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
