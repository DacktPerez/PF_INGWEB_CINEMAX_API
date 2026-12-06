<?php
declare(strict_types=1);
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/api/validacion.php';
header('Cache-Control: private, no-store');
$cuenta = cuentaActual(ConexionDB::getConexion());
if (!$cuenta) {
    header('Location: login.php');
    exit;
}
if (!(int)$cuenta['verificado'] || $cuenta['rol'] !== 'administrador') {
    http_response_code(403);
    exit('Acceso restringido.');
}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
?>
<!doctype html><html lang="es"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= esc($_SESSION['csrf']) ?>"><title>Catálogo | CINEMAX</title>
<style>
body{font:1rem system-ui;color:#eee;background:#15161b;margin:auto;max-width:60rem;padding:1.4rem}
form,section{padding:1rem;background:#23242b;margin:1rem 0;border-radius:.5rem}
label{display:inline-grid;gap:.25rem;margin:.4rem}input,button,select{font:inherit;padding:.45rem}
button{cursor:pointer}li{margin:.5rem 0}a{color:#9edaff}#mensaje{min-height:1.4em}
</style>
<main><a href="perfil.php">Mis datos</a> &middot; <a href="logout.php">Cerrar sesión</a><h1>Catálogo CINEMAX</h1>
<form id="busqueda"><label>Buscar título<input name="buscar" maxlength="100"></label>
<label>Mostrar<select name="estado"><option value="todos">Todos</option><option>activo</option><option>inactivo</option></select></label><button>Buscar</button></form>
<section aria-label="Resultados"><ul id="lista"></ul><button id="anterior">Anterior</button>
<span id="pagina"></span> <button id="siguiente">Siguiente</button></section>
<form id="editor"><h2 id="subtitulo">Nuevo título</h2>
<label>Título<input name="titulo" maxlength="150" required></label>
<label>Género<select name="genero"><?php foreach (GENEROS as $g): ?><option><?= esc($g) ?></option><?php endforeach; ?></select></label>
<label>Año<input name="anio" type="number" min="1888" max="<?= (int)date('Y')+1 ?>" required></label>
<label>Duración (min)<input name="duracion" type="number" min="1" max="600" required></label>
<label>Imagen (URL)<input name="imagen_url" type="url" maxlength="255" required></label>
<label>Video (URL opcional)<input name="video_url" type="url" maxlength="255"></label>
<label>Estado<select name="estado"><option>activo</option><option>inactivo</option></select></label>
<button>Guardar</button> <button type="button" id="nuevo">Nuevo título</button></form>
<p id="mensaje" role="status"></p></main><script src="api/admin.js"></script></html>
