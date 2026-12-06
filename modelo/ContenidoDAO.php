<?php
declare(strict_types=1);

class ContenidoDAO
{
    private static function columnasApi(bool $admin): string
    {
        $cols = 'id_contenido AS id, titulo, genero, anio, duracion_min AS duracion, imagen_url, estado';
        return $admin ? $cols . ', video_url, version' : $cols;
    }

    public static function getAll(): array
    {
        return self::ejecutar(
            'SELECT id_contenido, titulo, genero, imagen_url, video_url
             FROM contenido WHERE estado = \'activo\' ORDER BY genero, titulo'
        );
    }

    public static function getByGenero(string $genero): array
    {
        return self::ejecutar(
            'SELECT id_contenido, titulo, genero, imagen_url, video_url
             FROM contenido WHERE estado = \'activo\' AND genero = ? ORDER BY titulo',
            $genero
        );
    }

    public static function getById(int $id): ?array
    {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare(
            'SELECT id_contenido, titulo, genero, imagen_url, video_url, duracion_min
             FROM contenido WHERE estado = \'activo\' AND id_contenido = ?'
        );
        $ps->execute([$id]);
        $row = $ps->fetch();
        if (!$row) {
            return null;
        }
        return [
            'id'           => (string) $row['id_contenido'],
            'titulo'       => (string) $row['titulo'],
            'genero'       => (string) $row['genero'],
            'imagen_url'   => (string) $row['imagen_url'],
            'video_url'    => (string) ($row['video_url'] ?? ''),
            'duracion_min' => (string) $row['duracion_min'],
        ];
    }

    public static function getGeneros(): array
    {
        $con = ConexionDB::getConexion();
        $st  = $con->query('SELECT DISTINCT genero FROM contenido WHERE estado = \'activo\' ORDER BY genero');
        return $st->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Detalle para la API v1 (respeta visibilidad de campos y estado segun rol). */
    public static function obtenerParaApi(int $id, bool $admin): ?array
    {
        $con = ConexionDB::getConexion();
        $sql = 'SELECT ' . self::columnasApi($admin) . ' FROM contenido WHERE id_contenido = ?'
            . ($admin ? '' : " AND estado = 'activo'");
        $st = $con->prepare($sql);
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Listado paginado y filtrado para la API v1. */
    public static function listarParaApi(array $f, bool $admin): array
    {
        $con  = ConexionDB::getConexion();
        $cond = [];
        $args = [];
        foreach (['estado', 'genero'] as $campo) {
            if (!empty($f[$campo]) && $f[$campo] !== 'todos') {
                $cond[] = "$campo = ?";
                $args[] = $f[$campo];
            }
        }
        if ($f['buscar'] !== '') {
            $cond[] = "titulo LIKE ? ESCAPE '!'";
            $args[] = '%' . strtr($f['buscar'], ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        }
        $where = $cond ? ' WHERE ' . implode(' AND ', $cond) : '';

        $count = $con->prepare('SELECT COUNT(*) FROM contenido' . $where);
        $count->execute($args);
        $total   = (int) $count->fetchColumn();
        $paginas = (int) ceil($total / $f['limite']);

        $rows = [];
        if ($f['pagina'] <= $paginas) {
            $orden = ['id' => 'id_contenido', 'titulo' => 'titulo', 'anio' => 'anio', 'duracion' => 'duracion_min'][$f['orden']];
            $dir   = $f['direccion'] === 'desc' ? 'DESC' : 'ASC';
            $sql   = 'SELECT ' . self::columnasApi($admin) . " FROM contenido$where ORDER BY $orden $dir, id_contenido LIMIT ? OFFSET ?";
            $st    = $con->prepare($sql);
            $st->execute([...$args, $f['limite'], ($f['pagina'] - 1) * $f['limite']]);
            $rows = $st->fetchAll();
        }

        return [
            'rows' => $rows,
            'meta' => [
                'pagina'        => $f['pagina'],
                'limite'        => $f['limite'],
                'total'         => $total,
                'total_paginas' => $paginas,
            ],
        ];
    }

    /** Crea un titulo desde la API v1 y devuelve el nuevo ID. */
    public static function crearParaApi(array $d): int
    {
        $con = ConexionDB::getConexion();
        $st  = $con->prepare(
            'INSERT INTO contenido (titulo, genero, anio, duracion_min, imagen_url, video_url, estado)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $st->execute([
            $d['titulo'],
            $d['genero'],
            $d['anio'],
            $d['duracion'],
            $d['imagen_url'],
            $d['video_url'],
            $d['estado'],
        ]);
        return (int) $con->lastInsertId();
    }

    /** Actualiza un titulo con bloqueo optimista por version. Devuelve true si actualizo 1 fila. */
    public static function actualizarParaApi(int $id, array $d, int $versionEsperada): bool
    {
        $con = ConexionDB::getConexion();
        $st  = $con->prepare(
            'UPDATE contenido
             SET titulo = ?, genero = ?, anio = ?, duracion_min = ?, imagen_url = ?, video_url = ?, estado = ?, version = version + 1
             WHERE id_contenido = ? AND version = ?'
        );
        $st->execute([
            $d['titulo'],
            $d['genero'],
            $d['anio'],
            $d['duracion'],
            $d['imagen_url'],
            $d['video_url'],
            $d['estado'],
            $id,
            $versionEsperada,
        ]);
        return $st->rowCount() === 1;
    }

    /** Baja logica idempotente (estado = inactivo). */
    public static function desactivarParaApi(int $id): void
    {
        $con = ConexionDB::getConexion();
        $st  = $con->prepare(
            "UPDATE contenido SET estado = 'inactivo', version = version + 1
             WHERE id_contenido = ? AND estado = 'activo'"
        );
        $st->execute([$id]);
    }

    private static function ejecutar(string $sql, ?string $param = null): array
    {
        $con = ConexionDB::getConexion();
        $ps  = $con->prepare($sql);
        $ps->execute($param !== null ? [$param] : []);

        $lista = [];
        while ($row = $ps->fetch()) {
            $lista[] = [
                'id'         => (string) $row['id_contenido'],
                'titulo'     => (string) $row['titulo'],
                'genero'     => (string) $row['genero'],
                'imagen_url' => (string) $row['imagen_url'],
                'video_url'  => (string) ($row['video_url'] ?? ''),
            ];
        }
        return $lista;
    }
}
