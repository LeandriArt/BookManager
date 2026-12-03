<?php
declare(strict_types=1);
date_default_timezone_set('America/Santo_Domingo');
require_once __DIR__ . '/../config/database.php';
spl_autoload_register(static function (string $class): void {
    if (in_array($class, ['Tienda', 'Titulo', 'Web', 'Validation'], true)) {
        require_once __DIR__ . '/../' . (in_array($class, ['Web', 'Validation'], true) ? 'includes' : 'models') . '/' . $class . '.php';
    }
});
Web::start();
try {
    $db = (new Database())->getConnection();
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(503);
    $pageTitle = 'Conectar base de datos';
    require __DIR__ . '/header.php';
    echo '<div class="card p-4"><h2>Falta conectar MySQL</h2><p>Importa database/dblibreria.sql y configura config/local.php siguiendo el README.</p></div>';
    require __DIR__ . '/footer.php';
    exit;
}
