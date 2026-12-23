<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../../Controller/AuthController.php';

AuthController::login();
$pageTitle = 'Login';
require __DIR__ . '/_header.php';
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
$emailValue = $old['email'] ?? ($_COOKIE['teacher_email'] ?? '');
?>
<section class="auth-wrap">
    <div class="auth-card">
        <img class="auth-logo" src="../Design/assets/aiub-logo.png" alt="AIUB logo">
        <p class="eyebrow">WELCOME BACK</p>
        <h1>Teacher Login</h1>
        <p class="muted">Sign in to manage your academic activities.</p>
        <form method="post" action="Login.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" maxlength="150" required autocomplete="email"
                   value="<?= e((string)$emailValue) ?>" placeholder="name@example.com">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter your password">
            <label class="check"><input type="checkbox" name="remember_email" value="1" <?= isset($_COOKIE['teacher_email']) ? 'checked' : '' ?>> Remember my email on this device</label>
            <button class="btn primary full" type="submit">Sign in</button>
        </form>
        <p class="auth-bottom">New teacher? <a href="Register.php">Create an account</a></p>
    </div>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
