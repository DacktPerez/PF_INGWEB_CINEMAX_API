<?php
declare(strict_types=1);

ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');

function enviar(int $status, array $body = []): never
{
    http_response_code($status);
    if ($status !== 204) {
        echo json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }
    exit;
}

function errorApi(int $status, string $code, string $message, array $details = []): never
{
    $error = compact('code', 'message');
    if ($details) {
        $error['details'] = $details;
    }
    enviar($status, ['success' => false, 'error' => $error]);
}

set_exception_handler(static function (Throwable $e): void {
    error_log((string) $e);
    errorApi(500, 'INTERNAL_ERROR', 'Error interno.');
});
register_shutdown_function(static function (): void {
    $e = error_get_last();
    if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        errorApi(500, 'INTERNAL_ERROR', 'Error interno.');
    }
});
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/validacion.php';

$base = dirname($_SERVER['SCRIPT_NAME']) . '/v1';
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$ruta = $path === $_SERVER['SCRIPT_NAME'] ? ($_GET['ruta'] ?? '') :
    (str_starts_with($path, $base . '/') ? substr($path, strlen($base) + 1) : '');
if (!is_string($ruta) || !preg_match('~^peliculas(?:/([^/]+))?/?$~D', $ruta, $match)) {
    errorApi(404, 'ROUTE_NOT_FOUND', 'Ruta inexistente.');
}
$detalle    = isset($match[1]);
$metodo     = $_SERVER['REQUEST_METHOD'];
$permitidos = $detalle ? ['GET', 'PUT', 'DELETE'] : ['GET', 'POST'];
if (!in_array($metodo, $permitidos, true)) {
    header('Allow: ' . implode(', ', $permitidos));
    errorApi(405, 'METHOD_NOT_ALLOWED', 'Método no permitido.');
}
$escritura = $metodo !== 'GET';
$filtros   = !$detalle && $metodo === 'GET' ? filtrosPeliculas($_GET) : null;
$db        = ConexionDB::getConexion();
$cuenta    = cuentaActual($db);
$admin     = $cuenta && (int) $cuenta['verificado'] === 1 && $cuenta['rol'] === 'administrador';

// 1. Verificar autenticacion y rol antes de CSRF para responder 401 cuando no hay sesion
if ($escritura || ($filtros !== null && $filtros['estado'] !== 'activo')) {
    if (!$cuenta) {
        errorApi(401, 'UNAUTHENTICATED', 'Inicie sesión.');
    }
    if (!$admin) {
        errorApi(403, 'FORBIDDEN', 'Requiere administrador verificado.');
    }
}
// 2. Verificar cabecera XHR y token CSRF en escrituras autenticadas
if ($escritura && (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'XMLHttpRequest'
    || !isset($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'])
    || !hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN']))) {
    errorApi(403, 'FORBIDDEN', 'Verificación de solicitud fallida.');
}
session_write_close();

if ($detalle) {
    $id = filter_var($match[1], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        errorApi(400, 'MALFORMED_REQUEST', 'Identificador inválido.');
    }
}
if ($metodo === 'POST' || $metodo === 'PUT') {
    $obj = json_decode(file_get_contents('php://input'));
    if (!$obj instanceof stdClass) {
        errorApi(400, 'MALFORMED_REQUEST', 'Se requiere un objeto JSON.');
    }
}
if ($detalle) {
    $fila = ContenidoDAO::obtenerParaApi($id, $admin);
    if (!$fila) {
        errorApi(404, 'MOVIE_NOT_FOUND', 'Título inexistente.');
    }
    if ($metodo === 'GET') {
        if ($admin) {
            header('ETag: "' . $fila['version'] . '"');
        }
        enviar(200, ['success' => true, 'data' => $fila]);
    }
}
if ($metodo === 'GET') {
    $resultado = ContenidoDAO::listarParaApi($filtros, $admin);
    enviar(200, ['success' => true, 'data' => $resultado['rows'], 'meta' => $resultado['meta']]);
}
if ($metodo === 'DELETE') {
    ContenidoDAO::desactivarParaApi($id);
    enviar(204);
}
$d = peliculaDatos($obj, $metodo === 'POST');
if ($metodo === 'POST') {
    $id      = ContenidoDAO::crearParaApi($d);
    $version = 1;
    header('Location: ' . $base . '/peliculas/' . $id);
} else {
    if (($_SERVER['HTTP_IF_MATCH'] ?? '') !== '"' . $fila['version'] . '"') {
        errorApi(412, 'STALE_VERSION', 'Recargue el título antes de editar.');
    }
    if (!ContenidoDAO::actualizarParaApi($id, $d, (int) $fila['version'])) {
        errorApi(412, 'STALE_VERSION', 'El título ha cambiado.');
    }
    $version = (int) $fila['version'] + 1;
}
header('ETag: "' . $version . '"');
enviar($metodo === 'POST' ? 201 : 200, ['success' => true, 'data' => ['id' => $id, ...$d, 'version' => $version]]);
