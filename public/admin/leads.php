<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: /login.php'); exit; }
require BASE_PATH . '/src/config/database.php';

// Cambiar estado
if (isset($_GET['status']) && isset($_GET['id'])) {
    try {
        $pdo->prepare("UPDATE crm_leads SET status = ? WHERE id = ?")->execute([$_GET['status'], $_GET['id']]);
    } catch(Exception $e){}
}

$leads = [];
$filtro = $_GET['filtro'] ?? 'all';
try {
    if ($filtro === 'all') {
        $leads = $pdo->query("SELECT * FROM crm_leads ORDER BY created_at DESC")->fetchAll();
    } else {
        $stmt = $pdo->prepare("SELECT * FROM crm_leads WHERE status = ? ORDER BY created_at DESC");
        $stmt->execute([$filtro]);
        $leads = $stmt->fetchAll();
    }
} catch(Exception $e){}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitudes - Admin Manitas Creativas</title>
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
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand">🎨 Manitas <span>Creativas</span></div>
    <a href="/admin/index.php" class="sidebar-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/admin/services.php" class="sidebar-link"><i class="bi bi-grid-3x3-gap"></i> Servicios</a>
    <a href="/admin/courses.php" class="sidebar-link"><i class="bi bi-book"></i> Cursos</a>
    <a href="/admin/news.php" class="sidebar-link"><i class="bi bi-newspaper"></i> Noticias</a>
    <a href="/admin/leads.php" class="sidebar-link active"><i class="bi bi-people"></i> Solicitudes</a>
    <a href="/admin/logout.php" class="sidebar-link"><i class="bi bi-box-arrow-left"></i> Cerrar Sesión</a>
</div>
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">👥 Solicitudes de Inscripción</div>
        <a href="/admin/index.php" class="btn btn-outline-secondary btn-sm rounded-pill">← Volver</a>
    </div>

    <div class="card-admin">
        <div class="d-flex gap-2 mb-4 flex-wrap">
            <a href="?filtro=all" class="btn btn-sm <?= $filtro==='all'?'btn-primary':'btn-outline-primary' ?> rounded-pill">Todas</a>
            <a href="?filtro=new" class="btn btn-sm <?= $filtro==='new'?'btn-warning':'btn-outline-warning' ?> rounded-pill">Nuevas</a>
            <a href="?filtro=in_progress" class="btn btn-sm <?= $filtro==='in_progress'?'btn-info':'btn-outline-info' ?> rounded-pill">En Proceso</a>
            <a href="?filtro=converted" class="btn btn-sm <?= $filtro==='converted'?'btn-success':'btn-outline-success' ?> rounded-pill">Convertidas</a>
            <a href="?filtro=junk" class="btn btn-sm <?= $filtro==='junk'?'btn-danger':'btn-outline-danger' ?> rounded-pill">Descartadas</a>
        </div>

        <?php if (empty($leads)): ?>
            <p class="text-muted">No hay solicitudes con este filtro.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light"><tr><th>Nombre</th><th>Teléfono</th><th>Email</th><th>Mensaje</th><th>Estado</th><th>Fecha</th><th>Cambiar Estado</th></tr></thead>
                    <tbody>
                    <?php foreach($leads as $l): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($l['parent_name']) ?></strong></td>
                            <td><?= htmlspecialchars($l['phone']) ?></td>
                            <td><?= htmlspecialchars($l['email']) ?></td>
                            <td><small><?= htmlspecialchars(substr($l['message'] ?? '', 0, 50)) ?><?= strlen($l['message'] ?? '') > 50 ? '...' : '' ?></small></td>
                            <td>
                                <?php
                                $badges = ['new'=>'warning','in_progress'=>'info','converted'=>'success','junk'=>'danger'];
                                $badge = $badges[$l['status']] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?= $badge ?>"><?= $l['status'] ?></span>
                            </td>
                            <td><small><?= date('d/m/Y', strtotime($l['created_at'])) ?></small></td>
                            <td>
                                <select class="form-select form-select-sm" style="width:140px; border-radius:8px;" onchange="location.href='?id=<?= $l['id'] ?>&status='+this.value+'&filtro=<?= $filtro ?>'">
                                    <option value="new" <?= $l['status']==='new'?'selected':'' ?>>Nuevo</option>
                                    <option value="in_progress" <?= $l['status']==='in_progress'?'selected':'' ?>>En Proceso</option>
                                    <option value="converted" <?= $l['status']==='converted'?'selected':'' ?>>Convertido</option>
                                    <option value="junk" <?= $l['status']==='junk'?'selected':'' ?>>Descartado</option>
                                </select>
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
