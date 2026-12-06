<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../modelo/ConexionDB.php';

try {
    $db = ConexionDB::getConexion();
    $db->query('SELECT id_contenido, titulo, genero, anio, duracion_min, imagen_url, estado, video_url, version FROM contenido LIMIT 0');
    $db->query('SELECT id, rol, verificado FROM cliente LIMIT 0');

    if ((int) $db->query('SELECT COUNT(*) FROM contenido WHERE anio IS NULL')->fetchColumn() > 0) {
        fwrite(STDERR, "Preflight failed: contenido tiene años pendientes; aplique la migración antes de abrir la web.\n");
        exit(1);
    }
} catch (Throwable $e) {
    fwrite(STDERR, 'Preflight failed: API 0.1 schema or connection check failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

echo "API schema: OK", PHP_EOL;
