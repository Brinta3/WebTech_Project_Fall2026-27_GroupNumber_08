<?php
require_once __DIR__ . '/../../Model/Database.php';
$pageTitle = $pageTitle ?? 'Teacher Portal';
$success = get_flash('success');
$error = get_flash('error');
$formErrors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_errors']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Teacher Portal</title>
    <link rel="stylesheet" href="../Design/design.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="Homepage.php">
        <img src="../Design/assets/aiub-logo.png" alt="AIUB logo">
        <span class="brand-copy"><span>Teacher Portal</span><small>American International University-Bangladesh</small></span>
    </a>
    <?php if (!empty($_SESSION['teacher_id'])): ?>
    <nav class="nav">
        <a href="Homepage.php">Dashboard</a>
        <a href="ProfileUpdate.php">Profile</a>
        <a href="InputMarks.php">Input Marks</a>
        <a href="PostAssignment.php">Assignments</a>
        <form action="Logout.php" method="post" class="logout-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <button class="nav-logout" type="submit">Logout</button>
        </form>
    </nav>
    <?php endif; ?>
</header>
<main class="container">
<?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<?php if ($formErrors): ?>
    <div class="alert error"><strong>Please correct the following:</strong><ul>
    <?php foreach ($formErrors as $message): ?><li><?= e((string)$message) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>
