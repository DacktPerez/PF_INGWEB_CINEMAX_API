<?php
declare(strict_types=1);

const GENEROS = ['Acción','Comedia','Terror','Drama','Ciencia Ficción','Animación','Aventura'];

function peliculaDatos(stdClass $obj, bool $alta): array
{
    $d = [];
    $errors = [];
    foreach (['titulo','genero','anio','duracion','imagen_url','video_url','estado'] as $campo) {
        $v = $obj->$campo ?? null;
        if ($campo === 'estado' && $alta && !property_exists($obj, 'estado')) {
            $v = 'activo';
        }
        $ok = match ($campo) {
            'titulo' => is_string($v) && $v !== '' && $v === trim($v) && mb_strlen($v) <= 150,
            'genero' => in_array($v, GENEROS, true),
            'anio' => is_int($v) && $v >= 1888 && $v <= (int)date('Y') + 1,
            'duracion' => is_int($v) && $v >= 1 && $v <= 600,
            'estado' => in_array($v, ['activo','inactivo'], true),
            default => ($campo === 'video_url' && $v === null) || (is_string($v) && strlen($v) <= 255
                && filter_var($v, FILTER_VALIDATE_URL) && in_array(parse_url($v, PHP_URL_SCHEME), ['http','https'], true)
                && parse_url($v, PHP_URL_USER) === null),
        };
        if (!$ok) {
            $errors[$campo] = 'Valor ausente o fuera del rango permitido.';
        }
        $d[$campo] = $v;
    }
    if ($errors) {
        errorApi(422, 'VALIDATION_ERROR', 'Datos inválidos.', $errors);
    }
    return $d;
}

function filtrosPeliculas(array $q): array
{
    $f = ['genero'=>null,'buscar'=>'','orden'=>'id','direccion'=>'asc','pagina'=>1,'limite'=>20,'estado'=>'activo'];
    $errors = [];
    foreach ($f as $campo => $default) {
        if (!array_key_exists($campo, $q)) {
            continue;
        }
        $v = $q[$campo];
        $ok = is_string($v) && match ($campo) {
            'genero' => in_array($v, GENEROS, true),
            'buscar' => mb_check_encoding($v, 'UTF-8') && mb_strlen($v) <= 100,
            'orden' => in_array($v, ['id','titulo','anio','duracion'], true),
            'direccion' => in_array($v, ['asc','desc'], true),
            'estado' => in_array($v, ['activo','inactivo','todos'], true),
            default => ctype_digit($v) && filter_var($v, FILTER_VALIDATE_INT) !== false &&
                (int)$v >= 1 && ($campo !== 'limite' || (int)$v <= 100),
        };
        if (!$ok) {
            $errors[$campo] = 'Filtro inválido.';
        }
        $f[$campo] = $ok && is_int($default) ? (int)$v : $v;
    }
    if ($errors) {
        errorApi(422, 'VALIDATION_ERROR', 'Datos inválidos.', $errors);
    }
    return $f;
}
