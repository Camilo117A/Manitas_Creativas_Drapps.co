<?php
define('BASE_PATH', dirname(__DIR__));
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: /login.php');
    exit;
}

require BASE_PATH . '/src/config/database.php';

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clave_actual = $_POST['clave_actual'] ?? '';
    $clave_nueva  = $_POST['clave_nueva'] ?? '';
    $clave2       = $_POST['clave2'] ?? '';

    if (!$clave_actual || !$clave_nueva || !$clave2) {
        $error = 'Por favor completa todos los campos.';
    } elseif (strlen($clave_nueva) < 6) {
        $error = 'La nueva contraseña debe tener al menos 6 caracteres.';
    } elseif ($clave_nueva !== $clave2) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        $stmt = $pdo->prepare("SELECT clave_usuarios FROM id_usuarios WHERE id_usuario = ?");
        $stmt->execute([$_SESSION['usuario']['id']]);
        $u = $stmt->fetch();

        if ($u && password_verify($clave_actual, $u['clave_usuarios'])) {
            $pdo->prepare("UPDATE id_usuarios SET clave_usuarios = ?, primer_login = 0 WHERE id_usuario = ?")
                ->execute([password_hash($clave_nueva, PASSWORD_DEFAULT), $_SESSION['usuario']['id']]);
            $_SESSION['usuario']['primer_login'] = 0;
            $exito = '✅ Contraseña actualizada exitosamente.';

            // Redirigir según tipo
            $tipo = $_SESSION['usuario']['tipo'] ?? 'estudiante';
            header('refresh:2;url=' . ($tipo === 'admin' ? '/admin/index.php' : '/estudiante/index.php'));
        } else {
            $error = 'La contraseña actual es incorrecta.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña - Manitas Creativas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card-wrap { background: white; border-radius: 28px; padding: 48px 40px; width: 100%; max-width: 440px; box-shadow: 0 20px 60px rgba(0,0,0,0.2); }
        .card-title { font-family: 'Fredoka One', cursive; font-size: 1.8rem; color: #6C48C5; text-align: center; margin-bottom: 8px; }
        .card-subtitle { text-align: center; color: #888; font-size: 0.9rem; margin-bottom: 28px; }
        .form-label { font-weight: 700; font-size: 0.9rem; color: #444; }
        .form-control { border-radius: 12px; border: 2px solid #eee; padding: 12px 16px; font-family: 'Nunito', sans-serif; }
        .form-control:focus { border-color: #6C48C5; box-shadow: 0 0 0 4px rgba(108,72,197,0.1); }
        .btn-save { background: linear-gradient(135deg, #6C48C5, #FF6B35); color: white; font-weight: 800; padding: 14px; border-radius: 50px; border: none; width: 100%; font-size: 1rem; font-family: 'Nunito', sans-serif; cursor: pointer; }
        .alert-info-custom { background: #EDE8FF; border: none; border-radius: 12px; color: #6C48C5; font-weight: 600; padding: 12px 16px; margin-bottom: 24px; font-size: 0.88rem; }
    </style>
</head>
<body>
    <div class="card-wrap">
        <div class="card-title">🔐 Cambiar Contraseña</div>
        <div class="card-subtitle">Por seguridad debes cambiar tu contraseña</div>

        <div class="alert-info-custom">
            ⚠️ Es tu primer acceso. Por favor cambia tu contraseña antes de continuar.
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger rounded-3"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($exito): ?>
            <div class="alert alert-success rounded-3"><?= $exito ?> Redirigiendo...</div>
        <?php endif; ?>

        <?php if (!$exito): ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Contraseña Actual</label>
                <input type="password" name="clave_actual" class="form-control" placeholder="••••••••" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nueva Contraseña</label>
                <input type="password" name="clave_nueva" class="form-control" placeholder="Mínimo 6 caracteres" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Confirmar Nueva Contraseña</label>
                <input type="password" name="clave2" class="form-control" placeholder="Repite la nueva contraseña" required>
            </div>
            <button type="submit" class="btn-save">💾 Guardar Nueva Contraseña</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
