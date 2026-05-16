<?php
require_once 'config/db.php';
$pageTitle='Doctors'; $basePath='';

$dept_id = isset($_GET['dept']) ? (int)$_GET['dept'] : 0;
$search = trim($_GET['q'] ?? '');

$sql = "SELECT d.*, dept.name AS dept FROM doctors d LEFT JOIN departments dept ON d.department_id=dept.id WHERE 1=1";
$params=[]; $types='';
if ($dept_id>0) { $sql.=" AND d.department_id=?"; $params[]=$dept_id; $types.='i'; }
if ($search!=='') { $sql.=" AND d.name LIKE ?"; $params[]='%'.$search.'%'; $types.='s'; }
$sql.=" ORDER BY d.name";

$stmt=$conn->prepare($sql);
if($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$res=$stmt->get_result();

$depts=$conn->query("SELECT * FROM departments ORDER BY name");
include 'includes/header.php'; include 'includes/navbar.php';
?>
<section class="hero" style="padding:60px 0">
  <div class="container text-center">
    <h1>Our <span class="grad">Doctors</span></h1>
    <p class="lead text-muted mt-2">Highly experienced specialists you can trust.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <form class="row g-3 mb-4" method="get">
      <div class="col-md-6">
        <input type="text" name="q" value="<?= e($search) ?>" class="form-control" placeholder="Search doctor by name...">
      </div>
      <div class="col-md-4">
        <select name="dept" class="form-select">
          <option value="0">All Departments</option>
          <?php while($d=$depts->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>" <?= $dept_id==$d['id']?'selected':'' ?>><?= e($d['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-search"></i> Search</button></div>
    </form>

    <div class="row g-4">
      <?php if($res->num_rows===0): ?>
        <div class="col-12"><div class="alert alert-info">No doctors found.</div></div>
      <?php endif; while($doc=$res->fetch_assoc()): ?>
      <div class="col-md-6 col-lg-4">
        <div class="doctor-card text-center">
          <img src="assets/images/<?= e($doc['image']) ?>" class="doctor-avatar" alt="<?= e($doc['name']) ?>">
          <h5 class="fw-bold mb-0"><?= e($doc['name']) ?></h5>
          <small class="text-primary"><?= e($doc['dept'] ?? 'General') ?></small>
          <p class="small text-muted mt-2"><?= e($doc['qualification']) ?></p>
          <div class="d-flex justify-content-center gap-3 small text-muted mb-2">
            <span><i class="bi bi-briefcase"></i> <?= (int)$doc['experience'] ?> yrs</span>
            <span><i class="bi bi-cash"></i> ₹<?= number_format((float)$doc['fee'],0) ?></span>
          </div>
          <p class="small text-muted mb-3"><?= e($doc['bio']) ?></p>
          <a href="appointment.php?doctor=<?= (int)$doc['id'] ?>" class="btn btn-sm btn-primary w-100">Book Appointment</a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
