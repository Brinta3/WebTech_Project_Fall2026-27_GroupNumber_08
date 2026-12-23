<?php
declare(strict_types=1);
require_once __DIR__ . '/Database.php';

class TeacherModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function createTeacher(string $name, string $email, string $password, string $department, string $phone): bool
    {
        $sql = 'INSERT INTO teachers (full_name, email, password_hash, department, phone)
                VALUES (:name, :email, :password_hash, :department, :phone)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ':department' => $department ?: null,
            ':phone' => $phone ?: null,
        ]);
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM teachers WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM teachers WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        return (bool)$stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, full_name, email, department, phone, created_at
                                    FROM teachers WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateProfile(int $id, string $name, string $department, string $phone): bool
    {
        $stmt = $this->db->prepare('UPDATE teachers SET full_name=:name, department=:department, phone=:phone WHERE id=:id');
        return $stmt->execute([
            ':name' => $name, ':department' => $department ?: null,
            ':phone' => $phone ?: null, ':id' => $id
        ]);
    }

    public function addMarks(int $teacherId, string $studentId, string $studentName, string $course, string $assessment, float $marks, float $total): bool
    {
        $stmt = $this->db->prepare('INSERT INTO marks
            (teacher_id, student_id, student_name, course, assessment, marks_obtained, total_marks)
            VALUES (:teacher_id, :student_id, :student_name, :course, :assessment, :marks, :total)');
        return $stmt->execute([
            ':teacher_id' => $teacherId, ':student_id' => $studentId,
            ':student_name' => $studentName, ':course' => $course,
            ':assessment' => $assessment, ':marks' => $marks, ':total' => $total
        ]);
    }

    public function latestMarks(int $teacherId, int $limit = 5): array
    {
        $stmt = $this->db->prepare('SELECT * FROM marks WHERE teacher_id=:id ORDER BY created_at DESC LIMIT ' . (int)$limit);
        $stmt->execute([':id' => $teacherId]);
        return $stmt->fetchAll();
    }

    public function addAssignment(int $teacherId, string $title, string $course, string $description, string $dueDate): bool
    {
        $stmt = $this->db->prepare('INSERT INTO assignments
            (teacher_id, title, course, description, due_date)
            VALUES (:teacher_id, :title, :course, :description, :due_date)');
        return $stmt->execute([
            ':teacher_id' => $teacherId, ':title' => $title, ':course' => $course,
            ':description' => $description, ':due_date' => $dueDate
        ]);
    }

    public function latestAssignments(int $teacherId, int $limit = 5): array
    {
        $stmt = $this->db->prepare('SELECT * FROM assignments WHERE teacher_id=:id ORDER BY created_at DESC LIMIT ' . (int)$limit);
        $stmt->execute([':id' => $teacherId]);
        return $stmt->fetchAll();
    }

    public function countRows(string $table, int $teacherId): int
    {
        $allowed = ['marks', 'assignments'];
        if (!in_array($table, $allowed, true)) return 0;
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$table} WHERE teacher_id=:id");
        $stmt->execute([':id' => $teacherId]);
        return (int)$stmt->fetchColumn();
    }
}
