<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'estudiante') {
    header('Location: /login.php');
    exit;
}

require BASE_PATH . '/src/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id  = (int)($_POST['course_id'] ?? 0);
    $student_id = $_SESSION['usuario']['id'];

    try {
        // Verificar si ya está inscrito
        $stmt = $pdo->prepare("SELECT id FROM course_enrollments WHERE course_id = ? AND student_id = ?");
        $stmt->execute([$course_id, $student_id]);

        if (!$stmt->fetch()) {
            $pdo->prepare("INSERT INTO course_enrollments (course_id, student_id, status) VALUES (?, ?, 'pending')")
                ->execute([$course_id, $student_id]);
        }
    } catch(Exception $e){}
}

header('Location: /estudiante/index.php');
exit;
