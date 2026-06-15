<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'estudiante') {
    header('Location: /login.php');
    exit;
}

require BASE_PATH . '/src/config/database.php';

$usuario = $_SESSION['usuario'];

// Buscar cursos
$busqueda = trim($_GET['q'] ?? '');
$cursos = [];
try {
    if ($busqueda) {
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE status = 'active' AND (title LIKE ? OR description LIKE ? OR category LIKE ?) ORDER BY created_at DESC");
        $like = "%$busqueda%";
        $stmt->execute([$like, $like, $like]);
    } else {
        $stmt = $pdo->query("SELECT * FROM courses WHERE status = 'active' ORDER BY created_at DESC");
    }
    $cursos = $stmt->fetchAll();
} catch(Exception $e){}

// Mis inscripciones
$misInscripciones = [];
try {
    $stmt = $pdo->prepare("
        SELECT ce.*, c.title as curso_titulo, c.category
        FROM course_enrollments ce
        JOIN courses c ON c.id = ce.course_id
        WHERE ce.student_id = ?
        ORDER BY ce.enrolled_at DESC
    ");
    $stmt->execute([$usuario['id']]);
    $misInscripciones = $stmt->fetchAll();
} catch(Exception $e){}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Portal - Manitas Creativas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background: #F8F6FF; }
        .topnav { background: linear-gradient(135deg, #6C48C5, #764ba2); padding: 14px 0; }
        .topnav-brand { font-family: 'Fredoka One', cursive; font-size: 1.5rem; color: white; text-decoration: none; }
        .topnav-brand span { color: #FFD93D; }
        .welcome-bar { background: white; border-radius: 20px; padding: 24px 28px; margin-bottom: 28px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); display: flex; justify-content: space-between; align-items: center; }
        .welcome-name { font-family: 'Fredoka One', cursive; font-size: 1.6rem; color: #6C48C5; }
        .search-wrap { background: white; border-radius: 20px; padding: 24px 28px; margin-bottom: 28px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        .search-input { border-radius: 50px; border: 2px solid #e0d8ff; padding: 12px 24px; font-family: 'Nunito', sans-serif; font-weight: 600; width: 100%; font-size: 1rem; }
        .search-input:focus { border-color: #6C48C5; outline: none; box-shadow: 0 0 0 4px rgba(108,72,197,0.1); }
        .course-card { background: white; border-radius: 20px; padding: 24px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); height: 100%; transition: transform 0.3s; }
        .course-card:hover { transform: translateY(-6px); }
        .course-cat { display: inline-block; background: #EDE8FF; color: #6C48C5; border-radius: 50px; padding: 3px 14px; font-size: 0.78rem; font-weight: 800; margin-bottom: 12px; }
        .course-title { font-weight: 800; font-size: 1.05rem; margin-bottom: 10px; }
        .btn-inscribir { background: linear-gradient(135deg, #6C48C5, #FF6B35); color: white; font-weight: 800; padding: 8px 20px; border-radius: 50px; border: none; font-family: 'Nunito', sans-serif; font-size: 0.88rem; cursor: pointer; transition: all 0.3s; }
        .btn-inscribir:hover { transform: translateY(-2px); }
        .btn-inscribir:disabled { background: #ccc; cursor: not-allowed; transform: none; }
        .section-title { font-family: 'Fredoka One', cursive; font-size: 1.6rem; color: #2D2D2D; margin-bottom: 20px; }
        .section-title span { color: #6C48C5; }
        .card-section { background: white; border-radius: 20px; padding: 28px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); margin-bottom: 28px; }
        .status-badge { padding: 4px 14px; border-radius: 50px; font-size: 0.78rem; font-weight: 800; }
        .status-pending { background: #FFF3CD; color: #856404; }
        .status-approved { background: #D1FAE5; color: #065F46; }
        .status-rejected { background: #FEE2E2; color: #991B1B; }
        .btn-logout { background: rgba(255,255,255,0.2); color: white; border: 2px solid rgba(255,255,255,0.4); border-radius: 50px; padding: 6px 18px; font-weight: 700; font-family: 'Nunito', sans-serif; font-size: 0.88rem; text-decoration: none; }
    </style>
</head>
<body>
<nav class="topnav">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="/" class="topnav-brand">🎨 Manitas <span>Creativas</span></a>
        <div class="d-flex align-items-center gap-3">
            <span style="color:rgba(255,255,255,0.8); font-weight:600;">Hola, <?= htmlspecialchars($usuario['nombre']) ?></span>
            <a href="/admin/logout.php" class="btn-logout">Salir</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="welcome-bar">
        <div>
            <div class="welcome-name">¡Hola, <?= htmlspecialchars($usuario['nombre']) ?>! 👋</div>
            <div style="color:#888; font-weight:600;">Bienvenido a tu portal de aprendizaje</div>
        </div>
        <div style="font-size:3rem;">🎨</div>
    </div>

    <!-- Buscador -->
    <div class="search-wrap">
        <form method="GET">
            <div class="d-flex gap-3">
                <input type="text" name="q" class="search-input" placeholder="🔍 Buscar cursos por nombre, categoría..." value="<?= htmlspecialchars($busqueda) ?>">
                <button type="submit" style="background: linear-gradient(135deg, #6C48C5, #FF6B35); color:white; border:none; border-radius:50px; padding:12px 28px; font-weight:800; font-family:'Nunito',sans-serif; cursor:pointer; white-space:nowrap;">Buscar</button>
                <?php if ($busqueda): ?>
                    <a href="/estudiante/index.php" style="background:#eee; color:#555; border:none; border-radius:50px; padding:12px 20px; font-weight:700; font-family:'Nunito',sans-serif; text-decoration:none; white-space:nowrap;">✕ Limpiar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Cursos disponibles -->
    <h2 class="section-title">
        <?php if ($busqueda): ?>
            Resultados para "<span><?= htmlspecialchars($busqueda) ?></span>"
        <?php else: ?>
            Cursos <span>Disponibles</span>
        <?php endif; ?>
    </h2>

    <?php if (empty($cursos)): ?>
        <div class="card-section text-center py-5">
            <div style="font-size:3rem;">🔍</div>
            <p class="text-muted mt-3">No se encontraron cursos<?= $busqueda ? ' para "' . htmlspecialchars($busqueda) . '"' : '' ?>.</p>
        </div>
    <?php else: ?>
        <div class="row g-4 mb-5">
            <?php foreach($cursos as $c):
                // Verificar si ya está inscrito
                $yaInscrito = false;
                $estadoInscripcion = '';
                foreach($misInscripciones as $mi) {
                    if ($mi['course_id'] == $c['id']) {
                        $yaInscrito = true;
                        $estadoInscripcion = $mi['status'];
                        break;
                    }
                }
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="course-card">
                        <span class="course-cat"><?= htmlspecialchars($c['category'] ?? 'General') ?></span>
                        <div class="course-title"><?= htmlspecialchars($c['title']) ?></div>
                        <p style="color:#666; font-size:0.88rem; margin-bottom:16px;"><?= htmlspecialchars(substr($c['description'] ?? '', 0, 100)) ?><?= strlen($c['description'] ?? '') > 100 ? '...' : '' ?></p>
                        <?php if ($yaInscrito): ?>
                            <?php
                            $badgeClass = ['pending'=>'status-pending','approved'=>'status-approved','rejected'=>'status-rejected'][$estadoInscripcion] ?? 'status-pending';
                            $badgeText  = ['pending'=>'⏳ Pendiente','approved'=>'✅ Inscrito','rejected'=>'❌ Rechazado'][$estadoInscripcion] ?? 'Pendiente';
                            ?>
                            <span class="status-badge <?= $badgeClass ?>"><?= $badgeText ?></span>
                        <?php else: ?>
                            <form method="POST" action="/estudiante/inscribir.php">
                                <input type="hidden" name="course_id" value="<?= $c['id'] ?>">
                                <button type="submit" class="btn-inscribir">📝 Solicitar Inscripción</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Mis inscripciones -->
    <?php if (!empty($misInscripciones)): ?>
    <div class="card-section">
        <h2 class="section-title" style="font-size:1.3rem;">Mis <span>Inscripciones</span></h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Curso</th><th>Categoría</th><th>Estado</th><th>Fecha</th></tr></thead>
                <tbody>
                <?php foreach($misInscripciones as $mi): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($mi['curso_titulo']) ?></strong></td>
                        <td><span class="badge bg-primary"><?= htmlspecialchars($mi['category'] ?? '') ?></span></td>
                        <td>
                            <?php
                            $bc = ['pending'=>'warning','approved'=>'success','rejected'=>'danger'][$mi['status']] ?? 'secondary';
                            $bt = ['pending'=>'⏳ Pendiente','approved'=>'✅ Aprobado','rejected'=>'❌ Rechazado'][$mi['status']] ?? $mi['status'];
                            ?>
                            <span class="badge bg-<?= $bc ?>"><?= $bt ?></span>
                        </td>
                        <td><small><?= date('d/m/Y', strtotime($mi['enrolled_at'])) ?></small></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
