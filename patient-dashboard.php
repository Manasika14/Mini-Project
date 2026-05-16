<?php
// Convenience redirects to module dashboards
require_once 'config/db.php';
$role=$_SESSION['role']??'';
if($role==='doctor') redirect('doctor/dashboard.php');
if($role==='admin') redirect('admin/dashboard.php');
redirect('patient/dashboard.php');
