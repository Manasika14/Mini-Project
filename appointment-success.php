<?php
require_once 'config/db.php';
$pageTitle='Appointment Confirmed'; $basePath='';
$id=(int)($_GET['id']??0);
$stmt=$conn->prepare("SELECT a.*, d.name AS doctor_name, p.name AS patient_name, dept.name AS dept FROM appointments a JOIN doctors d ON a.doctor_id=d.id JOIN patients p ON a.patient_id=p.id LEFT JOIN departments dept ON d.department_id=dept.id WHERE a.id=?");
$stmt->bind_param('i',$id); $stmt->execute();
$a=$stmt->get_result()->fetch_assoc();
include 'includes/header.php'; include 'includes/navbar.php';
?>
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="auth-card text-center">
          <div class="icon-circle mx-auto" style="background:#dcfce7;color:#16a34a;font-size:1.8rem"><i class="bi bi-check-circle-fill"></i></div>
          <h3 class="fw-bold mt-2">Appointment Booked!</h3>
          <p class="text-muted">Your appointment request has been received. The doctor will confirm it shortly.</p>
          <?php if($a): ?>
          <div class="text-start mt-4 p-3 rounded" style="background:#f8fafc;border:1px dashed #cbd5e1">
            <div class="row g-2">
              <div class="col-6"><small class="text-muted">Appointment ID</small><div class="fw-bold">#APT<?= str_pad($a['id'],5,'0',STR_PAD_LEFT) ?></div></div>
              <div class="col-6"><small class="text-muted">Status</small><div><span class="badge-pill bg-warning-subtle text-warning"><?= e($a['status']) ?></span></div></div>
              <div class="col-6"><small class="text-muted">Patient</small><div><?= e($a['patient_name']) ?></div></div>
              <div class="col-6"><small class="text-muted">Doctor</small><div><?= e($a['doctor_name']) ?> (<?= e($a['dept']) ?>)</div></div>
              <div class="col-6"><small class="text-muted">Date</small><div><?= e($a['appointment_date']) ?></div></div>
              <div class="col-6"><small class="text-muted">Time</small><div><?= e($a['appointment_time']) ?></div></div>
            </div>
          </div>
          <?php endif; ?>
          <div class="d-flex gap-2 justify-content-center mt-4">
            <a href="patient/dashboard.php" class="btn btn-primary">Go to Dashboard</a>
            <a href="index.php" class="btn btn-outline-primary">Back to Home</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
