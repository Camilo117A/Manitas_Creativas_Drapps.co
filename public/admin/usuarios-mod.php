<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'superadmin') { header('Location: /login.php'); exit; }
require BASE_PATH . '/src/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $id     = (int)($_POST['id'] ?? 0);
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'desactivar') {
        $pdo->prepare("UPDATE id_usuarios SET estado_usuarios='inactivo' WHERE id_usuario=?")->execute([$id]);
    } elseif ($accion === 'activar') {
        $pdo->prepare("UPDATE id_usuarios SET estado_usuarios='activo' WHERE id_usuario=?")->execute([$id]);
    }
    header('Location: /admin/usuarios-mod.php'); exit;
}

$usuarios = $pdo ? $pdo->query("SELECT *, (SELECT COUNT(*) FROM courses WHERE creator_id=id_usuario) as n_cursos FROM id_usuarios ORDER BY fecha_creacion_usuarios DESC")->fetchAll() : [];
?>
<!DOCTYPE html><html lang="es"><head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Nunito',sans-serif;background:#1a1a2e;color:#eee;padding:32px;}
        .card{background:#16213e;border-radius:16px;padding:24px;border:1px solid rgba(255,255,255,.06);}
        .title{font-family:'Fredoka One',cursive;font-size:1.8rem;color:#fff;margin-bottom:24px;}
        .table{color:#eee;}.table thead{background:rgba(255,255,255,.05);}
        .badge-ok{background:#2E7D52;color:white;border-radius:50px;padding:3px 12px;font-size:.75rem;font-weight:800;}
        .badge-off{background:#7f3f00;color:white;border-radius:50px;padding:3px 12px;font-size:.75rem;font-weight:800;}
        .badge-sa{background:#6C48C5;color:white;border-radius:50px;padding:3px 12px;font-size:.75rem;font-weight:800;}
        .btn-sm{font-family:'Nunito',sans-serif;font-weight:700;border-radius:8px;border:none;padding:4px 12px;font-size:.8rem;cursor:pointer;}
        a{color:#FFD93D;text-decoration:none;font-weight:700;}
    </style>
</head><body>
<a href="/admin/index.php">← Dashboard</a>
<div class="title mt-3">👥 Gestionar usuarios</div>
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Nombre</th><th>Correo</th><th>Tipo</th><th>Cursos</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($usuarios as $u): ?>
            <tr>
                <td style="font-weight:700"><?= htmlspecialchars($u['nombres_usuarios'].' '.$u['apellidos_usuarios']) ?></td>
                <td style="color:rgba(255,255,255,.6);font-size:.85rem"><?= htmlspecialchars($u['correo_usuarios']) ?></td>
                <td><?= $u['tipo_usuario']==='superadmin' ? '<span class="badge-sa">Super Admin</span>' : '<span style="color:rgba(255,255,255,.5);font-size:.82rem">Usuario</span>' ?></td>
                <td style="color:rgba(255,255,255,.6)"><?= $u['n_cursos'] ?></td>
                <td><?= $u['estado_usuarios']==='activo' ? '<span class="badge-ok">Activo</span>' : '<span class="badge-off">Inactivo</span>' ?></td>
                <td>
                    <?php if ($u['tipo_usuario'] !== 'superadmin'): ?>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="id" value="<?= $u['id_usuario'] ?>">
                        <?php if ($u['estado_usuarios']==='activo'): ?>
                            <input type="hidden" name="accion" value="desactivar">
                            <button class="btn-sm" style="background:#FF6B35;color:white">Desactivar</button>
                        <?php else: ?>
                            <input type="hidden" name="accion" value="activar">
                            <button class="btn-sm" style="background:#2E7D52;color:white">Activar</button>
                        <?php endif; ?>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body></html>
