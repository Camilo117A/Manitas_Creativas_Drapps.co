<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'superadmin') { header('Location: /login.php'); exit; }
require BASE_PATH . '/src/config/database.php';

$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $accion = $_POST['accion'] ?? 'crear';
    if ($accion === 'eliminar') {
        $pdo->prepare("DELETE FROM news_events WHERE id=?")->execute([(int)$_POST['id']]);
        $success = 'Publicación eliminada.';
    } else {
        $title      = trim($_POST['title'] ?? '');
        $content    = trim($_POST['content'] ?? '');
        $post_type  = $_POST['post_type'] === 'event' ? 'event' : 'news';
        $published  = $_POST['published_at'] ?? date('Y-m-d');
        $event_date = !empty($_POST['event_date']) ? $_POST['event_date'] : null;
        if (!$title || !$content) {
            $error = 'Título y contenido son obligatorios.';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO news_events (title,content,post_type,published_at,event_date) VALUES (?,?,?,?,?)");
                $stmt->execute([$title,$content,$post_type,$published,$event_date]);
                $success = '¡Publicación creada!';
            } catch(Exception $e) {
                // Si event_date no existe, insertar sin ella
                $stmt = $pdo->prepare("INSERT INTO news_events (title,content,post_type,published_at) VALUES (?,?,?,?)");
                $stmt->execute([$title,$content,$post_type,$published]);
                $success = '¡Publicación creada!';
            }
        }
    }
}
$noticias = $pdo ? $pdo->query("SELECT * FROM news_events ORDER BY published_at DESC")->fetchAll() : [];
?>
<!DOCTYPE html><html lang="es"><head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noticias y Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Nunito',sans-serif;background:#1a1a2e;color:#eee;padding:32px;}
        .card{background:#16213e;border-radius:16px;padding:28px;border:1px solid rgba(255,255,255,.06);margin-bottom:24px;}
        .title{font-family:'Fredoka One',cursive;font-size:1.8rem;color:#fff;margin-bottom:24px;}
        .form-control,.form-select{background:#0f3460;border:1px solid rgba(255,255,255,.1);color:#eee;border-radius:12px;padding:12px 16px;font-family:'Nunito',sans-serif;}
        .form-control:focus,.form-select:focus{border-color:#6C48C5;box-shadow:none;background:#0f3460;color:#eee;}
        .form-label{color:rgba(255,255,255,.7);font-weight:700;}
        .btn-pub{background:linear-gradient(135deg,#6C48C5,#FF6B35);color:white;font-weight:800;padding:12px 32px;border-radius:50px;border:none;font-family:'Nunito',sans-serif;}
        .table{color:#eee;}.table thead{background:rgba(255,255,255,.05);}
        .btn-del{background:#c0392b;color:white;border:none;border-radius:8px;padding:4px 12px;font-size:.8rem;font-weight:700;cursor:pointer;}
        a{color:#FFD93D;text-decoration:none;font-weight:700;}
    </style>
</head><body>
<a href="/admin/index.php">← Dashboard</a>
<div class="title mt-3">📰 Noticias y Eventos</div>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<div class="card">
    <h5 style="font-weight:800;margin-bottom:20px">+ Nueva publicación</h5>
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Título *</label><input type="text" name="title" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Tipo</label>
                <select name="post_type" class="form-select"><option value="news">📰 Noticia</option><option value="event">🗓 Evento</option></select>
            </div>
            <div class="col-md-6"><label class="form-label">Fecha de publicación *</label><input type="date" name="published_at" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
            <div class="col-md-6"><label class="form-label">Fecha del evento (si aplica)</label><input type="datetime-local" name="event_date" class="form-control"></div>
            <div class="col-12"><label class="form-label">Contenido *</label><textarea name="content" class="form-control" rows="4" required></textarea></div>
            <div class="col-12"><button type="submit" class="btn-pub">Publicar</button></div>
        </div>
    </form>
</div>
<div class="card">
    <h5 style="font-weight:800;margin-bottom:16px">Publicaciones</h5>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Título</th><th>Tipo</th><th>Fecha</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($noticias as $n): ?>
            <tr>
                <td style="font-weight:700"><?= htmlspecialchars($n['title']) ?></td>
                <td><?= $n['post_type']==='event'?'🗓 Evento':'📰 Noticia' ?></td>
                <td style="color:rgba(255,255,255,.5)"><?= $n['published_at'] ?></td>
                <td><form method="POST" onsubmit="return confirm('¿Eliminar?')"><input type="hidden" name="id" value="<?= $n['id'] ?>"><input type="hidden" name="accion" value="eliminar"><button class="btn-del">Eliminar</button></form></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($noticias)): ?><tr><td colspan="4" style="text-align:center;color:rgba(255,255,255,.4)">No hay publicaciones</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body></html>
