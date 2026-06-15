<?php
define('BASE_PATH', dirname(__DIR__));
session_start();
if (isset($_SESSION['usuario'])) { header('Location: /usuario/index.php'); exit; }
require BASE_PATH . '/src/config/database.php';
$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $nombres   = trim($_POST['nombres'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $correo    = trim($_POST['correo'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    $clave     = $_POST['clave'] ?? '';
    $clave2    = $_POST['clave2'] ?? '';
    if (!$nombres||!$apellidos||!$correo||!$telefono||!$clave) {
        $error = 'Completa todos los campos.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'Correo no válido.';
    } elseif (strlen($clave) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($clave !== $clave2) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        $stmt = $pdo->prepare("SELECT id_usuario FROM id_usuarios WHERE correo_usuarios = ?");
        $stmt->execute([$correo]);
        if ($stmt->fetch()) {
            $error = 'Este correo ya está registrado.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO id_usuarios (nombres_usuarios,apellidos_usuarios,correo_usuarios,clave_usuarios,telefono_usuarios,estado_usuarios,tipo_usuario,primer_login) VALUES (?,?,?,?,?,'activo','usuario',0)");
            $stmt->execute([$nombres,$apellidos,$correo,password_hash($clave,PASSWORD_DEFAULT),$telefono]);
            $success = '¡Registro exitoso! Ya puedes iniciar sesión.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Manitas Creativas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Nunito',sans-serif;background:linear-gradient(135deg,#667eea,#764ba2);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem 0;}
        .card{border-radius:28px;padding:48px 40px;width:100%;max-width:480px;box-shadow:0 20px 60px rgba(0,0,0,.2);border:none;}
        .brand{font-family:'Fredoka One',cursive;font-size:2rem;color:#6C48C5;text-align:center;}
        .brand span{color:#FF6B35;}
        .sub{text-align:center;color:#888;font-size:.9rem;margin-bottom:2rem;}
        .form-control{border-radius:12px;border:2px solid #eee;padding:12px 16px;font-family:'Nunito',sans-serif;}
        .form-control:focus{border-color:#6C48C5;box-shadow:0 0 0 4px rgba(108,72,197,.1);}
        .btn-reg{background:linear-gradient(135deg,#6C48C5,#FF6B35);color:white;font-weight:800;padding:14px;border-radius:50px;border:none;width:100%;font-size:1rem;font-family:'Nunito',sans-serif;}
        .btn-reg:hover{opacity:.9;}
        a{color:#6C48C5;font-weight:700;text-decoration:none;}
    </style>
</head>
<body>
<div class="card">
    <div class="brand">🎨 Manitas <span>Creativas</span></div>
    <div class="sub">Crea tu cuenta gratis</div>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
        <div class="text-center mt-3"><a href="/login.php">Ir al login →</a></div>
    <?php else: ?>
    <form method="POST">
        <div class="row g-3">
            <div class="col-6">
                <label class="form-label fw-bold">Nombres *</label>
                <input type="text" name="nombres" class="form-control" required>
            </div>
            <div class="col-6">
                <label class="form-label fw-bold">Apellidos *</label>
                <input type="text" name="apellidos" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">Correo *</label>
                <input type="email" name="correo" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">Teléfono *</label>
                <input type="tel" name="telefono" class="form-control" required>
            </div>
            <div class="col-6">
                <label class="form-label fw-bold">Contraseña *</label>
                <input type="password" name="clave" class="form-control" minlength="6" required>
            </div>
            <div class="col-6">
                <label class="form-label fw-bold">Confirmar *</label>
                <input type="password" name="clave2" class="form-control" required>
            </div>
            <div class="col-12 mt-2">
                <button type="submit" class="btn-reg">Crear cuenta</button>
            </div>
        </div>
    </form>
    <?php endif; ?>
    <div class="text-center mt-3" style="font-size:.88rem">
        ¿Ya tienes cuenta? <a href="/login.php">Inicia sesión</a><br>
        <a href="/" style="color:#aaa;font-weight:400">← Volver al sitio</a>
    </div>
</div>
</body></html>
