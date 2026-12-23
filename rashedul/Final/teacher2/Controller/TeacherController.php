<?php
declare(strict_types=1);
require_once __DIR__ . '/../Model/TeacherModel.php';

class TeacherController
{
    public static function updateProfile(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        verify_csrf();
        $name = trim((string)($_POST['full_name'] ?? ''));
        $department = trim((string)($_POST['department'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = 'Name must be between 2 and 100 characters.';
        if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) $errors[] = 'Enter a valid phone number.';
        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            redirect('ProfileUpdate.php');
        }
        (new TeacherModel())->updateProfile(current_teacher_id(), $name, $department, $phone);
        $_SESSION['teacher_name'] = $name;
        set_flash('success', 'Profile updated successfully.');
        redirect('ProfileUpdate.php');
    }

    public static function inputMarks(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        verify_csrf();
        $studentId = trim((string)($_POST['student_id'] ?? ''));
        $studentName = trim((string)($_POST['student_name'] ?? ''));
        $course = trim((string)($_POST['course'] ?? ''));
        $assessment = trim((string)($_POST['assessment'] ?? ''));
        $marksRaw = trim((string)($_POST['marks_obtained'] ?? ''));
        $totalRaw = trim((string)($_POST['total_marks'] ?? ''));
        $errors = [];

        if (!preg_match('/^[A-Za-z0-9_-]{2,30}$/', $studentId)) $errors[] = 'Student ID must be 2–30 letters, numbers, _ or -.';
        if (mb_strlen($studentName) < 2 || mb_strlen($studentName) > 100) $errors[] = 'Enter a valid student name.';
        if ($course === '' || mb_strlen($course) > 100) $errors[] = 'Course is required (maximum 100 characters).';
        if ($assessment === '' || mb_strlen($assessment) > 100) $errors[] = 'Assessment name is required.';
        if (!is_numeric($marksRaw) || !is_numeric($totalRaw)) $errors[] = 'Marks and total marks must be numeric.';
        elseif ((float)$totalRaw <= 0 || (float)$marksRaw < 0 || (float)$marksRaw > (float)$totalRaw) $errors[] = 'Marks must be between 0 and total marks.';

        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            redirect('InputMarks.php');
        }

        (new TeacherModel())->addMarks(current_teacher_id(), $studentId, $studentName, $course, $assessment, (float)$marksRaw, (float)$totalRaw);
        set_flash('success', 'Student marks saved successfully.');
        redirect('InputMarks.php');
    }

    public static function postAssignment(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        verify_csrf();
        $title = trim((string)($_POST['title'] ?? ''));
        $course = trim((string)($_POST['course'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $dueDate = trim((string)($_POST['due_date'] ?? ''));
        $errors = [];
        if (mb_strlen($title) < 3 || mb_strlen($title) > 150) $errors[] = 'Title must be between 3 and 150 characters.';
        if ($course === '' || mb_strlen($course) > 100) $errors[] = 'Course is required.';
        if (mb_strlen($description) < 10 || mb_strlen($description) > 5000) $errors[] = 'Description must be between 10 and 5000 characters.';
        $date = DateTime::createFromFormat('Y-m-d', $dueDate);
        if (!$date || $date->format('Y-m-d') !== $dueDate) $errors[] = 'Choose a valid due date.';
        elseif ($dueDate < date('Y-m-d')) $errors[] = 'Due date cannot be in the past.';

        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            redirect('PostAssignment.php');
        }

        (new TeacherModel())->addAssignment(current_teacher_id(), $title, $course, $description, $dueDate);
        set_flash('success', 'Assignment published successfully.');
        redirect('PostAssignment.php');
    }
}
