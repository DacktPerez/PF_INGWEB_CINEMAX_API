<?php
declare(strict_types=1);

class PerfilDAO
{
    public static function listarPorCliente(int $clienteId): array
    {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare('SELECT perfil_key, nombre, cat_fav, avatar FROM usuarios WHERE cliente_id = ?');
        $ps->execute([$clienteId]);
        return $ps->fetchAll();
    }

    public static function obtenerPropio(string $perfilKey, int $clienteId): ?array
    {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare(
            'SELECT perfil_key, nombre, cat_fav, avatar
             FROM usuarios WHERE perfil_key = ? AND cliente_id = ?'
        );
        $ps->execute([$perfilKey, $clienteId]);
        return $ps->fetch() ?: null;
    }

    public static function perteneceACliente(string $perfilKey, int $clienteId): bool
    {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare('SELECT 1 FROM usuarios WHERE perfil_key = ? AND cliente_id = ?');
        $ps->execute([$perfilKey, $clienteId]);
        return (bool) $ps->fetchColumn();
    }

    public static function existeKey(string $perfilKey): bool
    {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare('SELECT COUNT(*) FROM usuarios WHERE perfil_key = ?');
        $ps->execute([$perfilKey]);
        return (int) $ps->fetchColumn() > 0;
    }

    public static function crear(
        string $perfilKey,
        int $clienteId,
        string $nombre,
        string $catFav,
        string $avatar
    ): void {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare(
            'INSERT INTO usuarios (perfil_key, cliente_id, nombre, cat_fav, avatar) VALUES (?, ?, ?, ?, ?)'
        );
        $ps->execute([$perfilKey, $clienteId, $nombre, $catFav, $avatar]);
    }

    public static function eliminarPropio(string $perfilKey, int $clienteId): bool
    {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare('DELETE FROM usuarios WHERE perfil_key = ? AND cliente_id = ?');
        $ps->execute([$perfilKey, $clienteId]);
        return $ps->rowCount() > 0;
    }
}
