<?php
require_once __DIR__ . '/../../Controller/AuthController.php';
AuthController::register();
if (isset($_GET['ajax']) && $_GET['ajax'] === 'check-email') AuthController::checkEmail();
$pageTitle = 'Create account';
require __DIR__ . '/_header.php';
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
?>
<section class="auth-wrap">
<div class="auth-card wide">
    <img class="auth-logo" src="../Design/assets/aiub-logo.png" alt="AIUB logo">
    <p class="eyebrow">GET STARTED</p><h1>Create teacher account</h1>
    <p class="muted">Fill in your details to create your account.</p>
    <form method="post" action="Register.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label for="full_name">Full name</label>
        <input id="full_name" name="full_name" required minlength="2" maxlength="100" value="<?= e($old['full_name'] ?? '') ?>" placeholder="Your full name">
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" required maxlength="150" value="<?= e($old['email'] ?? '') ?>" placeholder="name@example.com" autocomplete="username" aria-describedby="email-status">
        <p class="hint" id="email-status" aria-live="polite">This username uses your email address.</p>
        <div class="two-col">
            <div><label for="department">Department</label><input id="department" name="department" maxlength="100" value="<?= e($old['department'] ?? '') ?>" placeholder="e.g. CSE"></div>
            <div><label for="phone">Phone number</label><input id="phone" name="phone" maxlength="20" value="<?= e($old['phone'] ?? '') ?>" placeholder="+8801XXXXXXXXX"></div>
        </div>
        <div class="two-col">
            <div><label for="password">Password</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters"></div>
            <div><label for="confirm_password">Confirm password</label><input id="confirm_password" name="confirm_password" type="password" required minlength="8" autocomplete="new-password" placeholder="Repeat password"></div>
        </div>
        <p class="hint">Use at least 8 characters, including letters and numbers.</p>
        <button class="btn primary full" type="submit">Create account</button>
    </form>
    <p class="auth-bottom">Already registered? <a href="Login.php">Sign in</a></p>
</div>
</section>
<script>
(() => {
 const input = document.getElementById('email'), status = document.getElementById('email-status');
 let timer;
 input.addEventListener('input', () => {
   clearTimeout(timer); status.textContent = 'Checking availability…'; status.className = 'hint';
   timer = setTimeout(async () => {
     if (!input.validity.valid || !input.value.trim()) { status.textContent = 'This username uses your email address.'; return; }
     try {
       const body = new URLSearchParams({email: input.value.trim()});
       const response = await fetch('Register.php?ajax=check-email', {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body});
       const result = await response.json(); status.textContent = result.message; status.className = result.available ? 'hint available' : 'hint unavailable';
     } catch { status.textContent = 'Could not check right now. Server validation will still run.'; status.className = 'hint unavailable'; }
   }, 350);
 });
})();
</script>
<?php require __DIR__ . '/_footer.php'; ?>
