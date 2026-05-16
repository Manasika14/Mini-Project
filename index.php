<?php
require_once 'config/db.php';
$pageTitle = 'Home';
$basePath = '';

// Fetch departments and doctors for landing
$departments = $conn->query("SELECT * FROM departments ORDER BY id LIMIT 6");
$doctors = $conn->query("SELECT d.*, dept.name AS dept FROM doctors d LEFT JOIN departments dept ON d.department_id=dept.id ORDER BY d.id LIMIT 4");

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3"><i class="bi bi-stars me-1"></i>Smart Hospital Experience</span>
        <h1>Better Healthcare <br><span class="grad">Made Simple</span></h1>
        <p class="lead mt-3">SNS Hospital connects patients, doctors, and care teams in one digital platform. Book appointments, manage records and get faster, smarter care.</p>
        <div class="d-flex flex-wrap gap-2 mt-3">
          <a href="appointment.php" class="btn btn-primary btn-lg"><i class="bi bi-calendar2-plus me-2"></i>Book Appointment</a>
          <a href="doctors.php" class="btn btn-outline-primary btn-lg">Meet Our Doctors</a>
        </div>
        <div class="hero-stats">
          <div class="hero-stat"><div class="num">50+</div><div class="lbl">Specialist Doctors</div></div>
          <div class="hero-stat"><div class="num">15K+</div><div class="lbl">Happy Patients</div></div>
          <div class="hero-stat"><div class="num">24/7</div><div class="lbl">Emergency Care</div></div>
        </div>
      </div>
      <div class="col-lg-6">
        <img src="assets/images/hospital-banner.jpg" alt="Modern hospital reception" class="hero-img">
      </div>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="section">
  <div class="container">
    <h2 class="section-title text-center">Why Choose SNS Hospital</h2>
    <p class="section-sub">Everything you need for modern, connected, patient-first healthcare.</p>
    <div class="row g-4">
      <?php
      $features = [
        ['bi-calendar-check','Digital Appointments','Book in seconds, get instant confirmations and reminders.'],
        ['bi-people','Top Specialists','Highly qualified doctors across every major medical department.'],
        ['bi-clipboard2-pulse','Smart Records','All your prescriptions, reports and history in one place.'],
        ['bi-headset','24/7 Support','Round-the-clock emergency response and care coordination.'],
        ['bi-shield-check','Trusted & Secure','Your medical data is encrypted and stored safely.'],
        ['bi-cash-coin','Transparent Billing','Clear pricing with no hidden charges, ever.'],
      ];
      foreach ($features as $f): ?>
        <div class="col-md-6 col-lg-4">
          <div class="feature-card">
            <div class="icon-circle"><i class="bi <?= $f[0] ?>"></i></div>
            <h5 class="fw-bold"><?= $f[1] ?></h5>
            <p class="text-muted mb-0"><?= $f[2] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- DEPARTMENTS -->
<section class="section bg-white">
  <div class="container">
    <h2 class="section-title text-center">Our Departments</h2>
    <p class="section-sub">Comprehensive specialist care under one roof.</p>
    <div class="row g-4">
      <?php while ($dept = $departments->fetch_assoc()): ?>
        <div class="col-md-6 col-lg-4">
          <div class="dept-card text-center">
            <div class="icon-circle mx-auto"><i class="bi <?= e($dept['icon']) ?>"></i></div>
            <h5 class="fw-bold"><?= e($dept['name']) ?></h5>
            <p class="text-muted small mb-0"><?= e($dept['description']) ?></p>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- DOCTORS -->
<section class="section">
  <div class="container">
    <h2 class="section-title text-center">Meet Our Doctors</h2>
    <p class="section-sub">Experienced and compassionate specialists ready to help you.</p>
    <div class="row g-4">
      <?php while ($doc = $doctors->fetch_assoc()): ?>
        <div class="col-md-6 col-lg-3">
          <div class="doctor-card text-center">
            <img src="assets/images/<?= e($doc['image']) ?>" class="doctor-avatar" alt="<?= e($doc['name']) ?>">
            <h6 class="fw-bold mb-0"><?= e($doc['name']) ?></h6>
            <small class="text-primary"><?= e($doc['dept'] ?? 'General') ?></small>
            <p class="small text-muted mt-2 mb-2"><?= e($doc['qualification']) ?></p>
            <p class="small mb-2"><i class="bi bi-briefcase"></i> <?= (int)$doc['experience'] ?> yrs experience</p>
            <a href="appointment.php?doctor=<?= (int)$doc['id'] ?>" class="btn btn-sm btn-outline-primary w-100">Book Now</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
    <div class="text-center mt-4"><a href="doctors.php" class="btn btn-primary">View All Doctors</a></div>
  </div>
</section>

<!-- HEALTH TIPS -->
<section class="section bg-white">
  <div class="container">
    <h2 class="section-title text-center">Daily Health Tips</h2>
    <p class="section-sub">Small habits that make a big difference.</p>
    <div class="row g-4">
      <?php
      $tips = [
        ['bi-droplet-half','Stay Hydrated','Drink at least 8 glasses of water every day for better metabolism.'],
        ['bi-heart-pulse','Move Daily','30 minutes of brisk walking keeps your heart strong.'],
        ['bi-moon-stars','Sleep Well','Aim for 7-8 hours of quality sleep for full body recovery.'],
      ];
      foreach ($tips as $t): ?>
        <div class="col-md-4">
          <div class="tip-card">
            <div class="icon-circle"><i class="bi <?= $t[0] ?>"></i></div>
            <h5 class="fw-bold"><?= $t[1] ?></h5>
            <p class="text-muted mb-0"><?= $t[2] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section">
  <div class="container">
    <h2 class="section-title text-center">What Patients Say</h2>
    <p class="section-sub">Real stories from real people we've cared for.</p>
    <div class="row g-4">
      <?php
      $tests = [
        ['Priya S.','The booking was so easy and the doctor was excellent. The staff was warm and caring throughout.'],
        ['Rahul M.','Got my reports digitally within hours. Truly a smart hospital experience.'],
        ['Anjali K.','Emergency response was lightning fast. Forever grateful to the SNS team.'],
      ];
      foreach ($tests as $t): ?>
        <div class="col-md-4">
          <div class="testimonial-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <span class="t-avatar"><?= strtoupper($t[0][0]) ?></span>
              <div>
                <strong><?= e($t[0]) ?></strong>
                <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              </div>
            </div>
            <p class="text-muted mb-0">"<?= e($t[1]) ?>"</p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="cta-band text-center">
      <h2 class="mb-2">Ready to experience smart healthcare?</h2>
      <p class="mb-4 opacity-75">Book your appointment today and join 15,000+ happy patients.</p>
      <a href="appointment.php" class="btn btn-light btn-lg fw-semibold"><i class="bi bi-calendar2-plus me-2"></i>Book Appointment Now</a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
