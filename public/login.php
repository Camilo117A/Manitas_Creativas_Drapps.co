<?php
define('BASE_PATH', dirname(__DIR__));
session_start();
if (isset($_SESSION['usuario'])) {
    header('Location: /usuario/index.php'); exit;
}
require BASE_PATH . '/src/config/database.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $clave  = trim($_POST['clave'] ?? '');
    if ($correo && $clave && $pdo) {
        $stmt = $pdo->prepare("SELECT * FROM id_usuarios WHERE correo_usuarios = ? AND estado_usuarios = 'activo'");
        $stmt->execute([$correo]);
        $usuario = $stmt->fetch();
        if ($usuario && password_verify($clave, $usuario['clave_usuarios'])) {
            $_SESSION['usuario'] = [
                'id'     => $usuario['id_usuario'],
                'nombre' => $usuario['nombres_usuarios'],
                'correo' => $usuario['correo_usuarios'],
                'tipo'   => $usuario['tipo_usuario'],
            ];
            if ($usuario['tipo_usuario'] === 'superadmin') {
                header('Location: /admin/index.php');
            } else {
                header('Location: /usuario/index.php');
            }
            exit;
        } else {
            $error = 'Correo o contraseña incorrectos.';
        }
    } else {
        $error = 'Por favor completa todos los campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Manitas Creativas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Nunito',sans-serif;background:linear-gradient(135deg,#667eea,#764ba2);min-height:100vh;display:flex;align-items:center;justify-content:center;}
        .card{border-radius:28px;padding:48px 40px;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,.2);border:none;}
        .brand{font-family:'Fredoka One',cursive;font-size:2rem;color:#6C48C5;text-align:center;}
        .brand span{color:#FF6B35;}
        .sub{text-align:center;color:#888;font-size:.9rem;margin-bottom:2rem;}
        .form-control{border-radius:12px;border:2px solid #eee;padding:12px 16px;font-family:'Nunito',sans-serif;}
        .form-control:focus{border-color:#6C48C5;box-shadow:0 0 0 4px rgba(108,72,197,.1);}
        .btn-login{background:linear-gradient(135deg,#6C48C5,#FF6B35);color:white;font-weight:800;padding:14px;border-radius:50px;border:none;width:100%;font-size:1rem;font-family:'Nunito',sans-serif;}
        .btn-login:hover{opacity:.9;}
        a{color:#6C48C5;font-weight:700;text-decoration:none;}
    </style>
</head>
<body>
<div class="card">
    <div class="brand">🎨 Manitas <span>Creativas</span></div>
    <div class="sub">Inicia sesión en tu cuenta</div>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label fw-bold">Correo</label>
            <input type="email" name="correo" class="form-control" placeholder="tu@correo.com" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold">Contraseña</label>
            <input type="password" name="clave" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-login">Ingresar</button>
    </form>
    <div class="text-center mt-3" style="font-size:.88rem">
        ¿No tienes cuenta? <a href="/registro.php">Regístrate aquí</a><br>
        <a href="/" style="color:#aaa;font-weight:400">← Volver al sitio</a>
    </div>
</div>
</body></html>
