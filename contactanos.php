<?php
declare(strict_types=1);
require_once __DIR__ . '/config/bootstrap.php';

$autenticado = isset($_SESSION['clienteId']);
$pk  = isset($_SESSION['perfilKey']) ? (string) $_SESSION['perfilKey'] : '';
$enc = $pk !== '' ? urlencode($pk) : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nuestro Equipo &ndash; CinemaxPlus</title>
  <link rel="icon" type="image/x-icon" href="favicon.ico">
  <link rel="stylesheet" href="css/estilos_cinemax.css">
  <style>
    .team-initials {
      width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
      background: linear-gradient(135deg, #145a32, #2ecc71); color: #fff;
      font-size: 2.2rem; font-weight: 700; letter-spacing: 1px;
    }
  </style>
</head>
<body class="team-body">

  <nav class="navbar">
    <a href="index.php" class="cinemax-logo"></a>
    <div class="nav-links">
      <a href="index.php">Inicio</a>
      <a href="membresia.php">Planes</a>
      <?php if ($autenticado): ?>
      <a href="repertorio.php<?= $enc !== '' ? '?perfil=' . $enc : '' ?>">Repertorio</a>
      <?php else: ?>
      <a href="login.php">Iniciar sesi&oacute;n</a>
      <a href="registro.php">Registrarse</a>
      <?php endif; ?>
      <a href="contactanos.php" class="active">Nuestro Equipo</a>
    </div>
    <button class="nav-toggle" type="button" aria-label="Abrir menú" aria-expanded="false">&#9776;</button>
  </nav>

  <div class="team-header">
    <h1 class="team-title">Nuestro Equipo</h1>
    <p class="team-subtitle">Grupo 1SF131 &mdash; Las personas detr&aacute;s de CinemaxPlus</p>
  </div>

  <div class="team-grid">

    <div class="team-card">
      <div class="team-photo">
        <div class="team-initials" aria-label="Mahmoud Elsayed">ME</div>
      </div>
      <div class="team-name">Mahmoud Elsayed</div>
      <div class="team-cedula">E-8-216509</div>
      <div class="team-role">Desarrollo &amp; Integraci&oacute;n</div>
    </div>

    <div class="team-card">
      <div class="team-photo">
        <div class="team-initials" aria-label="Gabriel Gonzalez">GG</div>
      </div>
      <div class="team-name">Gabriel Gonzalez</div>
      <div class="team-cedula">8-1023-761</div>
      <div class="team-role">Backend &amp; Base de Datos</div>
    </div>

    <div class="team-card">
      <div class="team-photo">
        <div class="team-initials" aria-label="Michael Chen">MC</div>
      </div>
      <div class="team-name">Michael Chen</div>
      <div class="team-cedula">8-1034-732</div>
      <div class="team-role">API &amp; Seguridad</div>
    </div>

    <div class="team-card">
      <div class="team-photo">
        <div class="team-initials" aria-label="Andrés Wu">AW</div>
      </div>
      <div class="team-name">Andr&eacute;s Wu</div>
      <div class="team-cedula">8-1027-2259</div>
      <div class="team-role">Modelado UWE &amp; QA</div>
    </div>

    <div class="team-card">
      <div class="team-photo">
        <img src="img/equipo/diego_perez.jpg" alt="Diego Pérez">
      </div>
      <div class="team-name">Diego P&eacute;rez</div>
      <div class="team-cedula">8-1030-939</div>
      <div class="team-role">UX/UI &amp; Frontend</div>
    </div>

  </div>

  <footer>
    <p>&copy; 2026 CinemaxPlus &mdash; Todos los derechos reservados</p>
    <?php if ($autenticado): ?>
    <p style="margin-top:8px;">
      <a href="logout.php" style="color:var(--brand); text-decoration:none;">Cerrar sesi&oacute;n</a>
    </p>
    <?php endif; ?>
  </footer>

  <script src="js/nav.js"></script>
</body>
</html>
