<?php
declare(strict_types=1);

class ClienteDAO
{
    public static function buscarPorCorreo(string $correo): ?array
    {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare(
            'SELECT id, nombre, correo, contrasena, password_salt, verificado, rol
             FROM cliente WHERE correo = ?'
        );
        $ps->execute([$correo]);
        return $ps->fetch() ?: null;
    }

    public static function buscarPorId(int $id): ?array
    {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare(
            'SELECT id, nombre, correo, contrasena, password_salt, verificado, rol
             FROM cliente WHERE id = ?'
        );
        $ps->execute([$id]);
        return $ps->fetch() ?: null;
    }

    public static function obtenerEstadoCuenta(int $id): ?array
    {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare('SELECT id, rol, verificado FROM cliente WHERE id = ?');
        $ps->execute([$id]);
        return $ps->fetch() ?: null;
    }

    public static function existeCorreo(string $correo, ?int $excluirId = null): bool
    {
        $con = ConexionDB::getConexion();
        if ($excluirId !== null) {
            $ps = $con->prepare('SELECT COUNT(*) FROM cliente WHERE correo = ? AND id <> ?');
            $ps->execute([$correo, $excluirId]);
        } else {
            $ps = $con->prepare('SELECT COUNT(*) FROM cliente WHERE correo = ?');
            $ps->execute([$correo]);
        }
        return (int) $ps->fetchColumn() > 0;
    }

    public static function crear(string $correo, string $hash, ?string $salt, string $nombre): bool
    {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare(
            'INSERT INTO cliente (correo, contrasena, password_salt, nombre, verificado, token_verificacion)
             VALUES (?, ?, ?, ?, 1, NULL)'
        );
        $ps->execute([$correo, $hash, $salt, $nombre]);
        return $ps->rowCount() > 0;
    }

    public static function actualizarHash(int $id, string $hash, ?string $salt): void
    {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare('UPDATE cliente SET contrasena = ?, password_salt = ? WHERE id = ?');
        $ps->execute([$hash, $salt, $id]);
    }

    public static function actualizarDatos(
        int $id,
        string $nombre,
        string $correo,
        ?string $hash = null,
        ?string $salt = null
    ): void {
        $con = ConexionDB::getConexion();
        if ($hash !== null) {
            $ps = $con->prepare(
                'UPDATE cliente SET nombre = ?, correo = ?, contrasena = ?, password_salt = ? WHERE id = ?'
            );
            $ps->execute([$nombre, $correo, $hash, $salt, $id]);
        } else {
            $ps = $con->prepare('UPDATE cliente SET nombre = ?, correo = ? WHERE id = ?');
            $ps->execute([$nombre, $correo, $id]);
        }
    }
}
