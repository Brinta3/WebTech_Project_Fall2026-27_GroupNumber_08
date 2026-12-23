<?php
require_once __DIR__ . '/../../Controller/TeacherController.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') TeacherController::updateProfile();
$teacher = (new TeacherModel())->findById(current_teacher_id());
$pageTitle = 'Update profile';
require __DIR__ . '/_header.php';
?>
<section class="page-heading"><div><p class="eyebrow">ACCOUNT SETTINGS</p><h1>Profile information</h1><p class="muted">Keep your contact details up to date.</p></div></section>
<section class="panel form-panel">
<form method="post" action="ProfileUpdate.php" novalidate>
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label for="full_name">Full name</label><input id="full_name" name="full_name" required minlength="2" maxlength="100" value="<?= e($teacher['full_name'] ?? '') ?>">
<label for="email">Email address</label><input id="email" value="<?= e($teacher['email'] ?? '') ?>" disabled><p class="hint">Email address cannot be changed here.</p>
<label for="department">Department</label><input id="department" name="department" maxlength="100" value="<?= e($teacher['department'] ?? '') ?>" placeholder="e.g. CSE">
<label for="phone">Phone number</label><input id="phone" name="phone" maxlength="20" value="<?= e($teacher['phone'] ?? '') ?>" placeholder="+8801XXXXXXXXX">
<button class="btn primary" type="submit">Save changes</button>
</form></section>
<?php require __DIR__ . '/_footer.php'; ?>
