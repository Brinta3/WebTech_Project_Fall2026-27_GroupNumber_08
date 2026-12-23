<?php
require_once __DIR__ . '/../../Model/TeacherModel.php';
require_login();
$model = new TeacherModel();
$teacher = $model->findById(current_teacher_id());
$marks = $model->latestMarks(current_teacher_id());
$assignments = $model->latestAssignments(current_teacher_id());
$pageTitle = 'Dashboard';
require __DIR__ . '/_header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">OVERVIEW</p><h1>Hello, <?= e($teacher['full_name'] ?? $_SESSION['teacher_name'] ?? 'Teacher') ?> 👋</h1>
    <p class="muted">Here is your academic workspace at a glance.</p></div>
    <a class="btn primary" href="PostAssignment.php">＋ New assignment</a>
</section>
<section class="stats-grid">
    <article class="stat-card"><span class="stat-icon">▤</span><p class="muted">Marks records</p><strong><?= $model->countRows('marks', current_teacher_id()) ?></strong></article>
    <article class="stat-card"><span class="stat-icon">✎</span><p class="muted">Assignments posted</p><strong><?= $model->countRows('assignments', current_teacher_id()) ?></strong></article>
    <article class="stat-card"><span class="stat-icon">◉</span><p class="muted">Account</p><strong class="small-value">Active</strong></article>
</section>
<section class="content-grid">
    <article class="panel"><div class="panel-head"><h2>Recent marks</h2><a href="InputMarks.php">Add marks →</a></div>
    <?php if (!$marks): ?><p class="empty">No marks added yet.</p><?php else: ?>
    <div class="table-wrap"><table><thead><tr><th>Student</th><th>Course</th><th>Marks</th></tr></thead><tbody>
    <?php foreach ($marks as $m): ?><tr><td><?= e($m['student_name']) ?><small><?= e($m['student_id']) ?></small></td><td><?= e($m['course']) ?></td><td><?= e((string)$m['marks_obtained']) ?> / <?= e((string)$m['total_marks']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div><?php endif; ?></article>
    <article class="panel"><div class="panel-head"><h2>Recent assignments</h2><a href="PostAssignment.php">Post new →</a></div>
    <?php if (!$assignments): ?><p class="empty">No assignments posted yet.</p><?php else: ?>
    <div class="item-list"><?php foreach ($assignments as $a): ?><div class="list-item"><div><strong><?= e($a['title']) ?></strong><p class="muted"><?= e($a['course']) ?></p></div><span class="date-chip"><?= e($a['due_date']) ?></span></div><?php endforeach; ?></div><?php endif; ?></article>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
