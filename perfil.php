<?php
declare(strict_types=1);
require_once __DIR__ . '/config/bootstrap.php';

$clienteId = requerirLogin();
$cuenta = ClienteDAO::buscarPorId($clienteId);

if (!$cuenta) {
    header('Location: logout.php');
    exit;
}

$esAdmin = ($cuenta['rol'] ?? '') === 'administrador';
$volverUrl = $esAdmin ? 'admin_peliculas.php' : 'reporte_cuenta.php';
$volverTexto = $esAdmin ? 'Volver al panel' : 'Volver a mi cuenta';

$mensaje = null;
$ok = ($_GET['ok'] ?? '') === '1';

$nombre = (string) $cuenta['nombre'];
$correo = (string) $cuenta['correo'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificarCsrf()) {
        http_response_code(403);
        $mensaje = 'Solicitud inválida. Recarga la página e inténtalo de nuevo.';
    } else {
        $nombre    = trim((string) ($_POST['nombre'] ?? ''));
        $correo    = trim((string) ($_POST['correo'] ?? ''));
        $actual    = (string) ($_POST['actual'] ?? '');
        $nueva     = (string) ($_POST['nueva'] ?? '');
        $confirmar = (string) ($_POST['confirmar'] ?? '');

        $errores = [];

        if ($nombre === '' || mb_strlen($nombre, 'UTF-8') < 2 || mb_strlen($nombre, 'UTF-8') > 100) {
            $errores[] = 'El nombre debe tener entre 2 y 100 caracteres.';
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($correo, 'UTF-8') > 100) {
            $errores[] = 'Ingresa un correo electrónico válido.';
        }
        if ($nueva !== '' || $confirmar !== '') {
            if (!PasswordUtil::verificar($actual, (string) $cuenta['contrasena'], $cuenta['password_salt'] !== null ? (string) $cuenta['password_salt'] : null)) {
                $errores[] = 'La contraseña actual no es correcta.';
            }
            if (mb_strlen($nueva, 'UTF-8') < 6) {
                $errores[] = 'La nueva contraseña debe tener al menos 6 caracteres.';
            }
            if ($nueva !== $confirmar) {
                $errores[] = 'La nueva contraseña y su confirmación no coinciden.';
            }
        }

        if (!$errores && ClienteDAO::existeCorreo($correo, $clienteId)) {
            $errores[] = 'Ese correo ya está registrado por otra cuenta.';
        }

        if (!$errores) {
            if ($nueva !== '') {
                ClienteDAO::actualizarDatos($clienteId, $nombre, $correo, PasswordUtil::hashSeguro($nueva), null);
            } else {
                ClienteDAO::actualizarDatos($clienteId, $nombre, $correo);
            }

            $_SESSION['userName']  = $nombre;
            $_SESSION['userEmail'] = $correo;

            header('Location: perfil.php?ok=1');
            exit;
        }

        $mensaje = implode(' ', $errores);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= esc(csrfToken()) ?>">
  <title>Mis datos &ndash; CinemaxPlus</title>
  <link rel="icon" type="image/x-icon" href="favicon.ico">
  <link rel="stylesheet" href="css/estilos_cinemax.css">
</head>
<body class="register-body">
  <div class="register-container">
    <div class="cinemax-logo"></div>
    <h1 class="register-title">Mis datos</h1>
    <p style="text-align:center; color:var(--cinemax-gray-medium); margin:-8px 0 22px; font-size:14px;">
      Actualiza el nombre o el correo de tu cuenta. Para cambiar la contraseña, completa los tres campos.
    </p>

    <?php if ($ok && $mensaje === null): ?>
      <div class="alert-info" style="background:rgba(46,204,113,.08); border:1px solid rgba(46,204,113,.35); border-radius:8px; color:#2ecc71; padding:14px 16px; font-size:13px; text-align:center; margin-bottom:18px;">
        Datos actualizados correctamente.
      </div>
    <?php elseif ($mensaje !== null): ?>
      <div class="error-message" style="display:block; text-align:center; margin-bottom:18px;">
        <strong><?= esc($mensaje) ?></strong>
      </div>
    <?php endif; ?>

    <form action="perfil.php" method="post">
      <?= csrfField() ?>
      <div class="form-group">
        <label for="nombre">Nombre completo</label>
        <input type="text" id="nombre" name="nombre" maxlength="100" required
               value="<?= esc($nombre) ?>">
      </div>

      <div class="form-group">
        <label for="correo">Correo electr&oacute;nico</label>
        <input type="email" id="correo" name="correo" maxlength="100" required
               value="<?= esc($correo) ?>">
      </div>

      <hr style="border:0; border-top:1px solid var(--surface-border); margin:20px 0;">
      <p style="color:var(--cinemax-gray-medium); font-size:13px; margin-bottom:12px;">
        Cambiar contrase&ntilde;a (opcional)
      </p>

      <div class="form-group">
        <label for="actual">Contrase&ntilde;a actual</label>
        <input type="password" id="actual" name="actual" autocomplete="current-password"
               placeholder="Tu contrase&ntilde;a actual">
      </div>

      <div class="form-group">
        <label for="nueva">Nueva contrase&ntilde;a</label>
        <input type="password" id="nueva" name="nueva" minlength="6" autocomplete="new-password"
               placeholder="M&iacute;nimo 6 caracteres">
      </div>

      <div class="form-group">
        <label for="confirmar">Confirmar nueva contrase&ntilde;a</label>
        <input type="password" id="confirmar" name="confirmar" minlength="6" autocomplete="new-password"
               placeholder="Repite la nueva contrase&ntilde;a">
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%; margin-top:8px;">
        Guardar cambios
      </button>
    </form>

    <div style="text-align:center; margin-top:20px; display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
      <a href="<?= esc($volverUrl) ?>" class="btn btn-outline"><?= esc($volverTexto) ?></a>
      <a href="logout.php" class="btn btn-outline">Cerrar sesi&oacute;n</a>
    </div>
  </div>
</body>
</html>
