<?php
define('BASE_PATH', dirname(__DIR__, 2));
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'superadmin') {
    header('Location: /login.php'); exit;
}
require BASE_PATH . '/src/config/database.php';

$stats = ['usuarios'=>0,'cursos'=>0,'leads'=>0,'inscripciones'=>0];
if ($pdo) {
    $stats['usuarios']     = $pdo->query("SELECT COUNT(*) FROM id_usuarios WHERE tipo_usuario='usuario'")->fetchColumn();
    $stats['cursos']       = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
    $stats['leads']        = $pdo->query("SELECT COUNT(*) FROM crm_leads")->fetchColumn();
    $stats['inscripciones']= $pdo->query("SELECT COUNT(*) FROM course_enrollments WHERE status='pending'")->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Manitas Creativas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Nunito',sans-serif;background:#1a1a2e;color:#eee;display:flex;min-height:100vh;}
        .sidebar{width:220px;background:#16213e;padding:24px 16px;position:fixed;height:100vh;overflow-y:auto;}
        .sidebar .brand{font-family:'Fredoka One',cursive;font-size:1.3rem;color:#fff;margin-bottom:4px;}
        .sidebar .brand span{color:#FFD93D;}
        .sidebar .badge-admin{background:#FF6B35;color:white;font-size:.7rem;border-radius:50px;padding:2px 10px;font-weight:800;}
        .sidebar hr{border-color:rgba(255,255,255,.1);margin:16px 0;}
        .sidebar a{display:flex;align-items:center;gap:8px;color:rgba(255,255,255,.7);text-decoration:none;padding:10px 12px;border-radius:10px;font-weight:700;font-size:.88rem;margin-bottom:4px;}
        .sidebar a:hover,.sidebar a.active{background:rgba(255,255,255,.1);color:white;}
        .sidebar a.danger{color:#ff6b6b;}
        .main{margin-left:220px;padding:32px;flex:1;}
        .page-title{font-family:'Fredoka One',cursive;font-size:2rem;color:#fff;margin-bottom:8px;}
        .stat-card{background:#16213e;border-radius:16px;padding:24px;border:1px solid rgba(255,255,255,.06);}
        .stat-num{font-family:'Fredoka One',cursive;font-size:2.2rem;color:#FFD93D;}
        .stat-label{color:rgba(255,255,255,.5);font-size:.85rem;}
        .menu-card{background:#16213e;border-radius:16px;padding:24px;border:1px solid rgba(255,255,255,.06);text-decoration:none;display:block;transition:all .2s;}
        .menu-card:hover{background:#1e2d4e;transform:translateY(-4px);}
        .menu-icon{font-size:2rem;margin-bottom:12px;}
        .menu-title{color:white;font-weight:800;font-size:1rem;}
        .menu-desc{color:rgba(255,255,255,.5);font-size:.82rem;margin-top:4px;}
        .alert-pending{background:#FF6B35;color:white;border-radius:50px;font-size:.7rem;padding:2px 8px;font-weight:800;margin-left:auto;}
    </style>
</head>
<body>
<div class="sidebar">
    <div class="brand">🎨 Manitas <span>Creativas</span></div>
    <div class="badge-admin">⚙️ Super Admin</div>
    <hr>
    <a href="/admin/index.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/admin/cursos-mod.php"><i class="bi bi-collection-play"></i> Moderar cursos</a>
    <a href="/admin/usuarios-mod.php"><i class="bi bi-people"></i> Usuarios</a>
    <a href="/admin/inscripciones.php"><i class="bi bi-check-circle"></i> Inscripciones <span class="alert-pending"><?= $stats['inscripciones'] ?></span></a>
    <a href="/admin/leads.php"><i class="bi bi-envelope"></i> Solicitudes</a>
    <a href="/admin/services.php"><i class="bi bi-grid"></i> Servicios</a>
    <a href="/admin/news.php"><i class="bi bi-newspaper"></i> Noticias</a>
    <hr>
    <a href="/usuario/index.php"><i class="bi bi-person-circle"></i> Mi portal</a>
    <a href="/admin/logout.php" class="danger"><i class="bi bi-box-arrow-right"></i> Salir</a>
</div>
<div class="main">
    <div class="page-title">Dashboard</div>
    <p style="color:rgba(255,255,255,.5);margin-bottom:32px">Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></p>
    
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?= $stats['usuarios'] ?></div><div class="stat-label">Usuarios registrados</div></div></div>
        <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?= $stats['cursos'] ?></div><div class="stat-label">Cursos creados</div></div></div>
        <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?= $stats['leads'] ?></div><div class="stat-label">Solicitudes recibidas</div></div></div>
        <div class="col-md-3"><div class="stat-card"><div class="stat-num" style="color:#FF6B35"><?= $stats['inscripciones'] ?></div><div class="stat-label">Inscripciones pendientes</div></div></div>
    </div>

    <div class="row g-3">
        <div class="col-md-4"><a href="/admin/cursos-mod.php" class="menu-card"><div class="menu-icon">🎬</div><div class="menu-title">Moderar cursos</div><div class="menu-desc">Eliminar, restringir o advertir cursos</div></a></div>
        <div class="col-md-4"><a href="/admin/usuarios-mod.php" class="menu-card"><div class="menu-icon">👥</div><div class="menu-title">Gestionar usuarios</div><div class="menu-desc">Activar, desactivar, ver actividad</div></a></div>
        <div class="col-md-4"><a href="/admin/inscripciones.php" class="menu-card"><div class="menu-icon">✅</div><div class="menu-title">Inscripciones</div><div class="menu-desc"><?= $stats['inscripciones'] ?> pendientes de aprobación</div></a></div>
        <div class="col-md-4"><a href="/admin/leads.php" class="menu-card"><div class="menu-icon">📬</div><div class="menu-title">Solicitudes</div><div class="menu-desc">Formularios de contacto recibidos</div></a></div>
        <div class="col-md-4"><a href="/admin/services.php" class="menu-card"><div class="menu-icon">🎨</div><div class="menu-title">Servicios</div><div class="menu-desc">Gestionar servicios de la página</div></a></div>
        <div class="col-md-4"><a href="/admin/news.php" class="menu-card"><div class="menu-icon">📰</div><div class="menu-title">Noticias y Eventos</div><div class="menu-desc">Publicar noticias en la página</div></a></div>
    </div>
</div>
</body></html>
