<?php
declare(strict_types=1);

/**
 * Progreso de reproducción por perfil (usuario = perfil_key).
 */
class ProgresoDAO
{
    /** [minutoActual, duracionTotal] del avance guardado, o null si no ha empezado. */
    public static function obtener(string $perfilKey, int $idContenido): ?array
    {
        try {
            $con = ConexionDB::getConexion();
            $ps  = $con->prepare(
                'SELECT minuto_actual, duracion_total FROM progreso WHERE usuario = ? AND id_contenido = ?'
            );
            $ps->execute([$perfilKey, $idContenido]);
            $row = $ps->fetch();
            if ($row) {
                return [(int) $row['minuto_actual'], (int) $row['duracion_total']];
            }
        } catch (Throwable $e) {
            error_log('ProgresoDAO::obtener() error: ' . $e->getMessage());
        }
        return null;
    }

    public static function guardar(string $perfilKey, int $clienteId, int $idContenido, float $fraccion): void
    {
        $db = ConexionDB::getConexion();
        $st = $db->prepare("INSERT INTO progreso (usuario, id_contenido, minuto_actual, duracion_total)
            SELECT u.perfil_key, c.id_contenido, ROUND(c.duracion_min * ?), c.duracion_min
            FROM usuarios u JOIN contenido c ON c.id_contenido = ?
            WHERE u.perfil_key = ? AND u.cliente_id = ? AND c.estado='activo' AND COALESCE(c.video_url,'') <> ''
            ON DUPLICATE KEY UPDATE minuto_actual=VALUES(minuto_actual), duracion_total=VALUES(duracion_total),
                                    fecha_visto=CURRENT_TIMESTAMP");
        $st->execute([$fraccion, $idContenido, $perfilKey, $clienteId]);
        if ($st->rowCount() === 0) {
            throw new DomainException('Avance no disponible');
        }
    }

    /** Mapa id_contenido => % visto, para todas las películas con avance guardado. */
    public static function obtenerTodos(string $perfilKey): array
    {
        $mapa = [];
        try {
            $con = ConexionDB::getConexion();
            $ps  = $con->prepare(
                'SELECT id_contenido, minuto_actual, duracion_total FROM progreso JOIN contenido USING (id_contenido) WHERE estado = \'activo\' AND usuario = ?'
            );
            $ps->execute([$perfilKey]);
            while ($row = $ps->fetch()) {
                $min = (int) $row['minuto_actual'];
                $tot = (int) $row['duracion_total'];
                $pct = $tot > 0 ? (int) round(($min * 100.0) / $tot) : 0;
                if ($pct > 100) {
                    $pct = 100;
                }
                $mapa[(int) $row['id_contenido']] = $pct;
            }
        } catch (Throwable $e) {
            error_log('ProgresoDAO::obtenerTodos() error: ' . $e->getMessage());
        }
        return $mapa;
    }

    /** Películas empezadas pero no terminadas, más recientes primero. */
    public static function continuarViendo(string $perfilKey, int $limite): array
    {
        $lista = [];
        try {
            $con = ConexionDB::getConexion();
            $ps  = $con->prepare(
                'SELECT c.id_contenido, c.titulo, c.genero, c.imagen_url,
                        p.minuto_actual, p.duracion_total
                 FROM progreso p
                 JOIN contenido c ON c.id_contenido = p.id_contenido
                 WHERE c.estado = \'activo\' AND p.usuario = ? AND p.minuto_actual < p.duracion_total
                 ORDER BY p.fecha_visto DESC
                 LIMIT ?'
            );
            $ps->bindValue(1, $perfilKey, PDO::PARAM_STR);
            $ps->bindValue(2, $limite, PDO::PARAM_INT);
            $ps->execute();

            while ($row = $ps->fetch()) {
                $min = (int) $row['minuto_actual'];
                $tot = (int) $row['duracion_total'];
                $lista[] = [
                    'id'         => (string) $row['id_contenido'],
                    'titulo'     => (string) $row['titulo'],
                    'genero'     => (string) $row['genero'],
                    'imagen_url' => (string) $row['imagen_url'],
                    'pct'        => (string) ($tot > 0 ? (int) round(($min * 100.0) / $tot) : 0),
                ];
            }
        } catch (Throwable $e) {
            error_log('ProgresoDAO::continuarViendo() error: ' . $e->getMessage());
        }
        return $lista;
    }
}
