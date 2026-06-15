<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    header('Location: /login.php'); exit;
}
require BASE_PATH . '/src/config/database.php';

// Aprobar o rechazar inscripción
if (isset($_GET['action']) && isset($_GET['id'])) {
    $accion = $_GET['action'];
    $id     = (int)$_GET['id'];
    if (in_array($accion, ['approved', 'rejected'])) {
        try {
            $pdo->prepare("UPDATE course_enrollments SET status = ? WHERE id = ?")
                ->execute([$accion, $id]);
        } catch(Exception $e){}
    }
}

$inscripciones = [];
try {
    $inscripciones = $pdo->query("
        SELECT ce.*, c.title as curso, u.nombres_usuarios, u.apellidos_usuarios, u.correo_usuarios
        FROM course_enrollments ce
        JOIN courses c ON c.id = ce.course_id
        JOIN id_usuarios u ON u.id_usuario = ce.student_id
        ORDER BY ce.enrolled_at DESC
    ")->fetchAll();
} catch(Exception $e){}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscripciones - Admin</title>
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
        .card-admin { background: white; border-radius: 20px; padding: 28px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand">🎨 Manitas <span>Creativas</span></div>
    <a href="/admin/index.php" class="sidebar-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/admin/services.php" class="sidebar-link"><i class="bi bi-grid-3x3-gap"></i> Servicios</a>
    <a href="/admin/courses.php" class="sidebar-link"><i class="bi bi-book"></i> Cursos</a>
    <a href="/admin/news.php" class="sidebar-link"><i class="bi bi-newspaper"></i> Noticias</a>
    <a href="/admin/leads.php" class="sidebar-link"><i class="bi bi-people"></i> Solicitudes</a>
    <a href="/admin/inscripciones.php" class="sidebar-link active"><i class="bi bi-person-check"></i> Inscripciones</a>
    <a href="/admin/logout.php" class="sidebar-link"><i class="bi bi-box-arrow-left"></i> Cerrar Sesión</a>
</div>
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">📋 Inscripciones a Cursos</div>
        <a href="/admin/index.php" class="btn btn-outline-secondary btn-sm rounded-pill">← Volver</a>
    </div>

    <div class="card-admin">
        <?php if (empty($inscripciones)): ?>
            <p class="text-muted">No hay inscripciones aún.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr><th>Estudiante</th><th>Correo</th><th>Curso</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach($inscripciones as $i): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($i['nombres_usuarios'] . ' ' . $i['apellidos_usuarios']) ?></strong></td>
                            <td><?= htmlspecialchars($i['correo_usuarios']) ?></td>
                            <td><?= htmlspecialchars($i['curso']) ?></td>
                            <td>
                                <?php
                                $bc = ['pending'=>'warning','approved'=>'success','rejected'=>'danger'][$i['status']] ?? 'secondary';
                                $bt = ['pending'=>'⏳ Pendiente','approved'=>'✅ Aprobado','rejected'=>'❌ Rechazado'][$i['status']] ?? $i['status'];
                                ?>
                                <span class="badge bg-<?= $bc ?>"><?= $bt ?></span>
                            </td>
                            <td><small><?= date('d/m/Y', strtotime($i['enrolled_at'])) ?></small></td>
                            <td class="d-flex gap-2">
                                <?php if ($i['status'] !== 'approved'): ?>
                                    <a href="?action=approved&id=<?= $i['id'] ?>" class="btn btn-sm btn-success rounded-pill">✅ Aprobar</a>
                                <?php endif; ?>
                                <?php if ($i['status'] !== 'rejected'): ?>
                                    <a href="?action=rejected&id=<?= $i['id'] ?>" class="btn btn-sm btn-danger rounded-pill" onclick="return confirm('¿Rechazar esta inscripción?')">❌ Rechazar</a>
                                <?php endif; ?>
                            </td>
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
