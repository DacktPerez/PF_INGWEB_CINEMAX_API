# API CinemaxPlus 0.1

API JSON propia en PHP 8 sobre la tabla `contenido`. La usa el panel administrativo `admin_peliculas.php`; el catálogo y el reproductor usan los DAO de la misma base.

- **Base con XAMPP:** `http://localhost/PF_INGWEB_CINEMAX_API/api/v1`
- **Base con Docker:** `http://127.0.0.1:8080/api/v1`
- **Contrato OpenAPI:** `docs/openapi.yaml`
- **Colección Postman:** `docs/cinemax-api-01.postman_collection.json`
- **Peticiones VS Code:** `docs/api.http`

## 1. Convenciones

- Todas las respuestas son `application/json; charset=utf-8`, salvo `204` (sin cuerpo).
- Éxito: `{"success": true, "data": ...}`. Los listados agregan `meta` con paginación.
- Error: `{"success": false, "error": {"code": "...", "message": "...", "details": {...}}}`.
- Los campos de `contenido` se devuelven como `id`, `titulo`, `genero`, `anio`, `duracion`, `imagen_url`, `estado`; `video_url` y `version` solo para administradores.
- Los errores internos no exponen trazas; se registran en el log de PHP.

## 2. Autenticación y permisos

| Operación | Sesión | Rol | CSRF | ETag |
|---|---|---|---|---|
| `GET` colección con `estado=activo` (por defecto) | No | — | — | — |
| `GET` colección con `estado=inactivo` o `estado=todos` | Sí | Administrador verificado | — | — |
| `GET` detalle activo | No | — | — | — |
| `GET` detalle inactivo o con `video_url`/`version` | Sí | Administrador verificado | — | Se devuelve `ETag` |
| `POST` | Sí | Administrador verificado | Sí | — |
| `PUT` | Sí | Administrador verificado | Sí | `If-Match` obligatorio |
| `DELETE` | Sí | Administrador verificado | Sí | — |

- La sesión es la cookie `PHPSESSID` que crea `config/bootstrap.php`.
- El administrador debe tener `rol = 'administrador'` y `verificado = 1` en la tabla `cliente`; se consulta en cada petición.
- Las escrituras exigen `X-Requested-With: XMLHttpRequest` y `X-CSRF-Token` con el token de la sesión.
- El token CSRF se genera al iniciar sesión y se publica en `admin_peliculas.php`:
  `<meta name="csrf-token" content="...">`.
- `PUT` exige `If-Match: "<version>"` con el `ETag` recibido en el último `GET`/`PUT`.

## 3. Resumen de endpoints

| Método | Ruta | Propósito | Autenticación |
|---|---|---|---|
| GET | `/api/v1/peliculas` | Listar títulos con filtros y paginación | Público (activos); admin para inactivos/todos |
| GET | `/api/v1/peliculas/{id}` | Consultar un título | Público (activo); admin para inactivo |
| POST | `/api/v1/peliculas` | Crear un título | Administrador + CSRF |
| PUT | `/api/v1/peliculas/{id}` | Reemplazar un título | Administrador + CSRF + `If-Match` |
| DELETE | `/api/v1/peliculas/{id}` | Desactivar (baja lógica) | Administrador + CSRF |

## 4. GET /api/v1/peliculas

**Propósito:** listar la colección con filtros, orden y paginación.

**Parámetros de consulta**

| Parámetro | Tipo | Valores | Por defecto |
|---|---|---|---|
| `genero` | string | Acción, Comedia, Terror, Drama, Ciencia Ficción, Animación, Aventura | todos |
| `buscar` | string | Texto de hasta 100 caracteres; busca en el título | — |
| `orden` | string | `id`, `titulo`, `anio`, `duracion` | `id` |
| `direccion` | string | `asc`, `desc` | `asc` |
| `pagina` | integer | ≥ 1 | 1 |
| `limite` | integer | 1 a 100 | 20 |
| `estado` | string | `activo`, `inactivo`, `todos` | `activo` |

`estado=inactivo` y `estado=todos` requieren administrador.

**Solicitud**

```bash
curl "http://localhost/PF_INGWEB_CINEMAX_API/api/v1/peliculas?genero=Animaci%C3%B3n&limite=2"
```

**Respuesta 200**

```json
{
  "success": true,
  "data": [
    {
      "id": 51,
      "titulo": "Toy Story",
      "genero": "Animación",
      "anio": 1995,
      "duracion": 120,
      "imagen_url": "https://img.youtube.com/vi/c51ND9Hdbw0/hqdefault.jpg",
      "estado": "activo"
    },
    {
      "id": 52,
      "titulo": "Spirited Away",
      "genero": "Animación",
      "anio": 2001,
      "duracion": 120,
      "imagen_url": "https://img.youtube.com/vi/ByXuk9QqQkk/hqdefault.jpg",
      "estado": "activo"
    }
  ],
  "meta": {
    "pagina": 1,
    "limite": 2,
    "total": 5,
    "total_paginas": 3
  }
}
```

**Errores**

| Código | Cuándo |
|---|---|
| 401 `UNAUTHENTICATED` | `estado=inactivo` o `estado=todos` sin sesión |
| 403 `FORBIDDEN` | Sesión sin rol administrador |
| 422 `VALIDATION_ERROR` | Filtro inválido (p. ej. `limite=101`) |

```json
{"success":false,"error":{"code":"VALIDATION_ERROR","message":"Datos inválidos.","details":{"limite":"Filtro inválido."}}}
```

## 5. GET /api/v1/peliculas/{id}

**Propósito:** consultar un título por su identificador.

**Parámetro de ruta:** `id` entero ≥ 1.

**Solicitud**

```bash
curl "http://localhost/PF_INGWEB_CINEMAX_API/api/v1/peliculas/1"
```

**Respuesta 200 (público)**

```json
{
  "success": true,
  "data": {
    "id": 1,
    "titulo": "Mad Max: Fury Road",
    "genero": "Acción",
    "anio": 2015,
    "duracion": 120,
    "imagen_url": "https://img.youtube.com/vi/hEJnMQG9ev8/hqdefault.jpg",
    "estado": "activo"
  }
}
```

**Respuesta 200 (administrador):** agrega `video_url` y `version`, y la cabecera `ETag: "1"`.

```json
{
  "success": true,
  "data": {
    "id": 1,
    "titulo": "Mad Max: Fury Road",
    "genero": "Acción",
    "anio": 2015,
    "duracion": 120,
    "imagen_url": "https://img.youtube.com/vi/hEJnMQG9ev8/hqdefault.jpg",
    "estado": "activo",
    "video_url": "https://interactive-examples.mdn.mozilla.net/media/cc0-videos/friday.mp4",
    "version": 1
  }
}
```

**Errores**

- `400 MALFORMED_REQUEST`: `id` no numérico o menor a 1.
- `404 MOVIE_NOT_FOUND`: no existe o está inactivo para el público.

```json
{"success":false,"error":{"code":"MOVIE_NOT_FOUND","message":"Título inexistente."}}
```

## 6. POST /api/v1/peliculas

**Propósito:** crear un título.

**Autenticación:** administrador + CSRF + `X-Requested-With`.

**Cuerpo JSON**

| Campo | Tipo | Requerido | Regla |
|---|---|---|---|
| `titulo` | string | Sí | 1 a 150, sin espacios al inicio/fin |
| `genero` | string | Sí | Uno de los siete géneros |
| `anio` | integer | Sí | 1888 a año actual + 1 |
| `duracion` | integer | Sí | 1 a 600 minutos |
| `imagen_url` | string | Sí | URL http/https, hasta 255 |
| `video_url` | string/null | No | URL http/https o `null` |
| `estado` | string | No | `activo` (por defecto) o `inactivo` |

**Solicitud**

```bash
curl -s -b cookies.txt -X POST \
  "http://localhost/PF_INGWEB_CINEMAX_API/api/v1/peliculas" \
  -H "Content-Type: application/json" \
  -H "X-Requested-With: XMLHttpRequest" \
  -H "X-CSRF-Token: $CSRF" \
  -d '{
    "titulo": "Documentacion API",
    "genero": "Drama",
    "anio": 2024,
    "duracion": 100,
    "imagen_url": "https://example.com/doc.jpg",
    "video_url": null,
    "estado": "activo"
  }'
```

**Respuesta 201**

Cabeceras: `Location: /PF_INGWEB_CINEMAX_API/api/v1/peliculas/61`, `ETag: "1"`.

```json
{
  "success": true,
  "data": {
    "id": 61,
    "titulo": "Documentacion API",
    "genero": "Drama",
    "anio": 2024,
    "duracion": 100,
    "imagen_url": "https://example.com/doc.jpg",
    "video_url": null,
    "estado": "activo",
    "version": 1
  }
}
```

**Errores**

- `400 MALFORMED_REQUEST`: cuerpo que no es un objeto JSON.
- `401 UNAUTHENTICATED`: sin sesión.
- `403 FORBIDDEN`: sin CSRF o sin rol administrador.
- `422 VALIDATION_ERROR`: campos inválidos; `details` indica cada campo.

```json
{"success":false,"error":{"code":"VALIDATION_ERROR","message":"Datos inválidos.","details":{"titulo":"Valor ausente o fuera del rango permitido.","genero":"Valor ausente o fuera del rango permitido."}}}
```

## 7. PUT /api/v1/peliculas/{id}

**Propósito:** reemplazar los campos editables de un título (incluido `estado`).

**Autenticación:** administrador + CSRF + `If-Match: "<version>"`.

**Cuerpo:** los mismos campos que `POST`, con `estado` obligatorio.

**Solicitud**

```bash
curl -s -b cookies.txt -X PUT \
  "http://localhost/PF_INGWEB_CINEMAX_API/api/v1/peliculas/61" \
  -H "Content-Type: application/json" \
  -H "X-Requested-With: XMLHttpRequest" \
  -H "X-CSRF-Token: $CSRF" \
  -H 'If-Match: "1"' \
  -d '{
    "titulo": "Documentacion API",
    "genero": "Drama",
    "anio": 2024,
    "duracion": 101,
    "imagen_url": "https://example.com/doc.jpg",
    "video_url": null,
    "estado": "activo"
  }'
```

**Respuesta 200**

Cabecera `ETag: "2"`; `data.version` pasa a 2.

```json
{
  "success": true,
  "data": {
    "id": 61,
    "titulo": "Documentacion API",
    "genero": "Drama",
    "anio": 2024,
    "duracion": 101,
    "imagen_url": "https://example.com/doc.jpg",
    "video_url": null,
    "estado": "activo",
    "version": 2
  }
}
```

**Errores**

- `400 MALFORMED_REQUEST`: JSON inválido o id inválido.
- `401 UNAUTHENTICATED`, `403 FORBIDDEN`.
- `404 MOVIE_NOT_FOUND`.
- `412 STALE_VERSION`: falta `If-Match` o la versión ya cambió; hay que recargar el título.
- `422 VALIDATION_ERROR`.

```json
{"success":false,"error":{"code":"STALE_VERSION","message":"Recargue el título antes de editar."}}
```

## 8. DELETE /api/v1/peliculas/{id}

**Propósito:** desactivar un título (baja lógica). Conserva el id, el historial de favoritos, avance y “Ver más tarde”.

**Autenticación:** administrador + CSRF.

**Solicitud**

```bash
curl -s -b cookies.txt -X DELETE \
  "http://localhost/PF_INGWEB_CINEMAX_API/api/v1/peliculas/61" \
  -H "X-Requested-With: XMLHttpRequest" \
  -H "X-CSRF-Token: $CSRF"
```

**Respuesta 204:** sin cuerpo. Repetir la operación también devuelve 204 (idempotente).

**Reactivar:** `PUT` con `estado: "activo"` y el `If-Match` vigente.

**Errores:** `400` id inválido, `401`, `403`, `404` si no existe.

## 9. Errores globales

| Código | Cuerpo | Cuándo |
|---|---|---|
| `404` | `{"success":false,"error":{"code":"ROUTE_NOT_FOUND","message":"Ruta inexistente."}}` | Ruta fuera de `/v1/peliculas` |
| `405` | `{"success":false,"error":{"code":"METHOD_NOT_ALLOWED","message":"Método no permitido."}}` + `Allow` | Método no permitido para la ruta |
| `400` | `{"success":false,"error":{"code":"MALFORMED_REQUEST","message":"Identificador inválido."}}` | Id no numérico |
| `500` | `{"success":false,"error":{"code":"INTERNAL_ERROR","message":"Error interno."}}` | Error no controlado |

Ejemplo de `405`:

```
HTTP/1.1 405 Method Not Allowed
Allow: GET, POST
```

## 10. Flujo de prueba con curl

```bash
BASE=http://localhost/PF_INGWEB_CINEMAX_API
COOKIES=cookies.txt
CSRF=""

# 1. Iniciar sesión como administrador (guarda la cookie de sesión)
curl -s -c "$COOKIES" -d "email=admin@test.com&password=123456" "$BASE/login.php"

# 2. Abrir el panel y extraer el token CSRF del meta
CSRF=$(curl -s -b "$COOKIES" "$BASE/admin_peliculas.php" \
  | sed -n 's/.*name="csrf-token" content="\([^"]*\)".*/\1/p')
echo "CSRF: $CSRF"

# 3. Listar como público
curl -s "$BASE/api/v1/peliculas?limite=2"

# 4. Crear un título
curl -s -b "$COOKIES" -X POST "$BASE/api/v1/peliculas" \
  -H "Content-Type: application/json" \
  -H "X-Requested-With: XMLHttpRequest" \
  -H "X-CSRF-Token: $CSRF" \
  -d '{"titulo":"Prueba curl","genero":"Drama","anio":2024,"duracion":100,"imagen_url":"https://example.com/curl.jpg","video_url":null}'

# 5. Editar con la versión vigente
curl -s -b "$COOKIES" -X PUT "$BASE/api/v1/peliculas/61" \
  -H "Content-Type: application/json" \
  -H "X-Requested-With: XMLHttpRequest" \
  -H "X-CSRF-Token: $CSRF" \
  -H 'If-Match: "1"' \
  -d '{"titulo":"Prueba curl editada","genero":"Drama","anio":2024,"duracion":101,"imagen_url":"https://example.com/curl.jpg","video_url":null,"estado":"activo"}'

# 6. Desactivar
curl -s -b "$COOKIES" -X DELETE "$BASE/api/v1/peliculas/61" \
  -H "X-Requested-With: XMLHttpRequest" \
  -H "X-CSRF-Token: $CSRF"
```

En PowerShell, usa `curl.exe` y adapta las comillas; la colección Postman evita ese trabajo.

## 11. Colecciones y herramientas

- **Postman:** importa `docs/cinemax-api-01.postman_collection.json`. Las variables ya traen `baseUrl` (`http://localhost/PF_INGWEB_CINEMAX_API`), `email` (`admin@test.com`) y `password` (`123456`). El ítem 2 extrae el CSRF y lo guarda en `{{csrfToken}}`.
- **VS Code REST Client:** abre `docs/api.http`, ejecuta el login y el panel, copia el token en `@csrf` y ejecuta las demás peticiones.
- **Smoke:** `tests/api-smoke.ps1` valida rutas públicas y bloqueos de archivos (requiere PowerShell 7).
- **Evidencias JSON:** `docs/pruebas/evidencias/api-listado.json` y `api-crud.json` documentan respuestas reales de la API.

## 12. Seguridad y limitaciones

- No se devuelven contraseñas, hashes ni `password_salt`.
- `video_url` se omite a los visitantes; solo el administrador lo recibe.
- Las consultas usan PDO con parámetros; los filtros se validan contra listas blancas.
- El `DELETE` es lógico para no romper el historial de los perfiles.
- No hay CORS: la API está pensada para el mismo origen de la aplicación.
- No hay rate limiting ni tokens de API; la autenticación es por sesión y CSRF, adecuada para el alcance académico.
- El pago es simulado; la API no procesa pagos.
