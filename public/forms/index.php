<?php
define('BASE_PATH', dirname(__DIR__, 2));
require_once BASE_PATH . '/src/config/database.php';
require_once BASE_PATH . '/src/controllers/ContactController.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

$data = [
    'parent_name'     => trim($_POST['parent_name'] ?? ''),
    'phone'           => trim($_POST['phone'] ?? ''),
    'email'           => trim($_POST['email'] ?? ''),
    'message'         => trim($_POST['message'] ?? ''),
    'target_level_id' => $_POST['target_level_id'] ?? null,
];

$controller = new ContactController($pdo);
$resultado  = $controller->save($data);

echo json_encode($resultado);
exit;
