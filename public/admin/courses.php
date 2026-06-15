<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: /login.php'); exit; }
require BASE_PATH . '/src/config/database.php';

$mensaje = '';

// Guardar nuevo curso
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    try {
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $_POST['title'])));
        $stmt = $pdo->prepare("INSERT INTO courses (title, slug, description, category, status) VALUES (?, ?, ?, ?, 'active')");
        $stmt->execute([$_POST['title'], $slug, $_POST['description'], $_POST['category']]);
        $mensaje = ['tipo' => 'success', 'texto' => '✅ Curso creado exitosamente.'];
    } catch (Exception $e) {
        $mensaje = ['tipo' => 'danger', 'texto' => '❌ Error: ' . $e->getMessage()];
    }
}

// Eliminar curso
if (isset($_GET['delete'])) {
    try {
        $pdo->prepare("DELETE FROM courses WHERE id = ?")->execute([$_GET['delete']]);
        $mensaje = ['tipo' => 'success', 'texto' => '✅ Curso eliminado.'];
    } catch (Exception $e) {}
}

$cursos = [];
try { $cursos = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC")->fetchAll(); } catch(Exception $e){}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos - Admin Manitas Creativas</title>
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
        .form-control, .form-select { border-radius: 12px; border: 2px solid #eee; padding: 10px 14px; font-family: 'Nunito', sans-serif; }
        .form-control:focus, .form-select:focus { border-color: #6C48C5; box-shadow: 0 0 0 3px rgba(108,72,197,0.1); }
        .btn-save { background: linear-gradient(135deg, #6C48C5, #FF6B35); color: white; font-weight: 800; padding: 10px 28px; border-radius: 50px; border: none; font-family: 'Nunito', sans-serif; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand">🎨 Manitas <span>Creativas</span></div>
    <a href="/admin/index.php" class="sidebar-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/admin/services.php" class="sidebar-link"><i class="bi bi-grid-3x3-gap"></i> Servicios</a>
    <a href="/admin/courses.php" class="sidebar-link active"><i class="bi bi-book"></i> Cursos</a>
    <a href="/admin/news.php" class="sidebar-link"><i class="bi bi-newspaper"></i> Noticias</a>
    <a href="/admin/leads.php" class="sidebar-link"><i class="bi bi-people"></i> Solicitudes</a>
    <a href="/admin/logout.php" class="sidebar-link"><i class="bi bi-box-arrow-left"></i> Cerrar Sesión</a>
</div>
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">📚 Cursos</div>
        <a href="/admin/index.php" class="btn btn-outline-secondary btn-sm rounded-pill">← Volver</a>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $mensaje['tipo'] ?> rounded-3"><?= $mensaje['texto'] ?></div>
    <?php endif; ?>

    <div class="card-admin">
        <h5 style="font-weight:800; margin-bottom:20px;">➕ Nuevo Curso</h5>
        <form method="POST">
            <input type="hidden" name="action" value="create">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-bold">Nombre del Curso *</label><input type="text" name="title" class="form-control" placeholder="Ej: Danza Moderna" required></div>
                <div class="col-md-6"><label class="form-label fw-bold">Categoría</label>
                    <select name="category" class="form-select">
                        <option value="arte">Arte</option>
                        <option value="musica">Música</option>
                        <option value="danza">Danza</option>
                        <option value="programacion">Programación</option>
                        <option value="teatro">Teatro</option>
                        <option value="academico">Académico</option>
                    </select>
                </div>
                <div class="col-12"><label class="form-label fw-bold">Descripción</label><textarea name="description" class="form-control" rows="3" placeholder="Describe el curso..."></textarea></div>
                <div class="col-12"><button type="submit" class="btn-save">💾 Guardar Curso</button></div>
            </div>
        </form>
    </div>

    <div class="card-admin">
        <h5 style="font-weight:800; margin-bottom:20px;">📋 Cursos Registrados</h5>
        <?php if (empty($cursos)): ?>
            <p class="text-muted">No hay cursos registrados aún.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light"><tr><th>Título</th><th>Categoría</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr></thead>
                    <tbody>
                    <?php foreach($cursos as $c): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($c['title']) ?></strong></td>
                            <td><span class="badge bg-primary"><?= htmlspecialchars($c['category'] ?? '') ?></span></td>
                            <td><span class="badge <?= $c['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>"><?= $c['status'] ?></span></td>
                            <td><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                            <td><a href="?delete=<?= $c['id'] ?>" class="btn btn-sm btn-danger rounded-pill" onclick="return confirm('¿Eliminar este curso?')">🗑 Eliminar</a></td>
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
