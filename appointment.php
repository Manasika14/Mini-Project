<?php
require_once 'config/db.php';
$pageTitle='Book Appointment'; $basePath='';

$preDoctor = isset($_GET['doctor']) ? (int)$_GET['doctor'] : 0;
$error='';

// If not logged in as patient, redirect to login
if(($_SESSION['role']??'')!=='patient' && $_SERVER['REQUEST_METHOD']!=='POST'){
  // Allow viewing the form, but require login on submit
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  if(($_SESSION['role']??'')!=='patient'){
    redirect('login.php');
  }
  $doctor_id=(int)($_POST['doctor_id']??0);
  $date=$_POST['date']??''; $time=$_POST['time']??'';
  $reason=trim($_POST['reason']??'');

  if($doctor_id && $date && $time){
    $stmt=$conn->prepare("INSERT INTO appointments(patient_id,doctor_id,appointment_date,appointment_time,reason,status) VALUES(?,?,?,?,?, 'Pending')");
    $pid=$_SESSION['user_id'];
    $stmt->bind_param('iisss',$pid,$doctor_id,$date,$time,$reason);
    if($stmt->execute()){
      $appt_id=$stmt->insert_id;
      // Create billing entry (pending)
      $feeRow=$conn->query("SELECT fee FROM doctors WHERE id=$doctor_id")->fetch_assoc();
      $fee=$feeRow['fee']??500;
      $b=$conn->prepare("INSERT INTO billing(patient_id,appointment_id,amount,status,description) VALUES(?,?,?,'Pending','Consultation fee')");
      $b->bind_param('iid',$pid,$appt_id,$fee);
      $b->execute();
      redirect('appointment-success.php?id='.$appt_id);
    } else { $error='Booking failed. Please try again.'; }
  } else { $error='Please fill all required fields.'; }
}

$doctors=$conn->query("SELECT d.*, dept.name AS dept FROM doctors d LEFT JOIN departments dept ON d.department_id=dept.id ORDER BY d.name");
include 'includes/header.php'; include 'includes/navbar.php';
?>
<section class="hero" style="padding:60px 0">
  <div class="container text-center">
    <h1>Book an <span class="grad">Appointment</span></h1>
    <p class="lead text-muted mt-2">Quick, simple and confirmed in seconds.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="auth-card">
          <?php if(($_SESSION['role']??'')!=='patient'): ?>
            <div class="alert alert-warning small">Please <a href="login.php">login</a> as a patient to confirm your booking.</div>
          <?php endif; ?>
          <?php if($error): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
          <form method="post" class="row g-3">
            <div class="col-md-12">
              <label class="form-label">Select Doctor *</label>
              <select name="doctor_id" class="form-select" required>
                <option value="">-- Choose a doctor --</option>
                <?php while($d=$doctors->fetch_assoc()): ?>
                  <option value="<?= $d['id'] ?>" <?= $preDoctor==$d['id']?'selected':'' ?>>
                    <?= e($d['name']) ?> — <?= e($d['dept']) ?> (₹<?= (int)$d['fee'] ?>)
                  </option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="col-md-6"><label class="form-label">Date *</label><input type="date" name="date" data-min-today class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Time *</label><input type="time" name="time" class="form-control" required></div>
            <div class="col-12"><label class="form-label">Reason for visit</label><textarea name="reason" rows="3" class="form-control" placeholder="Brief description of symptoms or reason"></textarea></div>
            <div class="col-12 d-grid"><button class="btn btn-primary btn-lg"><i class="bi bi-calendar2-check me-1"></i>Confirm Appointment</button></div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
