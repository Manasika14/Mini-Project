<?php
require_once 'config/db.php';
$pageTitle='Login'; $basePath='';
$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=trim($_POST['email']??'');
  $password=$_POST['password']??'';
  $role=$_POST['role']??'patient';

  $table = $role==='doctor' ? 'doctors' : 'patients';
  $stmt=$conn->prepare("SELECT id,name,password FROM $table WHERE email=? LIMIT 1");
  $stmt->bind_param('s',$email);
  $stmt->execute();
  $res=$stmt->get_result()->fetch_assoc();

  if($res && password_verify($password,$res['password'])){
    $_SESSION['user_id']=$res['id'];
    $_SESSION['user_name']=$res['name'];
    $_SESSION['role']=$role;
    redirect($role==='doctor' ? 'doctor/dashboard.php' : 'patient/dashboard.php');
  } else {
    $error='Invalid email or password.';
  }
}
include 'includes/header.php'; include 'includes/navbar.php';
?>
<div class="auth-wrap">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-7 col-lg-5">
        <div class="auth-card">
          <div class="text-center mb-3">
            <span class="brand-logo" style="width:48px;height:48px;font-size:1.4rem"><i class="bi bi-heart-pulse-fill"></i></span>
            <h3 class="fw-bold mt-2 mb-0">Welcome Back</h3>
            <p class="text-muted small">Login to your SNS Hospital account</p>
          </div>
          <?php if($error): ?><div class="alert alert-danger py-2 small"><?= e($error) ?></div><?php endif; ?>
          <form method="post">
            <div class="mb-3"><label class="form-label">Login as</label>
              <select name="role" class="form-select">
                <option value="patient">Patient</option>
                <option value="doctor">Doctor</option>
              </select>
            </div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
            <button class="btn btn-primary w-100">Login</button>
          </form>
          <hr>
          <p class="text-center small mb-1">New patient? <a href="register.php">Create an account</a></p>
          <p class="text-center small mb-0"><a href="admin/login.php" class="text-muted">Admin Login</a></p>
          <div class="alert alert-info small mt-3 mb-0">
            <strong>Demo logins:</strong><br>
            Patient: patient@sns.com / patient123<br>
            Doctor: ramesh@sns.com / doctor123
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
