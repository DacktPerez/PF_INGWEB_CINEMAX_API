<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'path'=>'/',
        'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    session_start();
}

require_once __DIR__ . '/../modelo/ConexionDB.php';
require_once __DIR__ . '/../modelo/PasswordUtil.php';
require_once __DIR__ . '/../modelo/TarjetaUtil.php';
require_once __DIR__ . '/../modelo/ClienteDAO.php';
require_once __DIR__ . '/../modelo/PerfilDAO.php';
require_once __DIR__ . '/../modelo/MembresiaDAO.php';
require_once __DIR__ . '/../modelo/ContenidoDAO.php';
require_once __DIR__ . '/../modelo/FavoritoDAO.php';
require_once __DIR__ . '/../modelo/VerDespuesDAO.php';
require_once __DIR__ . '/../modelo/ProgresoDAO.php';
require_once __DIR__ . '/../modelo/ReporteDAO.php';

/** Escape HTML para prevenir XSS. */
function esc(?string $s): string
{
    if ($s === null) {
        return '';
    }
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Escape para incrustar un valor dentro de un string de JavaScript. */
function escJs(?string $s): string
{
    if ($s === null) {
        return '';
    }
    return str_replace(
        ['\\', "'", '"', "\r", "\n", '</'],
        ['\\\\', "\\'", '\\"', '\\r', '\\n', '<\/'],
        $s
    );
}

/** Formatea una fecha SQL (Y-m-d H:i:s) como dd/MM/yyyy HH:mm. */
function fmtFecha(?string $fecha): string
{
    if ($fecha === null || trim($fecha) === '') {
        return '-';
    }
    $ts = strtotime($fecha);
    return $ts !== false ? date('d/m/Y H:i', $ts) : $fecha;
}

/** Devuelve el token CSRF vigente en la sesión (creándolo si no existe). */
function csrfToken(): string
{
    if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Genera el campo oculto HTML con el token CSRF para formularios POST. */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . esc(csrfToken()) . '">';
}

/** Valida el token CSRF enviado por formulario (csrf_token) o cabecera (X-CSRF-Token). */
function verificarCsrf(): bool
{
    $esperado = $_SESSION['csrf'] ?? '';
    $recibido = (string) ($_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($esperado) && $esperado !== '' && $recibido !== '' && hash_equals($esperado, $recibido);
}

/**
 * Guardia central de autenticación (equivalente a AuthFilter).
 * Devuelve los datos básicos de la cuenta autenticada o null.
 */
function cuentaActual(PDO $db): ?array
{
    if (empty($_SESSION['clienteId'])) {
        return null;
    }
    return ClienteDAO::obtenerEstadoCuenta((int) $_SESSION['clienteId']);
}

function requerirLogin(): int
{
    $cuenta = isset($_SESSION['clienteId']) ? cuentaActual(ConexionDB::getConexion()) : null;
    if (!$cuenta || !(int)$cuenta['verificado']) {
        $_SESSION = [];
        header('Location: login.php');
        exit;
    }
    return (int) $_SESSION['clienteId'];
}
