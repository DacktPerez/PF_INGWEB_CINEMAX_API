# Casos de prueba y resultados

**Proyecto:** CinemaxPlus - Guía de Actividad N.º 12
**Fecha de ejecución:** 6 de diciembre de 2026
**Entorno:** Windows 11 · XAMPP con PHP 8.2.12 · MariaDB 10.4.32 · Google Chrome
**Aplicación:** `http://localhost/PF_INGWEB_CINEMAX_API`
**Herramientas:** Google Chrome (escritorio `1280×800` y vista móvil `375×812`), Postman (`docs/cinemax-api-01.postman_collection.json`), `docs/api.http`, `curl` y `tests/api-smoke.ps1`
**Resultado global:** **29 de 29 pruebas aprobadas**

> Antes de ejecutar pruebas se recomienda reinstalar la semilla con `mysql -u root < database_mariadb.sql`.

## Resumen por tipo de caso

| Tipo exigido por la guía | Casos | Estado |
|---|---|---|
| Proceso principal completo | CP-01 | Aprobado |
| Operaciones sobre la entidad principal | CP-02, CP-17 a CP-20 | Aprobado |
| Datos inválidos y campos obligatorios | CP-03 a CP-11 | Aprobado |
| Acceso a funciones sin permisos | CP-12 a CP-16 | Aprobado |
| Respuestas correctas y errores de la API | CP-11, CP-14, CP-17 a CP-20 | Aprobado |
| Navegación y visualización en móvil y computadora | CP-21 a CP-25 | Aprobado |
| Actualización de datos de la cuenta | CP-26 | Aprobado |
| Listas del usuario (favoritos y "Ver más tarde") | CP-27, CP-28 | Aprobado |
| Información pública del visitante | CP-29 | Aprobado |

## Casos detallados

| ID | RF / CU | Pasos | Resultado esperado | Resultado obtenido | Estado | Evidencia |
|---|---|---|---|---|---|---|
| CP-01 | RF-01, RF-04, RF-05, RF-07, RF-08, RF-10 / CU-01, CU-04, CU-05, CU-07, CU-08, CU-11, CU-12 | Registro nuevo -> login -> elegir Regular -> crear perfil -> filtrar Acción -> abrir reproductor -> guardar avance -> reporte de avance -> reporte de cuenta | Cuenta creada, sesión iniciada, perfil visible, catálogo filtrado, reproductor abierto, avance guardado y visible en reportes | Recorrido completado; `POST /reproductor.php` devolvió `{"ok":true}` y el avance se mostró en el reporte | Aprobado | `capturas/01-flujo-principal/01-flujo-principal-reporte.png` |
| CP-02 | RF-11 / CU-13 | Login administrador -> abrir panel -> crear título -> editarlo -> desactivarlo -> reactivarlo | Título creado, editado, inactivo y activo; mensaje “Cambios guardados.” | Operación CRUD completa mediante la API; lista actualizada | Aprobado | `capturas/02-admin-crud/02-admin-catalogo.png` |
| CP-03 | RF-01 / CU-01 | `POST /registro.php` con nombre vacío, correo `invalido` y contraseña `123` | Rechazo con mensaje de datos inválidos | HTTP 200 con “Datos inválidos. Verifica todos los campos.” | Aprobado | Verificación HTTP |
| CP-04 | RF-01 / CU-01 | `POST /registro.php` con `carlos@gmail.com` | Rechazo por correo existente | “El correo ya está registrado.” | Aprobado | Verificación HTTP |
| CP-05 | RF-01 / CU-01 | `POST /registro.php` con contraseñas distintas | Rechazo por confirmación | “Las contraseñas no coinciden.” | Aprobado | Verificación HTTP |
| CP-06 | RF-01 / CU-01 | Abrir registro vacío y pulsar “Crear cuenta” | Mensajes de nombre, correo y contraseña obligatorios | Los tres mensajes visibles, sin enviar el formulario | Aprobado | `capturas/03-validaciones/03-registro-campos-obligatorios.png` |
| CP-07 | RF-06 / CU-06 | Elegir Premium -> tarjeta `4111 1111 1111 1112` -> enviar sin JS | Rechazo por Luhn en el servidor | “Número de tarjeta inválido. No supera la verificación del algoritmo de Luhn.” | Aprobado | `capturas/03-validaciones/03-pago-tarjeta-invalida.png` |
| CP-08 | RF-06 / CU-06 | Elegir Premium -> tarjeta válida con expiración `01/20` | Rechazo por tarjeta vencida | “La tarjeta está vencida.” | Aprobado | Verificación HTTP |
| CP-09 | RF-04 / CU-04 | `POST /usuarios.php` con nombre vacío y con 51 caracteres | Rechazo por longitud | “El nombre debe tener entre 1 y 50 caracteres.” en ambos casos | Aprobado | Verificación HTTP |
| CP-10 | RF-03 / CU-03 | Login `diego@cinemax.test` -> `POST /perfil.php` con el correo de Carlos | Rechazo por correo duplicado | “Ese correo ya está registrado por otra cuenta.” | Aprobado | Verificación HTTP |
| CP-11 | RF-12 / CU-14 | Admin -> `POST /api/v1/peliculas` con título vacío, género inválido y año 1800 | 422 con detalle por campo | HTTP 422, `VALIDATION_ERROR`, detalle en `titulo` | Aprobado | Postman / `api.http` |
| CP-12 | RF-13 / CU-15 | Sin sesión: visitar `/usuarios.php` y pedir `/reporte_cuenta.php` | Redirección al login | `302` a `login.php` y visita redirigida | Aprobado | Verificación HTTP |
| CP-13 | RF-13 / CU-15 | Login cliente -> pedir `/admin_peliculas.php` | 403 | HTTP 403 con “Acceso restringido.” | Aprobado | Verificación HTTP |
| CP-14 | RF-12 / CU-14 | Sin sesión: `GET ?estado=inactivo` y `POST /api/v1/peliculas`; como admin: `POST` sin CSRF | 401 sin sesión y 403 sin CSRF | 401 `UNAUTHENTICATED` y 403 `FORBIDDEN` | Aprobado | Postman / `api.http` |
| CP-15 | RF-13 / CU-15 | Cliente abre el panel administrativo en el navegador | Pantalla de acceso restringido | Texto “Acceso restringido.” visible | Aprobado | `capturas/04-permisos/04-acceso-denegado.png` |
| CP-16 | RF-13 / CU-15 | Pedir por HTTP `.sql`, migración, OpenAPI y checker | 403 para archivos y 404 para el checker CLI | 403/403/403 y 404 | Aprobado | `tests/api-smoke.ps1` |
| CP-17 | RF-12 / CU-14 | `GET /api/v1/peliculas` | 200, JSON, colección no vacía, sin `video_url` | 200, `success=true`, 35 títulos, sin `video_url` | Aprobado | `evidencias/api-listado.json` |
| CP-18 | RF-12 / CU-14 | `GET /api/v1/peliculas/1` y filtro `genero=Animación&limite=2` | Detalle y filtro correctos | 200 con id 1; 2 títulos de Animación | Aprobado | `tests/api-smoke.ps1` |
| CP-19 | RF-12 / CU-14 | Id inexistente, límite 101, ruta desconocida, PATCH y estado inactivo anónimo | 404, 422, 404, 405 con `Allow` y 401 | Códigos y mensajes de error esperados | Aprobado | `tests/api-smoke.ps1` |
| CP-20 | RF-12 / CU-14 | Admin: crear -> leer ETag -> PUT sin y con `If-Match` -> PUT obsoleto -> DELETE -> GET público -> reactivar | 201/200/412/200/412/204/404 | Ciclo completo con ETag y baja lógica | Aprobado | `evidencias/api-crud.json` |
| CP-21 | RF-07 / CU-07 | Portada a 1280×800 | Hero, botones y noticias visibles; sin enlaces vacíos | Correcto; `href="#"` no existe | Aprobado | `capturas/06-movil-escritorio/06-portada-escritorio.png` |
| CP-22 | RF-07 / CU-07 | Portada a 375×812 | Sin desborde horizontal; botones visibles | `scrollWidth <= innerWidth`; botones visibles | Aprobado | `capturas/06-movil-escritorio/06-portada-movil.png` |
| CP-23 | RF-07, RF-13 / CU-07, CU-15 | Catálogo móvil -> abrir menú -> “Mis Favoritos” | Menú desplegable visible y navegación a favoritos | Menú abierto y URL `favoritos.php` | Aprobado | `capturas/06-movil-escritorio/06-menu-movil.png` y `06-favoritos-movil.png` |
| CP-24 | RF-07 / CU-07 | Catálogo a 1280×800 | Menú horizontal visible, sin hamburguesa | Menú visible; `.nav-toggle` oculto | Aprobado | `capturas/06-movil-escritorio/06-catalogo-escritorio.png` |
| CP-25 | RF-10 / CU-12 | Reporte de cuenta a 375×812 | Sin desborde horizontal | `scrollWidth 375`, contenido visible | Aprobado | `capturas/06-movil-escritorio/06-cuenta-movil.png` |
| CP-26 | RF-03 / CU-03 | Registro nuevo -> login -> cambiar nombre, correo y contraseña -> logout -> login con datos nuevos -> reporte de cuenta | Cambios guardados y login con la nueva contraseña | “Datos actualizados correctamente.” y nombre nuevo en el reporte | Aprobado | `capturas/07-perfil/07-perfil-actualizado.png` |
| CP-27 | RF-09 / CU-09 | Catálogo del perfil -> favorito en “John Wick 4” -> abrir Mis Favoritos -> quitarlo | El título queda en favoritos y se puede quitar | Botón con clase `favorito`, título visible en la lista y eliminado al pulsar “Quitar” | Aprobado | `capturas/08-favoritos/08-favorito-agregado.png` |
| CP-28 | RF-09 / CU-10 | Catálogo -> reloj de “Ver más tarde” en “John Wick 4” -> comprobar fila y quitarlo | La fila aparece con el título y desaparece al quitarlo | Fila “Ver más tarde” visible, tarjeta `verdespues-item-2` y sección oculta al quitar | Aprobado | `capturas/08-favoritos/08-ver-mas-tarde.png` |
| CP-29 | RF-05 / CU-16 | Sin sesión: abrir planes y equipo | Planes y equipo visibles; contratar lleva al login | Planes Regular/Premium visibles, botón “Inicia sesión para contratar” y equipo visible | Aprobado | `capturas/09-publico/09-planes-visitante.png` |

## Evidencias complementarias

- **Respuestas JSON de la API:** `docs/pruebas/evidencias/api-listado.json` y `api-crud.json`.
- **Capturas:** `docs/pruebas/capturas/` (15 PNG reales).
- **Colecciones reproducibles:** `docs/cinemax-api-01.postman_collection.json`, `docs/api.http` y `tests/api-smoke.ps1`.
- **Semilla restaurable:** `database_mariadb.sql` (InnoDB, claves foráneas, cuentas demo).

## Cómo reproducir las pruebas de API

```powershell
# 1. Restaurar la base de demostración
C:\xampp\mysql\bin\mysql.exe -u root < database_mariadb.sql

# 2. Ejecutar el smoke test de endpoints (PowerShell 7)
pwsh tests/api-smoke.ps1 -BaseUrl http://localhost/PF_INGWEB_CINEMAX_API
```

También se puede importar `docs/cinemax-api-01.postman_collection.json` en Postman o ejecutar `docs/api.http` en VS Code (REST Client).
