<?php
function runMigrations($pdo) {
    if (!$pdo) return;
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS crm_leads (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            parent_name varchar(150) NOT NULL,
            phone varchar(30) NOT NULL,
            email varchar(100) NOT NULL,
            message text,
            target_level_id int(10) UNSIGNED DEFAULT NULL,
            status enum('new','in_progress','converted','junk') NOT NULL DEFAULT 'new',
            created_at timestamp DEFAULT current_timestamp(),
            PRIMARY KEY (id)
        )");

        $pdo->exec("CREATE TABLE IF NOT EXISTS id_usuarios (
            id_usuario int(11) NOT NULL AUTO_INCREMENT,
            nombres_usuarios varchar(100) NOT NULL,
            apellidos_usuarios varchar(100) NOT NULL,
            correo_usuarios varchar(255) NOT NULL UNIQUE,
            clave_usuarios varchar(255) NOT NULL,
            telefono_usuarios varchar(20) NOT NULL,
            estado_usuarios enum('activo','inactivo') NOT NULL DEFAULT 'activo',
            fecha_creacion_usuarios timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (id_usuario)
        )");

        $pdo->exec("CREATE TABLE IF NOT EXISTS courses (
            id int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            title varchar(150) NOT NULL,
            slug varchar(150) NOT NULL UNIQUE,
            description text,
            category varchar(100),
            cover_image varchar(255),
            instructor_id int(11),
            status enum('active','inactive') NOT NULL DEFAULT 'active',
            created_at timestamp DEFAULT current_timestamp(),
            PRIMARY KEY (id)
        )");

        $pdo->exec("CREATE TABLE IF NOT EXISTS course_content (
            id int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            course_id int(10) UNSIGNED NOT NULL,
            title varchar(200) NOT NULL,
            content_type enum('video','text','image','file') NOT NULL DEFAULT 'text',
            content longtext,
            video_url varchar(255),
            order_num int(5) DEFAULT 0,
            created_at timestamp DEFAULT current_timestamp(),
            PRIMARY KEY (id)
        )");

        $pdo->exec("CREATE TABLE IF NOT EXISTS course_enrollments (
            id int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            course_id int(10) UNSIGNED NOT NULL,
            student_name varchar(150) NOT NULL,
            student_email varchar(100) NOT NULL,
            enrolled_at timestamp DEFAULT current_timestamp(),
            PRIMARY KEY (id)
        )");

    } catch (Exception $e) {
        error_log('Migration error: ' . $e->getMessage());
    }
}
