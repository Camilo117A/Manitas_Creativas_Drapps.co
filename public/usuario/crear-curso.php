<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: /login.php'); exit; }
require BASE_PATH . '/src/config/database.php';
$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $title      = trim($_POST['title'] ?? '');
    $desc       = trim($_POST['description'] ?? '');
    $category   = trim($_POST['category'] ?? '');
    $visibility = $_POST['visibility'] === 'private' ? 'private' : 'public';
    if (!$title) { $error = 'El título es obligatorio.'; }
    else {
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/','-',$title)) . '-' . time();
        $stmt = $pdo->prepare("INSERT INTO courses (title,slug,description,category,visibility,creator_id,status) VALUES (?,?,?,?,?,?,'active')");
        $stmt->execute([$title,$slug,$desc,$category,$visibility,$_SESSION['usuario']['id']]);
        header('Location: /usuario/index.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear curso - Manitas Creativas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Nunito',sans-serif;background:#F0EDFF;min-height:100vh;padding:2rem;}
        .card{border-radius:24px;padding:40px;max-width:600px;margin:0 auto;border:none;box-shadow:0 4px 24px rgba(0,0,0,.08);}
        .title{font-family:'Fredoka One',cursive;font-size:1.8rem;color:#6C48C5;margin-bottom:24px;}
        .form-control,.form-select{border-radius:12px;border:2px solid #eee;padding:12px 16px;font-family:'Nunito',sans-serif;}
        .form-control:focus,.form-select:focus{border-color:#6C48C5;box-shadow:0 0 0 4px rgba(108,72,197,.1);}
        .btn-save{background:linear-gradient(135deg,#6C48C5,#FF6B35);color:white;font-weight:800;padding:14px 40px;border-radius:50px;border:none;font-family:'Nunito',sans-serif;font-size:1rem;}
        .vis-card{border:2px solid #eee;border-radius:16px;padding:16px;cursor:pointer;transition:all .2s;}
        .vis-card.selected{border-color:#6C48C5;background:#F0EDFF;}
        a{color:#6C48C5;font-weight:700;text-decoration:none;}
    </style>
</head>
<body>
<div class="card">
    <div class="title">📚 Crear nuevo curso</div>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label fw-bold">Título del curso *</label>
            <input type="text" name="title" class="form-control" placeholder="Ej: Danza contemporánea para principiantes" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Categoría</label>
            <input type="text" name="category" class="form-control" placeholder="Ej: Danza, Arte, Música, Programación...">
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Descripción</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Describe de qué trata tu curso..."></textarea>
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold">Visibilidad</label>
            <div class="row g-2">
                <div class="col-6">
                    <label class="vis-card selected" id="card-pub" onclick="selectVis('public')">
                        <input type="radio" name="visibility" value="public" checked style="display:none">
                        <div style="font-size:1.5rem">🌐</div>
                        <div style="font-weight:800">Público</div>
                        <div style="font-size:.8rem;color:#777">Cualquiera puede verlo</div>
                    </label>
                </div>
                <div class="col-6">
                    <label class="vis-card" id="card-priv" onclick="selectVis('private')">
                        <input type="radio" name="visibility" value="private" style="display:none">
                        <div style="font-size:1.5rem">🔒</div>
                        <div style="font-weight:800">Privado</div>
                        <div style="font-size:.8rem;color:#777">Solo con invitación</div>
                    </label>
                </div>
            </div>
        </div>
        <div class="d-flex gap-3 align-items-center">
            <button type="submit" class="btn-save">Publicar curso</button>
            <a href="/usuario/index.php">← Cancelar</a>
        </div>
    </form>
</div>
<script>
function selectVis(v) {
    document.getElementById('card-pub').classList.toggle('selected', v==='public');
    document.getElementById('card-priv').classList.toggle('selected', v==='private');
}
</script>
</body></html>
