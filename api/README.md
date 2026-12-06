# Cómo funciona la API de CINEMAX

La API 0.1.0 gestiona películas y series de la tabla `contenido`. La pantalla de administración consume JSON mediante `fetch`. El catálogo y el reproductor siguen usando los DAO de PHP sobre la misma tabla.

## Recorrido de una petición

1. Apache dirige `/api/v1/peliculas` al [controlador de entrada](index.php). Allí se resuelven la ruta y el método, se comprueban los permisos, se ejecuta SQL con PDO y se construye la respuesta JSON.
2. El [bootstrap compartido](../config/bootstrap.php) abre la sesión de CINEMAX. La API lee de MariaDB el rol y la verificación actuales. El [validador](validacion.php) comprueba filtros y campos antes de usarlos en la consulta.
3. La [pantalla administrativa](../admin_peliculas.php) entrega el token CSRF a su [cliente JavaScript](admin.js). Las escrituras envían la cookie de sesión, `X-CSRF-Token` y `X-Requested-With: XMLHttpRequest`.

| Operación | Resultado |
|---|---|
| GET colección o detalle | El visitante ve títulos activos y metadatos. El administrador puede consultar inactivos y recibe también el enlace de video y la versión. |
| POST colección | Crea el título. Devuelve 201, `Location` y `ETag`. |
| PUT detalle | Reemplaza los campos editables, incluido `estado`. Enviar el último `ETag` como `If-Match`. Si otro administrador cambió el título, devuelve 412 y hay que recargar. |
| DELETE detalle | Marca el título como inactivo. Devuelve 204 incluso al repetir la baja. PUT con `estado=activo` permite reactivarlo. |

La baja conserva el ID y el historial de los perfiles. Los DAO filtran por disponibilidad para que favoritos, pendientes y avance vuelvan a mostrarse al reactivar el título.

**Para probarlo:** arranca el proyecto con el [README de instalación](../README.md), consulta el [contrato OpenAPI](../docs/openapi.yaml) o ejecuta la [colección administrativa de Postman](../docs/cinemax-api-01.postman_collection.json).
