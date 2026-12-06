<?php
declare(strict_types=1);
require_once __DIR__ . '/config/bootstrap.php';

$clienteId = requerirLogin();

$perfil = (string) ($_SESSION['perfilKey'] ?? '');
if ($perfil === '' || !PerfilDAO::perteneceACliente($perfil, $clienteId)) {
    unset($_SESSION['perfilKey'], $_SESSION['perfilNombre']);
    header('Location: usuarios.php');
    exit;
}

// ── AJAX: guardar avance ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'guardar') {
    header('Content-Type: application/json; charset=UTF-8');
    if (!verificarCsrf()) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Solicitud inválida']);
        exit;
    }
    try {
        $idAjax        = (int) ($_POST['id'] ?? 0);
        $segundosVideo = (float) ($_POST['segundosVideo'] ?? 0);
        $duracionVideo = (float) ($_POST['duracionVideo'] ?? 0);


        if ($idAjax <= 0 || $duracionVideo <= 0 || !is_finite($segundosVideo) || !is_finite($duracionVideo)) {
            throw new InvalidArgumentException('id inválido');
        }

        $pct = ($duracionVideo > 0) ? ($segundosVideo / $duracionVideo) : 0.0;
        $pct = max(0.0, min(1.0, $pct));


        ProgresoDAO::guardar($perfil, $clienteId, $idAjax, $pct);
        echo json_encode(['ok' => true]);
    } catch (Throwable $e) {
        error_log('reproductor.php guardar: ' . $e->getMessage());
        http_response_code($e instanceof DomainException ? 404 : ($e instanceof InvalidArgumentException ? 400 : 500));
        echo json_encode(['ok' => false]);
    }
    exit;
}

// ── Cargar película ──────────────────────────────────────────────────────
$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: repertorio.php');
    exit;
}

$contenido = null;
try {
    $contenido = ContenidoDAO::getById($id);
} catch (Throwable $e) {
    error_log('reproductor.php getById: ' . $e->getMessage());
}

if ($contenido === null) {
    header('Location: repertorio.php');
    exit;
}

// Al entrar a reproducir, sale de "Ver más tarde" si estaba ahí
if ($contenido['video_url'] !== '') {
    VerDespuesDAO::quitar($perfil, $id);
}

$duracionTotal      = (int) $contenido['duracion_min'];
$minutoActualPrevio = 0;
$avance             = ProgresoDAO::obtener($perfil, $id);
if ($avance !== null) {
    $minutoActualPrevio = $avance[0];
    $duracionTotal      = $avance[1];
}

$videoUrl     = $contenido['video_url'];
$perfilEnc    = urlencode($perfil);
$perfilNombre = (string) ($_SESSION['perfilNombre'] ?? '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= esc(csrfToken()) ?>">
  <title>CinemaxPlus &ndash; <?= esc($contenido['titulo']) ?></title>
  <link rel="icon" type="image/x-icon" href="favicon.ico">
  <link rel="stylesheet" href="css/estilos_cinemax.css">
  <style>
    .player-wrap { max-width: 1100px; margin: 90px auto 40px; padding: 0 20px; }
    .player-video { width: 100%; border-radius: var(--radius); background: #000; box-shadow: 0 20px 44px rgba(0,0,0,0.6); }
    .player-title { margin: 20px 0 6px; font-size: 1.8rem; }
    .player-genre { color: var(--brand); font-weight: 600; font-size: 13px; }
    .player-back { display: inline-block; margin-top: 18px; }
  </style>
</head>
<body>

  <nav class="navbar">
    <a href="repertorio.php" class="cinemax-logo" aria-label="CinemaxPlus"></a>
    <div class="nav-links">
      <a href="repertorio.php?perfil=<?= $perfilEnc ?>">Inicio</a>
      <a href="favoritos.php?perfil=<?= $perfilEnc ?>">Mis Favoritos</a>
      <a href="reporte_avance.php">Mi Avance</a>
      <a href="reporte_cuenta.php">Mi Cuenta</a>
      <a href="membresia.php">Membres&iacute;a</a>
      <a href="contactanos.php">Nuestro Equipo</a>
    </div>
    <button class="nav-toggle" type="button" aria-label="Abrir menú" aria-expanded="false">&#9776;</button>
    <a href="usuarios.php" class="user-icon" title="Cambiar perfil">
      <?= $perfilNombre === '' ? '?' : esc(mb_strtoupper(mb_substr($perfilNombre, 0, 1, 'UTF-8'), 'UTF-8')) ?>
    </a>
  </nav>

  <div class="player-wrap">
    <?php if ($videoUrl === ''): ?><p>Video no disponible.</p><?php else: ?>
    <video id="player" class="player-video" controls autoplay src="<?= esc($videoUrl) ?>"></video>
    <?php endif; ?>
    <h1 class="player-title"><?= esc($contenido['titulo']) ?></h1>
    <span class="player-genre"><?= esc($contenido['genero']) ?></span>
    <br>
    <a class="btn btn-outline player-back" href="repertorio.php?perfil=<?= $perfilEnc ?>">&larr; Volver al cat&aacute;logo</a>
  </div>

  <?php if ($videoUrl !== ''): ?><script>
    const video = document.getElementById('player');
    const ID = <?= $id ?>;
    const DURACION_TOTAL = <?= $duracionTotal ?>;
    const MINUTO_PREVIO = <?= $minutoActualPrevio ?>;
    const CSRF_TOKEN = '<?= escJs(csrfToken()) ?>';

    video.addEventListener('loadedmetadata', () => {
        if (MINUTO_PREVIO > 0 && DURACION_TOTAL > 0 && video.duration) {
            const pct = Math.min(MINUTO_PREVIO / DURACION_TOTAL, 0.98);
            video.currentTime = pct * video.duration;
        }
    });

    function guardarAvance() {
        if (!video.duration) return;
        const body = new URLSearchParams({
            action: 'guardar',
            csrf_token: CSRF_TOKEN,
            id: ID,
            segundosVideo: video.currentTime,
            duracionVideo: video.duration,
            duracionTotal: DURACION_TOTAL
        });
        navigator.sendBeacon('reproductor.php', body);
    }

    let ultimoGuardado = 0;
    video.addEventListener('timeupdate', () => {
        if (video.currentTime - ultimoGuardado > 10) {
            ultimoGuardado = video.currentTime;
            guardarAvance();
        }
    });
    video.addEventListener('pause', guardarAvance);
    video.addEventListener('ended', guardarAvance);
    window.addEventListener('beforeunload', guardarAvance);
  </script><?php endif; ?>

  <script src="js/nav.js"></script>
</body>
</html>
