<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../modelo/ConexionDB.php';
$email = $argv[1] ?? '';
$pass = rtrim((string)fgets(STDIN), "\r\n");
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 16 || trim($pass) !== $pass) {
    fwrite(STDERR, "Indique correo nuevo y contraseña de al menos 16 caracteres por entrada estándar.\n");
    exit(1);
}
$st = ConexionDB::getConexion()->prepare("INSERT INTO cliente (correo,nombre,contrasena,password_salt,verificado,rol)
    VALUES (?, 'Administrador', ?, ?, 1, 'administrador')");
$st->execute([$email, password_hash($pass, PASSWORD_DEFAULT), null]);
