<?php
require_once __DIR__ . '/../../Controller/TeacherController.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') TeacherController::postAssignment();
$recent = (new TeacherModel())->latestAssignments(current_teacher_id(), 10);
$pageTitle = 'Post assignment';
require __DIR__ . '/_header.php';
?>
<section class="page-heading"><div><p class="eyebrow">COURSEWORK</p><h1>Post an assignment</h1><p class="muted">Share instructions and a due date with your students.</p></div></section>
<section class="panel form-panel">
<form method="post" action="PostAssignment.php" novalidate>
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label for="title">Assignment title</label><input id="title" name="title" required minlength="3" maxlength="150" placeholder="e.g. PHP Form Validation">
<label for="course">Course</label><input id="course" name="course" required maxlength="100" placeholder="e.g. Web Technologies">
<label for="description">Instructions</label><textarea id="description" name="description" required minlength="10" maxlength="5000" rows="5" placeholder="Write clear assignment instructions..."></textarea>
<div><label for="due_date">Due date</label><input id="due_date" name="due_date" type="date" required min="<?= date('Y-m-d') ?>"></div>
<button class="btn primary" type="submit">Publish assignment</button>
</form></section>
<section class="panel"><div class="panel-head"><h2>Recently published</h2></div>
<?php if (!$recent): ?><p class="empty">No assignments published yet.</p><?php else: ?><div class="item-list">
<?php foreach ($recent as $a): ?><div class="assignment-item"><div><strong><?= e($a['title']) ?></strong><p class="muted"><?= e($a['course']) ?> · Due <?= e($a['due_date']) ?></p><p><?= e($a['description']) ?></p></div></div><?php endforeach; ?>
</div><?php endif; ?></section>
<?php require __DIR__ . '/_footer.php'; ?>
