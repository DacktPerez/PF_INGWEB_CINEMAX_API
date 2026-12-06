<?php
declare(strict_types=1);
require_once __DIR__ . '/config/bootstrap.php';

$cuenta      = isset($_SESSION['clienteId']) ? cuentaActual(ConexionDB::getConexion()) : null;
$autenticado = $cuenta !== null && (int) $cuenta['verificado'] === 1;
$clienteId   = $autenticado ? (int) $cuenta['id'] : 0;
$mensaje     = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clienteId = requerirLogin();
    if (!verificarCsrf()) {
        http_response_code(403);
        $mensaje = 'Solicitud inválida. Recarga la página e inténtalo de nuevo.';
    } else {
        $tipo = (string) ($_POST['tipoMembresia'] ?? '');

        if (!MembresiaDAO::seleccionar($tipo)) {
            $mensaje = 'Tipo de membresía inválido.';
        } else {
            if (strcasecmp($tipo, 'regular') === 0) {
                MembresiaDAO::registrarRegular($clienteId);
                header('Location: usuarios.php');
                exit;
            }

            if (strcasecmp($tipo, 'premium') === 0) {
                if (MembresiaDAO::premiumActiva($clienteId)) {
                    $mensaje = 'Ya tienes una membresía Premium activa.';
                } else {
                    $_SESSION['tipoMembresia'] = $tipo;
                    header('Location: pago.php');
                    exit;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Seleccionar Membres&iacute;a - CinemaxPlus</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="css/estilos_cinemax.css">
    <style>
        body.membership-body {
            min-height: 100vh;
            color: #fff;
        }
        .membership-container {
            max-width: 1050px;
            margin: 0 auto;
            padding: 50px 25px;
            text-align: center;
        }
        .membership-title {
            font-size: 2.5rem;
            margin: 20px 0 10px;
        }
        .membership-subtitle {
            color: #b3b3b3;
            margin-bottom: 30px;
        }
        .membership-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        .membership-card {
            background: var(--surface);
            border: 1px solid var(--surface-border);
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.45);
            text-align: left;
        }
        .membership-card.featured {
            border: 2px solid var(--brand);
            box-shadow: 0 12px 35px var(--brand-glow);
            transform: scale(1.02);
        }
        .membership-name {
            font-size: 1.7rem;
            margin-bottom: 10px;
        }
        .membership-price {
            font-size: 2rem;
            font-weight: bold;
            margin: 15px 0;
        }
        .membership-price span {
            font-size: 1rem;
            color: #b3b3b3;
        }
        .membership-features {
            margin: 20px 0 25px 20px;
            line-height: 1.9;
            color: #e5e5e5;
        }
        .membership-card .btn {
            width: 100%;
            text-align: center;
            border: 0;
            font-size: 1rem;
        }
        .alert {
            background: rgba(229, 9, 20, 0.15);
            border: 1px solid rgba(229, 9, 20, 0.7);
            color: #fff;
            padding: 12px;
            border-radius: 8px;
            margin: 20px auto;
            max-width: 620px;
        }
    </style>
</head>
<body class="membership-body">
    <div class="membership-container">
        <div class="cinemax-logo" style="margin:0 auto;"></div>
        <h1 class="membership-title">Elige tu membres&iacute;a</h1>
        <p class="membership-subtitle">Selecciona el plan que deseas usar en CinemaxPlus.</p>

        <?php if (!$autenticado): ?>
            <div style="max-width:680px;margin:0 auto 10px;padding:12px 16px;border:1px solid var(--surface-border);border-radius:8px;color:var(--cinemax-gray-lighter);background:rgba(255,255,255,.04);font-size:14px;">
                Puedes consultar los planes sin cuenta. Para contratar, <a href="login.php" style="color:var(--brand);">inicia sesi&oacute;n</a>.
            </div>
        <?php endif; ?>

        <?php if ($mensaje !== null): ?>
            <div class="alert"><?= esc($mensaje) ?></div>
        <?php endif; ?>

        <div class="membership-options">
            <div class="membership-card">
                <h3 class="membership-name">Regular</h3>
                <div class="membership-price">$0 <span>/mes</span></div>
                <ul class="membership-features">
                    <li>Acceso a todo el cat&aacute;logo</li>
                    <li>Calidad est&aacute;ndar 720p</li>
                    <li>Anuncios incluidos</li>
                    <li>1 dispositivo a la vez</li>
                </ul>
                <?php if ($autenticado): ?>
                <form action="membresia.php" method="post">
                    <?= csrfField() ?>
                    <input type="hidden" name="tipoMembresia" value="regular">
                    <button type="submit" class="btn btn-secondary">Seleccionar Regular</button>
                </form>
                <?php else: ?>
                <a href="login.php" class="btn btn-secondary">Inicia sesi&oacute;n para contratar</a>
                <?php endif; ?>
            </div>

            <div class="membership-card featured">
                <h3 class="membership-name">Premium</h3>
                <div class="membership-price">$9.99 <span>/mes</span></div>
                <ul class="membership-features">
                    <li>Calidad Ultra HD 4K</li>
                    <li>Sin anuncios</li>
                    <li>4 dispositivos simult&aacute;neos</li>
                    <li>Descargas offline</li>
                </ul>
                <?php if ($autenticado): ?>
                <form action="membresia.php" method="post">
                    <?= csrfField() ?>
                    <input type="hidden" name="tipoMembresia" value="premium">
                    <button type="submit" class="btn btn-primary">Seleccionar Premium</button>
                </form>
                <?php else: ?>
                <a href="login.php" class="btn btn-primary">Inicia sesi&oacute;n para contratar</a>
                <?php endif; ?>
            </div>
        </div>

        <div style="margin-top:34px; display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
            <?php if ($autenticado): ?>
                <?php if (MembresiaDAO::tieneMembresia($clienteId)): ?>
                    <a href="usuarios.php" class="btn btn-outline">Volver a perfiles</a>
                    <a href="reporte_cuenta.php" class="btn btn-outline">Mi cuenta</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-outline">Cerrar sesi&oacute;n</a>
            <?php else: ?>
                <a href="index.php" class="btn btn-outline">Volver al inicio</a>
                <a href="contactanos.php" class="btn btn-outline">Nuestro equipo</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
