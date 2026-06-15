<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: /login.php'); exit; }
require BASE_PATH . '/src/config/database.php';

$uid = $_SESSION['usuario']['id'];
$nombre = $_SESSION['usuario']['nombre'];

// Mis cursos creados
$misCursos = [];
if ($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE creator_id = ? ORDER BY created_at DESC");
    $stmt->execute([$uid]);
    $misCursos = $stmt->fetchAll();
}

// Mis inscripciones
$misInscrip = [];
if ($pdo) {
    $stmt = $pdo->prepare("SELECT ce.*, c.title, c.category FROM course_enrollments ce JOIN courses c ON c.id = ce.course_id WHERE ce.student_id = ? ORDER BY ce.enrolled_at DESC");
    $stmt->execute([$uid]);
    $misInscrip = $stmt->fetchAll();
}

// Todos los cursos públicos (para buscar)
$busqueda = trim($_GET['q'] ?? '');
$cursos = [];
if ($pdo) {
    if ($busqueda) {
        $stmt = $pdo->prepare("SELECT c.*, u.nombres_usuarios as creador FROM courses c LEFT JOIN id_usuarios u ON u.id_usuario = c.creator_id WHERE c.visibility = 'public' AND c.status = 'active' AND (c.title LIKE ? OR c.category LIKE ?) ORDER BY c.created_at DESC");
        $stmt->execute(["%$busqueda%", "%$busqueda%"]);
    } else {
        $stmt = $pdo->query("SELECT c.*, u.nombres_usuarios as creador FROM courses c LEFT JOIN id_usuarios u ON u.id_usuario = c.creator_id WHERE c.visibility = 'public' AND c.status = 'active' ORDER BY c.created_at DESC LIMIT 12");
    }
    $cursos = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Panel - Manitas Creativas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Nunito',sans-serif;background:#F0EDFF;color:#2D2D2D;}
        .topbar{background:white;padding:14px 0;box-shadow:0 2px 12px rgba(0,0,0,.06);position:sticky;top:0;z-index:100;}
        .topbar .brand{font-family:'Fredoka One',cursive;font-size:1.5rem;color:#6C48C5;text-decoration:none;}
        .topbar .brand span{color:#FF6B35;}
        .topbar a{color:#555;text-decoration:none;font-weight:700;font-size:.9rem;}
        .topbar a:hover{color:#6C48C5;}
        .sidebar{width:240px;background:white;min-height:calc(100vh - 60px);padding:24px 16px;border-right:1px solid #eee;position:fixed;top:60px;}
        .sidebar .avatar{width:56px;height:56px;background:linear-gradient(135deg,#6C48C5,#FF6B35);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:1.4rem;font-weight:800;margin:0 auto 12px;}
        .sidebar .user-name{text-align:center;font-weight:800;font-size:.95rem;margin-bottom:4px;}
        .sidebar .user-role{text-align:center;font-size:.78rem;color:#888;margin-bottom:20px;}
        .sidebar .nav-link{padding:10px 14px;border-radius:12px;font-weight:700;font-size:.88rem;color:#555;margin-bottom:4px;display:flex;align-items:center;gap:8px;}
        .sidebar .nav-link:hover,.sidebar .nav-link.active{background:#F0EDFF;color:#6C48C5;}
        .main{margin-left:240px;padding:32px;}
        .section-title{font-family:'Fredoka One',cursive;font-size:1.6rem;color:#6C48C5;margin-bottom:20px;}
        .card-curso{background:white;border-radius:16px;padding:20px;box-shadow:0 2px 12px rgba(0,0,0,.06);transition:transform .2s;}
        .card-curso:hover{transform:translateY(-4px);}
        .badge-cat{background:#EDE8FF;color:#6C48C5;border-radius:50px;padding:3px 12px;font-size:.75rem;font-weight:800;}
        .badge-pub{background:#E8F7EF;color:#2E7D52;border-radius:50px;padding:3px 12px;font-size:.75rem;font-weight:800;}
        .badge-priv{background:#FFF0E8;color:#E25C1A;border-radius:50px;padding:3px 12px;font-size:.75rem;font-weight:800;}
        .search-bar{background:white;border-radius:50px;padding:10px 20px;display:flex;align-items:center;gap:12px;box-shadow:0 2px 12px rgba(0,0,0,.06);margin-bottom:24px;}
        .search-bar input{border:none;outline:none;font-family:'Nunito',sans-serif;font-size:1rem;flex:1;}
        .btn-primary-mc{background:linear-gradient(135deg,#6C48C5,#FF6B35);color:white;border:none;border-radius:50px;padding:10px 24px;font-weight:800;font-family:'Nunito',sans-serif;cursor:pointer;}
        .btn-create{background:#6C48C5;color:white;border:none;border-radius:12px;padding:10px 20px;font-weight:800;font-family:'Nunito',sans-serif;cursor:pointer;font-size:.88rem;text-decoration:none;display:inline-block;}
        .empty{text-align:center;padding:40px;color:#aaa;}
        .stat-card{background:white;border-radius:16px;padding:20px 24px;box-shadow:0 2px 12px rgba(0,0,0,.06);}
        .stat-num{font-family:'Fredoka One',cursive;font-size:2rem;color:#6C48C5;}
        .tab-btn{background:none;border:none;font-family:'Nunito',sans-serif;font-weight:700;font-size:.95rem;color:#888;padding:8px 20px;border-bottom:3px solid transparent;cursor:pointer;}
        .tab-btn.active{color:#6C48C5;border-bottom-color:#6C48C5;}
    </style>
</head>
<body>
<!-- Topbar -->
<div class="topbar">
    <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
        <a href="/" class="brand">🎨 Manitas <span>Creativas</span></a>
        <div class="d-flex gap-3 align-items-center">
            <a href="/">← Sitio principal</a>
            <?php if ($_SESSION['usuario']['tipo'] === 'superadmin'): ?>
                <a href="/admin/index.php">⚙️ Admin</a>
            <?php endif; ?>
            <a href="/usuario/logout.php" style="color:#e55;">Salir</a>
        </div>
    </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <div class="avatar"><?= strtoupper(substr($nombre,0,1)) ?></div>
    <div class="user-name"><?= htmlspecialchars($nombre) ?></div>
    <div class="user-role">Creador & Participante</div>
    <a href="#explorar" class="nav-link active" onclick="showTab('explorar')"><i class="bi bi-compass"></i> Explorar cursos</a>
    <a href="#mis-cursos" class="nav-link" onclick="showTab('miscursos')"><i class="bi bi-collection-play"></i> Mis cursos</a>
    <a href="#inscripciones" class="nav-link" onclick="showTab('inscripciones')"><i class="bi bi-bookmark-check"></i> Mis inscripciones</a>
    <a href="/usuario/crear-curso.php" class="nav-link" style="background:#6C48C5;color:white;margin-top:12px;"><i class="bi bi-plus-circle"></i> Crear curso</a>
</div>

<!-- Main -->
<div class="main">
    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-num"><?= count($misCursos) ?></div>
                <div style="font-size:.85rem;color:#888">Cursos creados</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-num"><?= count($misInscrip) ?></div>
                <div style="font-size:.85rem;color:#888">Inscripciones</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-num"><?= count($cursos) ?></div>
                <div style="font-size:.85rem;color:#888">Cursos disponibles</div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mb-4">
        <button class="tab-btn active" id="tab-explorar" onclick="showTab('explorar')">🔍 Explorar</button>
        <button class="tab-btn" id="tab-miscursos" onclick="showTab('miscursos')">📚 Mis cursos</button>
        <button class="tab-btn" id="tab-inscripciones" onclick="showTab('inscripciones')">✅ Inscripciones</button>
    </div>

    <!-- Tab: Explorar -->
    <div id="panel-explorar">
        <form method="GET" class="search-bar">
            <i class="bi bi-search" style="color:#aaa"></i>
            <input type="text" name="q" placeholder="Buscar cursos por nombre o categoría..." value="<?= htmlspecialchars($busqueda) ?>">
            <button type="submit" class="btn-primary-mc">Buscar</button>
        </form>
        <div class="row g-3">
            <?php if (empty($cursos)): ?>
                <div class="empty"><i class="bi bi-emoji-neutral" style="font-size:2rem"></i><br>No hay cursos disponibles aún.</div>
            <?php else: ?>
                <?php foreach ($cursos as $c): ?>
                <div class="col-md-4">
                    <div class="card-curso">
                        <?php if ($c['category']): ?><span class="badge-cat"><?= htmlspecialchars($c['category']) ?></span><?php endif; ?>
                        <h5 style="margin:12px 0 6px;font-weight:800"><?= htmlspecialchars($c['title']) ?></h5>
                        <p style="font-size:.85rem;color:#777;margin-bottom:12px"><?= htmlspecialchars(substr($c['description']??'',0,80)) ?>...</p>
                        <?php if ($c['creador']): ?><small style="color:#aaa">Por <?= htmlspecialchars($c['creador']) ?></small><?php endif; ?>
                        <div class="mt-3">
                            <a href="/usuario/inscribir.php?curso=<?= $c['id'] ?>" class="btn-create" style="background:linear-gradient(135deg,#6C48C5,#FF6B35);font-size:.8rem;padding:8px 16px;">Inscribirme</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tab: Mis cursos -->
    <div id="panel-miscursos" style="display:none">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title" style="margin-bottom:0">Mis cursos</div>
            <a href="/usuario/crear-curso.php" class="btn-create">+ Crear nuevo curso</a>
        </div>
        <div class="row g-3">
            <?php if (empty($misCursos)): ?>
                <div class="empty"><i class="bi bi-collection-play" style="font-size:2rem"></i><br>Aún no has creado ningún curso.<br><a href="/usuario/crear-curso.php" style="color:#6C48C5">Crea tu primer curso →</a></div>
            <?php else: ?>
                <?php foreach ($misCursos as $c): ?>
                <div class="col-md-4">
                    <div class="card-curso">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <?php if ($c['category']): ?><span class="badge-cat"><?= htmlspecialchars($c['category']) ?></span><?php endif; ?>
                            <span class="<?= $c['visibility']==='public'?'badge-pub':'badge-priv' ?>"><?= $c['visibility']==='public'?'🌐 Público':'🔒 Privado' ?></span>
                        </div>
                        <h5 style="font-weight:800;margin:8px 0"><?= htmlspecialchars($c['title']) ?></h5>
                        <p style="font-size:.85rem;color:#777"><?= htmlspecialchars(substr($c['description']??'',0,80)) ?>...</p>
                        <small style="color:#aaa"><?= date('d M Y', strtotime($c['created_at'])) ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tab: Inscripciones -->
    <div id="panel-inscripciones" style="display:none">
        <div class="section-title">Mis inscripciones</div>
        <?php if (empty($misInscrip)): ?>
            <div class="empty"><i class="bi bi-bookmark" style="font-size:2rem"></i><br>Aún no te has inscrito a ningún curso.</div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table" style="background:white;border-radius:16px;overflow:hidden">
                <thead style="background:#F0EDFF"><tr><th>Curso</th><th>Categoría</th><th>Estado</th><th>Fecha</th></tr></thead>
                <tbody>
                    <?php foreach ($misInscrip as $i): ?>
                    <tr>
                        <td style="font-weight:700"><?= htmlspecialchars($i['title']) ?></td>
                        <td><span class="badge-cat"><?= htmlspecialchars($i['category']??'') ?></span></td>
                        <td><?php
                            $s=$i['status'];
                            $col=$s==='approved'?'badge-pub':($s==='rejected'?'badge-priv':'badge-cat');
                            $lbl=$s==='approved'?'✅ Aprobado':($s==='rejected'?'❌ Rechazado':'⏳ Pendiente');
                            echo "<span class='$col'>$lbl</span>";
                        ?></td>
                        <td style="color:#aaa;font-size:.85rem"><?= date('d M Y', strtotime($i['enrolled_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function showTab(tab) {
    ['explorar','miscursos','inscripciones'].forEach(t => {
        document.getElementById('panel-'+t).style.display = t===tab?'block':'none';
        document.getElementById('tab-'+t).classList.toggle('active', t===tab);
    });
}
</script>
</body></html>
