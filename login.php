<?php
require_once 'auth.php'; require_once 'config.php';
if (!empty($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$error=''; $email=$_COOKIE['remember_user'] ?? '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $email=strtolower(trim($_POST['email'] ?? '')); $password=$_POST['password'] ?? ''; $remember=!empty($_POST['remember']);
  if (!filter_var($email,FILTER_VALIDATE_EMAIL) || $password==='') $error='Enter a valid email and password.';
  else {
    $stmt=$conn->prepare('SELECT id,full_name,email,password_hash FROM users WHERE email=? LIMIT 1');
    $stmt->bind_param('s',$email); $stmt->execute(); $user=$stmt->get_result()->fetch_assoc(); $stmt->close();
    if ($user && password_verify($password,$user['password_hash'])) {
      session_regenerate_id(true); $_SESSION['user_id']=(int)$user['id']; $_SESSION['user_name']=$user['full_name']; $_SESSION['user_email']=$user['email']; $_SESSION['login_time']=time();
      if ($remember) setcookie('remember_user',$email,['expires'=>time()+60*60*24*30,'path'=>'/','secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','httponly'=>true,'samesite'=>'Lax']);
      else { setcookie('remember_user','',['expires'=>time()-3600,'path'=>'/','secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','httponly'=>true,'samesite'=>'Lax']); }
      header('Location: dashboard.php'); exit;
    } else $error='Incorrect email or password.';
  }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>EduManage | Login</title><link rel="stylesheet" href="css/style.css"></head><body>
<header class="site-header"><a class="brand" href="index.html"><span class="brand-mark">E</span> EduManage</a><button class="menu-toggle" aria-label="Toggle navigation" onclick="toggleMenu()">☰</button><nav class="nav-links" id="navLinks"><a href="index.html">Home</a><a href="about.html">About</a><a href="register.php">Registration</a><a class="active" href="login.php">Login</a></nav></header>
<main class="container login-layout"><section class="login-side"><span class="eyebrow">WELCOME BACK</span><h1>Good to see you again.</h1><p>Sign in to view your EduManage account.</p><div class="login-art"><div class="art-circle"></div><div class="art-window"><div class="art-bar"></div><div class="art-line"></div><div class="art-line short"></div><div class="art-boxes"><i></i><i></i><i></i></div></div></div></section><section class="login-form-wrap"><form class="form-card login-card" method="post" action="login.php"><span class="eyebrow">ACCOUNT LOGIN</span><h2>Login to EduManage</h2><p class="muted">Enter your registered email and password.</p>
<?php if(isset($_GET['registered'])): ?><div class="form-message success">Registration successful! Please log in.</div><?php endif; ?><?php if(isset($_GET['message'])): ?><div class="form-message">Please log in to continue.</div><?php endif; ?><?php if($error): ?><div class="form-message"><?=h($error)?></div><?php endif; ?>
<div class="form-group"><label for="email">Email Address</label><input type="email" id="email" name="email" required value="<?=h($email)?>" placeholder="name@example.com"></div><div class="form-group"><label for="password">Password</label><input type="password" id="password" name="password" required placeholder="Enter your password"></div><label class="check-row"><input type="checkbox" name="remember" <?=isset($_COOKIE['remember_user'])?'checked':''?>> <span>Remember Me (30 days)</span></label><button class="btn btn-primary btn-full" type="submit">Login</button><p class="form-foot">New student? <a href="register.php">Create an account</a></p><div class="demo-hint">Session cookie: keeps you logged in during this browser session.<br>Remember Me: saves your email in a secure cookie for 30 days.</div></form></section></main><footer class="footer"><span>© 2026 EduManage Student Management System</span><span>PHP · MySQL · XAMPP</span></footer><script>function toggleMenu(){document.getElementById('navLinks').classList.toggle('open');}</script></body></html>
