<?php
require_once 'auth.php';
require_once 'config.php';
if (!empty($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$errors=[]; $success='';
$name=$studentId=$email=$phone=$department=$semester='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name=trim($_POST['fullName'] ?? ''); $studentId=trim($_POST['studentId'] ?? '');
  $email=strtolower(trim($_POST['email'] ?? '')); $phone=trim($_POST['phone'] ?? '');
  $department=trim($_POST['department'] ?? ''); $semester=trim($_POST['semester'] ?? '');
  $password=$_POST['password'] ?? ''; $confirm=$_POST['confirmPassword'] ?? '';
  if ($name==='') $errors[]='Full name is required.';
  if ($studentId==='') $errors[]='Student ID is required.';
  if (!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Enter a valid email address.';
  if ($phone==='') $errors[]='Phone number is required.';
  if ($department==='' || $semester==='') $errors[]='Select department and semester.';
  if (strlen($password)<6) $errors[]='Password must contain at least 6 characters.';
  if ($password!==$confirm) $errors[]='Passwords do not match.';
  if (empty($_POST['terms'])) $errors[]='Please confirm that the information is correct.';
  if (!$errors) {
    $stmt=$conn->prepare('SELECT id FROM users WHERE email=? OR student_id=? LIMIT 1');
    $stmt->bind_param('ss',$email,$studentId); $stmt->execute();
    if ($stmt->get_result()->num_rows) $errors[]='This email or student ID is already registered.';
    $stmt->close();
  }
  if (!$errors) {
    $hash=password_hash($password,PASSWORD_DEFAULT);
    $stmt=$conn->prepare('INSERT INTO users (full_name,student_id,email,phone,department,semester,password_hash) VALUES (?,?,?,?,?,?,?)');
    $stmt->bind_param('sssssss',$name,$studentId,$email,$phone,$department,$semester,$hash); $stmt->execute(); $stmt->close();
    header('Location: login.php?registered=1'); exit;
  }
}
$remembered=$_COOKIE['remember_user'] ?? '';
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>EduManage | Registration</title><link rel="stylesheet" href="css/style.css"></head><body>
<header class="site-header"><a class="brand" href="index.html"><span class="brand-mark">E</span> EduManage</a><button class="menu-toggle" aria-label="Toggle navigation" onclick="toggleMenu()">☰</button><nav class="nav-links" id="navLinks"><a href="index.html">Home</a><a href="about.html">About</a><a class="active" href="register.php">Registration</a><a href="login.php">Login</a></nav></header>
<main class="container page-main narrow"><section class="form-heading"><span class="eyebrow">JOIN EDUMANAGE</span><h1>Student Registration</h1><p>Fill in the information below to create a student account.</p></section><form class="form-card" method="post" action="register.php">
<?php if($errors): ?><div class="form-message"><?php foreach($errors as $e) echo '<p>'.h($e).'</p>'; ?></div><?php endif; ?>
<div class="form-grid">
<div class="form-group"><label for="fullName">Full Name *</label><input id="fullName" name="fullName" required value="<?=h($name)?>" placeholder="Enter your full name"></div>
<div class="form-group"><label for="studentId">Student ID *</label><input id="studentId" name="studentId" required value="<?=h($studentId)?>" placeholder="e.g. 24-12345-1"></div>
<div class="form-group"><label for="email">Email Address *</label><input id="email" name="email" type="email" required value="<?=h($email)?>" placeholder="name@example.com"></div>
<div class="form-group"><label for="phone">Phone Number *</label><input id="phone" name="phone" type="tel" required value="<?=h($phone)?>" placeholder="01XXXXXXXXX"></div>
<div class="form-group"><label for="department">Department *</label><select id="department" name="department" required><option value="">Select department</option><?php foreach(['CSE','EEE','BBA','English','Architecture'] as $v): ?><option <?= $department===$v?'selected':'' ?>><?=h($v)?></option><?php endforeach; ?></select></div>
<div class="form-group"><label for="semester">Current Semester *</label><select id="semester" name="semester" required><option value="">Select semester</option><?php for($i=1;$i<=12;$i++): $v=$i.($i===1?'st':($i===2?'nd':($i===3?'rd':'th'))).' Semester'; ?><option <?= $semester===$v?'selected':'' ?>><?=h($v)?></option><?php endfor; ?></select></div>
<div class="form-group"><label for="password">Password *</label><input id="password" name="password" type="password" minlength="6" required placeholder="At least 6 characters"></div>
<div class="form-group"><label for="confirmPassword">Confirm Password *</label><input id="confirmPassword" name="confirmPassword" type="password" minlength="6" required placeholder="Re-enter password"></div></div>
<label class="check-row"><input type="checkbox" name="terms" required> <span>I confirm that the information provided is correct.</span></label><button class="btn btn-primary btn-full" type="submit">Create Student Account</button><p class="form-foot">Already registered? <a href="login.php">Login here</a></p></form></main><footer class="footer"><span>© 2026 EduManage Student Management System</span><span>PHP · MySQL · XAMPP</span></footer><script>function toggleMenu(){document.getElementById('navLinks').classList.toggle('open');}</script></body></html>
