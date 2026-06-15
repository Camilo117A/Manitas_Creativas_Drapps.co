<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: /login.php'); exit; }
require BASE_PATH . '/src/config/database.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    try {
        $stmt = $pdo->prepare("INSERT INTO services (name, description, schedule_info, icon_class) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['description'], $_POST['schedule_info'], $_POST['icon_class']]);
        $mensaje = ['tipo' => 'success', 'texto' => '✅ Servicio creado exitosamente.'];
    } catch (Exception $e) {
        $mensaje = ['tipo' => 'danger', 'texto' => '❌ Error: ' . $e->getMessage()];
    }
}

if (isset($_GET['delete'])) {
    try { $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$_GET['delete']]); } catch(Exception $e){}
}

$servicios = [];
try { $servicios = $pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll(); } catch(Exception $e){}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - Admin Manitas Creativas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background: #F8F6FF; }
        .sidebar { background: linear-gradient(180deg, #6C48C5, #764ba2); min-height: 100vh; width: 260px; position: fixed; left: 0; top: 0; padding: 24px 0; }
        .sidebar-brand { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: white; padding: 0 24px 24px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 16px; }
        .sidebar-brand span { color: #FFD93D; }
        .sidebar-link { display: flex; align-items: center; gap: 12px; padding: 12px 24px; color: rgba(255,255,255,0.8); text-decoration: none; font-weight: 700; transition: all 0.2s; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(255,255,255,0.15); color: white; }
        .main-content { margin-left: 260px; padding: 32px; }
        .topbar { background: white; border-radius: 16px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
        .topbar-title { font-family: 'Fredoka One', cursive; font-size: 1.5rem; color: #6C48C5; }
        .card-admin { background: white; border-radius: 20px; padding: 28px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); margin-bottom: 24px; }
        .form-control { border-radius: 12px; border: 2px solid #eee; padding: 10px 14px; font-family: 'Nunito', sans-serif; }
        .form-control:focus { border-color: #6C48C5; box-shadow: 0 0 0 3px rgba(108,72,197,0.1); }
        .btn-save { background: linear-gradient(135deg, #6C48C5, #FF6B35); color: white; font-weight: 800; padding: 10px 28px; border-radius: 50px; border: none; font-family: 'Nunito', sans-serif; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand">🎨 Manitas <span>Creativas</span></div>
    <a href="/admin/index.php" class="sidebar-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/admin/services.php" class="sidebar-link active"><i class="bi bi-grid-3x3-gap"></i> Servicios</a>
    <a href="/admin/courses.php" class="sidebar-link"><i class="bi bi-book"></i> Cursos</a>
    <a href="/admin/news.php" class="sidebar-link"><i class="bi bi-newspaper"></i> Noticias</a>
    <a href="/admin/leads.php" class="sidebar-link"><i class="bi bi-people"></i> Solicitudes</a>
    <a href="/admin/logout.php" class="sidebar-link"><i class="bi bi-box-arrow-left"></i> Cerrar Sesión</a>
</div>
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">🎯 Servicios</div>
        <a href="/admin/index.php" class="btn btn-outline-secondary btn-sm rounded-pill">← Volver</a>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $mensaje['tipo'] ?> rounded-3"><?= $mensaje['texto'] ?></div>
    <?php endif; ?>

    <div class="card-admin">
        <h5 style="font-weight:800; margin-bottom:20px;">➕ Nuevo Servicio</h5>
        <form method="POST">
            <input type="hidden" name="action" value="create">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-bold">Nombre del Servicio *</label><input type="text" name="name" class="form-control" placeholder="Ej: Taller de Danza" required></div>
                <div class="col-md-6"><label class="form-label fw-bold">Horario</label><input type="text" name="schedule_info" class="form-control" placeholder="Ej: Lunes y Miércoles · 3pm–5pm"></div>
                <div class="col-md-6"><label class="form-label fw-bold">Ícono (Bootstrap Icons)</label><input type="text" name="icon_class" class="form-control" placeholder="Ej: bi bi-music-note"></div>
                <div class="col-12"><label class="form-label fw-bold">Descripción</label><textarea name="description" class="form-control" rows="3" placeholder="Describe el servicio..."></textarea></div>
                <div class="col-12"><button type="submit" class="btn-save">💾 Guardar Servicio</button></div>
            </div>
        </form>
    </div>

    <div class="card-admin">
        <h5 style="font-weight:800; margin-bottom:20px;">📋 Servicios Registrados</h5>
        <?php if (empty($servicios)): ?>
            <p class="text-muted">No hay servicios registrados aún.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light"><tr><th>Nombre</th><th>Horario</th><th>Descripción</th><th>Acciones</th></tr></thead>
                    <tbody>
                    <?php foreach($servicios as $s): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                            <td><small><?= htmlspecialchars($s['schedule_info'] ?? '') ?></small></td>
                            <td><small><?= htmlspecialchars(substr($s['description'] ?? '', 0, 60)) ?>...</small></td>
                            <td><a href="?delete=<?= $s['id'] ?>" class="btn btn-sm btn-danger rounded-pill" onclick="return confirm('¿Eliminar?')">🗑 Eliminar</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
