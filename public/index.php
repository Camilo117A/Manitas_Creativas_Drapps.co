<?php
define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/src/config/database.php';

include BASE_PATH . '/src/views/layouts/header.php';
include BASE_PATH . '/src/views/layouts/main.php';
include BASE_PATH . '/src/views/layouts/footer.php';
?>
