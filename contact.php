<?php
require_once 'config/db.php';
$pageTitle='Contact'; $basePath='';
$success=$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??''); $email=trim($_POST['email']??'');
  $msg=trim($_POST['message']??'');
  if($name && filter_var($email,FILTER_VALIDATE_EMAIL) && $msg){
    // In a real system we'd save to DB or email. For demo: show success.
    $success='Thank you! Our team will contact you within 24 hours.';
  } else { $error='Please fill all fields with valid data.'; }
}
include 'includes/header.php'; include 'includes/navbar.php';
?>
<section class="hero" style="padding:60px 0">
  <div class="container text-center">
    <h1>Get In <span class="grad">Touch</span></h1>
    <p class="lead text-muted mt-2">We're here to help, 24 hours a day.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="feature-card mb-3"><div class="icon-circle"><i class="bi bi-geo-alt"></i></div><h6 class="fw-bold mb-1">Address</h6><p class="text-muted mb-0">123 Health Avenue, Bangalore, India</p></div>
        <div class="feature-card mb-3"><div class="icon-circle"><i class="bi bi-telephone"></i></div><h6 class="fw-bold mb-1">Phone</h6><p class="text-muted mb-0">+91 98765 43210<br>Emergency: 108</p></div>
        <div class="feature-card"><div class="icon-circle"><i class="bi bi-envelope"></i></div><h6 class="fw-bold mb-1">Email</h6><p class="text-muted mb-0">care@snshospital.com</p></div>
      </div>
      <div class="col-lg-7">
        <div class="auth-card">
          <h4 class="fw-bold mb-3">Send us a message</h4>
          <?php if($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
          <?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
          <form method="post">
            <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Message</label><textarea name="message" rows="4" class="form-control" required></textarea></div>
            <button class="btn btn-primary"><i class="bi bi-send me-1"></i>Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
