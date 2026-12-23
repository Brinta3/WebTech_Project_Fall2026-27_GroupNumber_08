<?php
declare(strict_types=1);
require_once __DIR__ . '/../Model/TeacherModel.php';

class AuthController
{
    public static function checkEmail(): never
    {
        header('Content-Type: application/json; charset=utf-8');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['available'=>false,'message'=>'Invalid request.']); exit; }
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) { echo json_encode(['available'=>false,'message'=>'Enter a valid email address.']); exit; }
        $exists = (new TeacherModel())->emailExists($email);
        echo json_encode(['available'=>!$exists,'message'=>$exists ? 'This username/email is already registered.' : 'Username/email is available.']);
        exit;
    }

    public static function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        verify_csrf();

        $name = trim((string)($_POST['full_name'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');
        $department = trim((string)($_POST['department'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $errors = [];

        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = 'Name must be between 2 and 100 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors[] = 'Enter a valid email address.';
        if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must be at least 8 characters and include a letter and a number.';
        }
        if ($password !== $confirm) $errors[] = 'Password confirmation does not match.';
        if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) $errors[] = 'Enter a valid phone number.';

        $model = new TeacherModel();
        if (!$errors && $model->findByEmail($email)) $errors[] = 'This email is already registered.';

        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['old'] = ['full_name'=>$name, 'email'=>$email, 'department'=>$department, 'phone'=>$phone];
            redirect('Register.php');
        }

        $model->createTeacher($name, $email, $password, $department, $phone);
        set_flash('success', 'Your account has been created. You can now log in.');
        redirect('Login.php');
    }

    public static function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        verify_csrf();

        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        $errors = [];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
        if ($password === '') $errors[] = 'Password is required.';

        $model = new TeacherModel();
        $teacher = $errors ? null : $model->findByEmail($email);
        if (!$errors && (!$teacher || !password_verify($password, $teacher['password_hash']))) {
            $errors[] = 'Incorrect email or password.';
        }

        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['old'] = ['email' => $email];
            redirect('Login.php');
        }

        session_regenerate_id(true);
        $_SESSION['teacher_id'] = (int)$teacher['id'];
        $_SESSION['teacher_name'] = $teacher['full_name'];
        $_SESSION['last_activity'] = time();

        // Optional convenience cookie: stores only the email, never the password or auth token.
        // It expires after 30 days and is used only to prefill the login form.
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        if (!empty($_POST['remember_email'])) {
            setcookie('teacher_email', $email, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
        } else {
            setcookie('teacher_email', '', [
                'expires' => time() - 3600, 'path' => '/',
                'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax'
            ]);
        }
        redirect('Homepage.php');
    }

    public static function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('Homepage.php');
        }
        verify_csrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000, 'path' => $p['path'] ?: '/',
                'domain' => $p['domain'] ?? '', 'secure' => (bool)$p['secure'],
                'httponly' => (bool)$p['httponly'], 'samesite' => $p['samesite'] ?? 'Lax'
            ]);
        }
        session_destroy();
        redirect('Login.php');
    }
}
