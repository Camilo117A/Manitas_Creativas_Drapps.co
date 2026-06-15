<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'superadmin') { header('Location: /login.php'); exit; }
require BASE_PATH . '/src/config/database.php';

// Acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $id     = (int)($_POST['id'] ?? 0);
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'eliminar') {
        $pdo->prepare("DELETE FROM courses WHERE id = ?")->execute([$id]);
    } elseif ($accion === 'desactivar') {
        $pdo->prepare("UPDATE courses SET status='inactive' WHERE id = ?")->execute([$id]);
    } elseif ($accion === 'activar') {
        $pdo->prepare("UPDATE courses SET status='active' WHERE id = ?")->execute([$id]);
    }
    header('Location: /admin/cursos-mod.php'); exit;
}

$cursos = $pdo ? $pdo->query("SELECT c.*, u.nombres_usuarios as creador FROM courses c LEFT JOIN id_usuarios u ON u.id_usuario = c.creator_id ORDER BY c.created_at DESC")->fetchAll() : [];
?>
<!DOCTYPE html><html lang="es"><head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moderar cursos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Nunito',sans-serif;background:#1a1a2e;color:#eee;padding:32px;}
        .card{background:#16213e;border-radius:16px;padding:24px;border:1px solid rgba(255,255,255,.06);}
        .title{font-family:'Fredoka One',cursive;font-size:1.8rem;color:#fff;margin-bottom:24px;}
        .table{color:#eee;}
        .table thead{background:rgba(255,255,255,.05);}
        .badge-active{background:#2E7D52;color:white;border-radius:50px;padding:3px 12px;font-size:.75rem;font-weight:800;}
        .badge-inactive{background:#7f3f00;color:white;border-radius:50px;padding:3px 12px;font-size:.75rem;font-weight:800;}
        .btn-sm{font-family:'Nunito',sans-serif;font-weight:700;border-radius:8px;border:none;padding:4px 12px;font-size:.8rem;cursor:pointer;}
        a{color:#FFD93D;text-decoration:none;font-weight:700;}
    </style>
</head><body>
<a href="/admin/index.php">← Dashboard</a>
<div class="title mt-3">🎬 Moderar cursos</div>
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Título</th><th>Creador</th><th>Categoría</th><th>Visibilidad</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($cursos as $c): ?>
            <tr>
                <td style="font-weight:700"><?= htmlspecialchars($c['title']) ?></td>
                <td style="color:rgba(255,255,255,.6)"><?= htmlspecialchars($c['creador'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($c['category'] ?? '') ?></td>
                <td><?= $c['visibility'] === 'public' ? '🌐 Público' : '🔒 Privado' ?></td>
                <td><?= $c['status']==='active' ? '<span class="badge-active">Activo</span>' : '<span class="badge-inactive">Inactivo</span>' ?></td>
                <td>
                    <form method="POST" style="display:inline" onsubmit="return confirm('¿Confirmas esta acción?')">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <?php if ($c['status']==='active'): ?>
                            <input type="hidden" name="accion" value="desactivar">
                            <button class="btn-sm" style="background:#FF6B35;color:white">Desactivar</button>
                        <?php else: ?>
                            <input type="hidden" name="accion" value="activar">
                            <button class="btn-sm" style="background:#2E7D52;color:white">Activar</button>
                        <?php endif; ?>
                    </form>
                    <form method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar permanentemente?')">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <input type="hidden" name="accion" value="eliminar">
                        <button class="btn-sm" style="background:#c0392b;color:white">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($cursos)): ?><tr><td colspan="6" style="text-align:center;color:rgba(255,255,255,.4)">No hay cursos aún</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body></html>
