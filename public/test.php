<?php
define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/src/config/database.php';

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS id_usuarios (
        id_usuario int(11) NOT NULL AUTO_INCREMENT,
        nombres_usuarios varchar(100) NOT NULL,
        apellidos_usuarios varchar(100) NOT NULL,
        correo_usuarios varchar(255) NOT NULL UNIQUE,
        clave_usuarios varchar(255) NOT NULL,
        telefono_usuarios varchar(20) NOT NULL,
        estado_usuarios enum('activo','inactivo') NOT NULL DEFAULT 'activo',
        tipo_usuario enum('usuario','superadmin') NOT NULL DEFAULT 'usuario',
        primer_login tinyint(1) NOT NULL DEFAULT 1,
        fecha_creacion_usuarios timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (id_usuario)
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS crm_leads (
        id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        parent_name varchar(150) NOT NULL,
        phone varchar(30) NOT NULL,
        email varchar(100) NOT NULL,
        message text,
        status enum('new','in_progress','converted','junk') NOT NULL DEFAULT 'new',
        created_at timestamp DEFAULT current_timestamp(),
        PRIMARY KEY (id)
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS services (
        id int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        description text,
        schedule_info varchar(150),
        icon_class varchar(50),
        PRIMARY KEY (id)
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS news_events (
        id int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
        title varchar(200) NOT NULL,
        content longtext NOT NULL,
        post_type enum('news','event') NOT NULL DEFAULT 'news',
        published_at date NOT NULL,
        event_date datetime DEFAULT NULL,
        PRIMARY KEY (id)
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS testimonials (
        id int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
        author_name varchar(100) NOT NULL,
        author_role varchar(100) DEFAULT NULL,
        comment text NOT NULL,
        rating tinyint(3) UNSIGNED DEFAULT 5,
        PRIMARY KEY (id)
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS courses (
        id int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
        title varchar(150) NOT NULL,
        slug varchar(150) NOT NULL UNIQUE,
        description text,
        category varchar(100),
        visibility enum('public','private') NOT NULL DEFAULT 'public',
        creator_id int(11) DEFAULT NULL,
        status enum('active','inactive') NOT NULL DEFAULT 'active',
        created_at timestamp DEFAULT current_timestamp(),
        PRIMARY KEY (id)
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS course_enrollments (
        id int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
        course_id int(10) UNSIGNED NOT NULL,
        student_id int(11) NOT NULL,
        status enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
        enrolled_at timestamp DEFAULT current_timestamp(),
        PRIMARY KEY (id)
    )");

    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT IGNORE INTO id_usuarios 
        (nombres_usuarios, apellidos_usuarios, correo_usuarios, clave_usuarios, telefono_usuarios, estado_usuarios, tipo_usuario, primer_login)
        VALUES ('Admin', 'Manitas', 'admin@manitas.com', '$hash', '3001234567', 'activo', 'superadmin', 0)
    ");

    echo '<div style="font-family:sans-serif;padding:2rem">';
    echo '<h2 style="color:green">✅ Todo listo!</h2>';
    echo '<p>Admin: <strong>admin@manitas.com</strong> / <strong>admin123</strong></p>';
    echo '<p><a href="/">← Página principal</a> &nbsp; <a href="/login.php">Login</a></p>';
    echo '</div>';
} catch(Exception $e) {
    echo '<p style="color:red;font-family:sans-serif">❌ Error: ' . $e->getMessage() . '</p>';
}
?>