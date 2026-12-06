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
if (!(int) $cuenta['verificado'] || $cuenta['rol'] !== 'administrador') {
    http_response_code(403);
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Acceso restringido &ndash; CinemaxPlus</title>
  <link rel="icon" type="image/x-icon" href="favicon.ico">
  <link rel="stylesheet" href="css/estilos_cinemax.css">
</head>
<body class="login-body">
  <div class="login-container" style="text-align:center;">
    <div class="cinemax-logo" style="margin:0 auto 18px;" role="img" aria-label="CinemaxPlus logo"></div>
    <h1 class="login-title" style="margin-bottom:10px;">Acceso restringido.</h1>
    <p style="color:var(--cinemax-gray-medium); margin-bottom:24px; line-height:1.6;">
      Esta secci&oacute;n est&aacute; reservada para cuentas con rol de administrador verificado.
    </p>
    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
      <a href="usuarios.php" class="btn btn-primary">Volver a mis perfiles</a>
      <a href="logout.php" class="btn btn-outline">Cerrar sesi&oacute;n</a>
    </div>
  </div>
</body>
</html>
    <?php
    exit;
}
$csrf = csrfToken();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= esc($csrf) ?>">
  <title>Panel de Cat&aacute;logo &ndash; CinemaxPlus</title>
  <link rel="icon" type="image/x-icon" href="favicon.ico">
  <link rel="stylesheet" href="css/estilos_cinemax.css">
  <style>
    .admin-wrap {
      max-width: 1120px;
      margin: 0 auto;
      padding: 100px 24px 60px;
    }
    .admin-header {
      margin-bottom: 24px;
    }
    .admin-header h1 {
      font-size: 2rem;
      margin-bottom: 6px;
    }
    .admin-header p {
      color: var(--cinemax-gray-medium);
      font-size: 14px;
    }
    .admin-card {
      background: var(--surface);
      border: 1px solid var(--surface-border);
      border-radius: 14px;
      padding: 22px 24px;
      margin-bottom: 22px;
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
    }
    .admin-card h2 {
      font-size: 1.25rem;
      margin-bottom: 14px;
      color: var(--brand);
    }
    .admin-search {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
      align-items: flex-end;
    }
    .admin-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 14px;
    }
    .admin-card label {
      display: flex;
      flex-direction: column;
      gap: 6px;
      font-size: 13px;
      color: var(--cinemax-gray-lighter);
    }
    .admin-card input,
    .admin-card select {
      background: rgba(6, 15, 12, 0.85);
      color: #fff;
      border: 1px solid var(--surface-border);
      border-radius: 8px;
      padding: 10px 12px;
      font: inherit;
    }
    .admin-card input:focus,
    .admin-card select:focus {
      outline: none;
      border-color: var(--brand);
    }
    #lista {
      list-style: none;
      padding: 0;
      margin: 0 0 16px;
      display: grid;
      gap: 10px;
    }
    #lista li {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
      justify-content: space-between;
      padding: 12px 14px;
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--surface-border);
      border-radius: 10px;
      font-size: 14px;
    }
    #lista li button {
      background: rgba(46, 204, 113, 0.14);
      color: #e8fff1;
      border: 1px solid rgba(46, 204, 113, 0.45);
      border-radius: 8px;
      padding: 6px 12px;
      cursor: pointer;
      font: inherit;
      font-size: 13px;
      transition: background .2s;
    }
    #lista li button:hover {
      background: rgba(46, 204, 113, 0.28);
    }
    .admin-pager {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }
    .admin-actions {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      margin-top: 18px;
    }
    #mensaje {
      min-height: 1.4em;
      color: var(--brand);
      font-weight: 600;
      margin-top: 12px;
    }
  </style>
</head>
<body class="favorites-body">

  <nav class="navbar">
    <a href="admin_peliculas.php" class="cinemax-logo" aria-label="CinemaxPlus"></a>
    <div class="nav-links">
      <a href="admin_peliculas.php" class="active">Panel de Cat&aacute;logo</a>
      <a href="perfil.php">Mis datos</a>
      <a href="membresia.php">Planes</a>
      <a href="contactanos.php">Nuestro Equipo</a>
    </div>
    <button class="nav-toggle" type="button" aria-label="Abrir men&uacute;" aria-expanded="false">&#9776;</button>
    <a href="logout.php" class="btn btn-outline" style="padding:7px 14px; font-size:13px;">Cerrar sesi&oacute;n</a>
  </nav>

  <main class="admin-wrap">
    <header class="admin-header">
      <h1>Cat&aacute;logo CINEMAX</h1>
      <p>Administraci&oacute;n de t&iacute;tulos mediante la API interna <code>/api/v1/peliculas</code> (JSON, CSRF y concurrencia ETag).</p>
    </header>

    <form id="busqueda" class="admin-card admin-search">
      <label style="flex:1; min-width:200px;">
        Buscar t&iacute;tulo
        <input name="buscar" maxlength="100" placeholder="Ej. Inception">
      </label>
      <label style="min-width:150px;">
        Mostrar
        <select name="estado">
          <option value="todos">Todos</option>
          <option>activo</option>
          <option>inactivo</option>
        </select>
      </label>
      <button class="btn btn-primary" type="submit">Buscar</button>
    </form>

    <section class="admin-card" aria-label="Resultados">
      <h2>T&iacute;tulos registrados</h2>
      <ul id="lista"></ul>
      <div class="admin-pager">
        <button id="anterior" class="btn btn-outline" type="button">Anterior</button>
        <span id="pagina" style="color:var(--cinemax-gray-medium); font-size:14px;"></span>
        <button id="siguiente" class="btn btn-outline" type="button">Siguiente</button>
      </div>
    </section>

    <form id="editor" class="admin-card">
      <h2 id="subtitulo">Nuevo t&iacute;tulo</h2>
      <div class="admin-grid">
        <label>T&iacute;tulo<input name="titulo" maxlength="150" required></label>
        <label>G&eacute;nero
          <select name="genero">
            <?php foreach (GENEROS as $g): ?>
              <option><?= esc($g) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>A&ntilde;o<input name="anio" type="number" min="1888" max="<?= (int) date('Y') + 1 ?>" required></label>
        <label>Duraci&oacute;n (min)<input name="duracion" type="number" min="1" max="600" required></label>
        <label>Imagen (URL)<input name="imagen_url" type="url" maxlength="255" required></label>
        <label>Video (URL opcional)<input name="video_url" type="url" maxlength="255"></label>
        <label>Estado
          <select name="estado">
            <option>activo</option>
            <option>inactivo</option>
          </select>
        </label>
      </div>
      <div class="admin-actions">
        <button class="btn btn-primary" type="submit">Guardar</button>
        <button class="btn btn-outline" type="button" id="nuevo">Nuevo t&iacute;tulo</button>
      </div>
    </form>

    <p id="mensaje" role="status"></p>
  </main>

  <footer>
    <p>&copy; 2026 CinemaxPlus &mdash; Panel de Administraci&oacute;n</p>
  </footer>

  <script src="api/admin.js"></script>
  <script src="js/nav.js"></script>
</body>
</html>
