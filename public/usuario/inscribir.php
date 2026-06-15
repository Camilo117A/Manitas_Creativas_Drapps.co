<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: /login.php'); exit; }
require BASE_PATH . '/src/config/database.php';

$curso_id = (int)($_GET['curso'] ?? 0);
$uid = $_SESSION['usuario']['id'];

if ($pdo && $curso_id) {
    // Verificar si ya está inscrito
    $stmt = $pdo->prepare("SELECT id FROM course_enrollments WHERE course_id = ? AND student_id = ?");
    $stmt->execute([$curso_id, $uid]);
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO course_enrollments (course_id, student_id, status) VALUES (?, ?, 'pending')");
        $stmt->execute([$curso_id, $uid]);
    }
}
header('Location: /usuario/index.php');
exit;
