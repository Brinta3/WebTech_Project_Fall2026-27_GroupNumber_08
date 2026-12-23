<?php
require_once __DIR__ . '/../../Controller/TeacherController.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') TeacherController::inputMarks();
$recent = (new TeacherModel())->latestMarks(current_teacher_id(), 10);
$pageTitle = 'Input marks';
require __DIR__ . '/_header.php';
?>
<section class="page-heading"><div><p class="eyebrow">ACADEMIC RECORDS</p><h1>Input student marks</h1><p class="muted">Add a student's result for a course assessment.</p></div></section>
<section class="panel form-panel">
<form method="post" action="InputMarks.php" novalidate>
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="two-col"><div><label for="student_id">Student ID</label><input id="student_id" name="student_id" required maxlength="30" placeholder="e.g. 23-12345-1"></div>
<div><label for="student_name">Student name</label><input id="student_name" name="student_name" required maxlength="100" placeholder="Student full name"></div></div>
<div class="two-col"><div><label for="course">Course</label><input id="course" name="course" required maxlength="100" placeholder="e.g. Web Technologies"></div>
<div><label for="assessment">Assessment</label><input id="assessment" name="assessment" required maxlength="100" placeholder="e.g. Midterm"></div></div>
<div class="two-col"><div><label for="marks_obtained">Marks obtained</label><input id="marks_obtained" name="marks_obtained" type="number" min="0" step="0.01" required placeholder="e.g. 85"></div>
<div><label for="total_marks">Total marks</label><input id="total_marks" name="total_marks" type="number" min="0.01" step="0.01" required placeholder="e.g. 100"></div></div>
<button class="btn primary" type="submit">Save marks</button>
</form></section>
<section class="panel"><div class="panel-head"><h2>Recent entries</h2></div>
<?php if (!$recent): ?><p class="empty">No marks records available.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Student</th><th>Course</th><th>Assessment</th><th>Result</th><th>Date</th></tr></thead><tbody>
<?php foreach ($recent as $r): ?><tr><td><?= e($r['student_name']) ?><small><?= e($r['student_id']) ?></small></td><td><?= e($r['course']) ?></td><td><?= e($r['assessment']) ?></td><td><?= e((string)$r['marks_obtained']) ?> / <?= e((string)$r['total_marks']) ?></td><td><?= e(substr($r['created_at'],0,10)) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<?php require __DIR__ . '/_footer.php'; ?>
