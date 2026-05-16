<?php
require_once 'config/db.php';
$pageTitle='Register'; $basePath='';
$error=$success='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??''); $email=trim($_POST['email']??'');
  $phone=trim($_POST['phone']??''); $gender=$_POST['gender']??'Male';
  $dob=$_POST['dob']??null; $address=trim($_POST['address']??'');
  $emergency=trim($_POST['emergency']??''); $blood=trim($_POST['blood']??'');
  $password=$_POST['password']??''; $cpassword=$_POST['cpassword']??'';

  if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<6){
    $error='Please fill all required fields. Password must be at least 6 characters.';
  } elseif($password!==$cpassword){
    $error='Passwords do not match.';
  } else {
    $chk=$conn->prepare("SELECT id FROM patients WHERE email=?");
    $chk->bind_param('s',$email); $chk->execute();
    if($chk->get_result()->num_rows>0){
      $error='Email already registered. Please login.';
    } else {
      $hash=password_hash($password,PASSWORD_DEFAULT);
      $stmt=$conn->prepare("INSERT INTO patients(name,email,password,phone,gender,dob,address,emergency_contact,blood_group) VALUES(?,?,?,?,?,?,?,?,?)");
      $stmt->bind_param('sssssssss',$name,$email,$hash,$phone,$gender,$dob,$address,$emergency,$blood);
      if($stmt->execute()){
        $success='Registration successful! You can now login.';
      } else { $error='Something went wrong. Please try again.'; }
    }
  }
}
include 'includes/header.php'; include 'includes/navbar.php';
?>
<div class="auth-wrap">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="auth-card">
          <h3 class="fw-bold text-center mb-3">Patient Registration</h3>
          <?php if($error): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
          <?php if($success): ?><div class="alert alert-success small"><?= e($success) ?> <a href="login.php">Login now</a></div><?php endif; ?>
          <form method="post" class="row g-3">
            <div class="col-md-6"><label class="form-label">Full Name *</label><input name="name" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Gender</label>
              <select name="gender" class="form-select"><option>Male</option><option>Female</option><option>Other</option></select>
            </div>
            <div class="col-md-3"><label class="form-label">DOB</label><input type="date" name="dob" class="form-control"></div>
            <div class="col-md-8"><label class="form-label">Address</label><input name="address" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Blood Group</label><input name="blood" class="form-control" placeholder="O+"></div>
            <div class="col-md-6"><label class="form-label">Emergency Contact</label><input name="emergency" class="form-control"></div>
            <div class="col-md-6"></div>
            <div class="col-md-6"><label class="form-label">Password *</label><input type="password" name="password" class="form-control" required minlength="6"></div>
            <div class="col-md-6"><label class="form-label">Confirm Password *</label><input type="password" name="cpassword" class="form-control" required minlength="6"></div>
            <div class="col-12 d-grid"><button class="btn btn-primary">Create Account</button></div>
          </form>
          <p class="text-center small mt-3 mb-0">Already have an account? <a href="login.php">Login</a></p>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
