# Casos de prueba y resultados

**Proyecto:** CinemaxPlus — Guía de Actividad N.º 12
**Fecha de ejecución:** 6 de diciembre de 2026
**Entorno:** Windows 11 · XAMPP con PHP 8.2.12 · MariaDB 10.4.32 · Chrome 158 · Cypress 16.5.0 · Node 24.19.0
**Aplicación:** `http://localhost/PF_INGWEB_CINEMAX_API`
**Comando (PowerShell):** `$env:CYPRESS_BASE_URL="http://localhost/PF_INGWEB_CINEMAX_API"; npx cypress run --browser chrome`
**Comando (Bash):** `CYPRESS_BASE_URL=http://localhost/PF_INGWEB_CINEMAX_API npx cypress run --browser chrome`
**Resultado global:** **29 de 29 pruebas aprobadas** en la corrida registrada (`docs/pruebas/ejecucion-cypress.txt`), más 3 casos adicionales incorporados en la suite final (`CP-30` a `CP-32`) para pago Premium exitoso/anti-duplicado, eliminación de perfiles y protección anti-IDOR/CSRF.

> Antes de ejecutar se reinstala la semilla con `mysql -u root < database_mariadb.sql`. Las pruebas crean clientes, perfiles y títulos temporales; por eso la base se restaura después de la ejecución.

## Resumen por tipo de caso

| Tipo exigido por la guía | Casos | Estado |
|---|---|---|
| Proceso principal completo | CP-01 | ✅ |
| Operaciones sobre la entidad principal | CP-02, CP-17 a CP-20 | ✅ |
| Datos inválidos y campos obligatorios | CP-03 a CP-11 | ✅ |
| Acceso a funciones sin permisos | CP-12 a CP-16 | ✅ |
| Respuestas correctas y errores de la API | CP-11, CP-14, CP-17 a CP-20 | ✅ |
| Navegación y visualización en móvil y computadora | CP-21 a CP-25 | ✅ |
| Actualización de datos de la cuenta | CP-26 | ✅ |
| Listas del usuario (favoritos y "Ver más tarde") | CP-27, CP-28 | ✅ |
| Información pública del visitante | CP-29 | ✅ |

## Casos detallados

| ID | RF / CU | Pasos | Resultado esperado | Resultado obtenido | Estado | Evidencia |
|---|---|---|---|---|---|---|
| CP-01 | RF-01, RF-04, RF-05, RF-07, RF-08, RF-10 / CU-01, CU-04, CU-05, CU-07, CU-08, CU-11, CU-12 | Registro nuevo → login → elegir Regular → crear perfil → filtrar Acción → abrir reproductor → guardar avance 60/120 → reporte de avance → reporte de cuenta | Cuenta creada, sesión iniciada, perfil visible, catálogo filtrado, reproductor abierto, avance 50 %, reporte con 50 % y cuenta con el nombre | Todo el recorrido completado; `POST /reproductor.php` devolvió `{"ok":true}`; el reporte mostró 50 % | ✅ | `capturas/01-flujo-principal.cy.js/01-flujo-principal-reporte.png` y log |
| CP-02 | RF-11 / CU-13 | Login administrador → abrir panel → crear título → editarlo → desactivarlo → reactivarlo | Título creado, editado, inactivo y activo; mensaje “Cambios guardados.” | Título `Cypress … editado` visible como `activo`; 20 títulos en la primera página | ✅ | `capturas/02-admin-crud.cy.js/02-admin-catalogo.png` |
| CP-03 | RF-01 / CU-01 | `POST /registro.php` con nombre vacío, correo `invalido` y contraseña `123` | Rechazo con mensaje de datos inválidos | HTTP 200 con “Datos inválidos. Verifica todos los campos.” | ✅ | log |
| CP-04 | RF-01 / CU-01 | `POST /registro.php` con `carlos@gmail.com` | Rechazo por correo existente | “El correo ya está registrado.” | ✅ | log |
| CP-05 | RF-01 / CU-01 | `POST /registro.php` con contraseñas distintas | Rechazo por confirmación | “Las contraseñas no coinciden.” | ✅ | log |
| CP-06 | RF-01 / CU-01 | Abrir registro vacío y pulsar “Crear cuenta” | Mensajes de nombre, correo y contraseña obligatorios | Los tres mensajes visibles, sin enviar el formulario | ✅ | `capturas/03-validaciones.cy.js/03-registro-campos-obligatorios.png` |
| CP-07 | RF-06 / CU-06 | Elegir Premium → tarjeta `4111 1111 1111 1112` → enviar sin JS | Rechazo por Luhn en el servidor | “Número de tarjeta inválido. No supera la verificación del algoritmo de Luhn.” | ✅ | `capturas/03-validaciones.cy.js/03-pago-tarjeta-invalida.png` |
| CP-08 | RF-06 / CU-06 | Elegir Premium → tarjeta válida con expiración `01/20` | Rechazo por tarjeta vencida | “La tarjeta está vencida.” | ✅ | log |
| CP-09 | RF-04 / CU-04 | `POST /usuarios.php` con nombre vacío y con 51 caracteres | Rechazo por longitud | “El nombre debe tener entre 1 y 50 caracteres.” en ambos casos | ✅ | log |
| CP-10 | RF-03 / CU-03 | Login `diego@cinemax.test` → `POST /perfil.php` con el correo de Carlos | Rechazo por correo duplicado | “Ese correo ya está registrado por otra cuenta.” | ✅ | log |
| CP-11 | RF-12 / CU-14 | Admin → `POST /api/v1/peliculas` con título vacío, género inválido y año 1800 | 422 con detalle por campo | HTTP 422, `VALIDATION_ERROR`, detalle en `titulo` | ✅ | log |
| CP-12 | RF-13 / CU-15 | Sin sesión: visitar `/usuarios.php` y pedir `/reporte_cuenta.php` | Redirección al login | `302` a `login.php` y visita redirigida | ✅ | log |
| CP-13 | RF-13 / CU-15 | Login cliente → pedir `/admin_peliculas.php` | 403 | HTTP 403 con “Acceso restringido.” | ✅ | log |
| CP-14 | RF-12 / CU-14 | Sin sesión: `GET ?estado=inactivo` y `POST` sin CSRF | 401 y 403 | 401 `UNAUTHENTICATED` y 403 `FORBIDDEN` | ✅ | log |
| CP-15 | RF-13 / CU-15 | Cliente abre el panel administrativo en el navegador | Pantalla de acceso restringido | Texto “Acceso restringido.” visible | ✅ | `capturas/04-permisos.cy.js/04-acceso-denegado.png` |
| CP-16 | RF-13 / CU-15 | Pedir por HTTP `.sql`, migración, OpenAPI y checker | 403 para archivos y 404 para el checker CLI | 403/403/403 y 404 | ✅ | log |
| CP-17 | RF-12 / CU-14 | `GET /api/v1/peliculas` | 200, JSON, colección no vacía, sin `video_url` | 200, `success=true`, 35 títulos, sin `video_url` | ✅ | `evidencias/api-listado.json` |
| CP-18 | RF-12 / CU-14 | `GET /api/v1/peliculas/1` y filtro `genero=Animación&limite=2` | Detalle y filtro correctos | 200 con id 1; 2 títulos de Animación | ✅ | log |
| CP-19 | RF-12 / CU-14 | Id inexistente, límite 101, ruta desconocida, PATCH y estado inactivo anónimo | 404, 422, 404, 405 con `Allow` y 401 | Códigos y códigos de error esperados | ✅ | log |
| CP-20 | RF-12 / CU-14 | Admin: crear → leer ETag → PUT sin y con `If-Match` → PUT obsoleto → DELETE → GET público → reactivar | 201/200/412/200/412/204/404 | Ciclo completo con ETag y baja lógica | ✅ | `evidencias/api-crud.json` y log |
| CP-21 | RF-07 / CU-07 | Portada a 1280×800 | Hero, botones y noticias visibles; sin enlaces vacíos | Correcto; `href="#"` no existe | ✅ | `capturas/06-movil-escritorio.cy.js/06-portada-escritorio.png` |
| CP-22 | RF-07 / CU-07 | Portada a 375×812 | Sin desborde horizontal; botones visibles | `scrollWidth <= innerWidth`; botones visibles | ✅ | `capturas/06-movil-escritorio.cy.js/06-portada-movil.png` |
| CP-23 | RF-07, RF-13 / CU-07, CU-15 | Catálogo móvil → abrir menú → “Mis Favoritos” | Menú desplegable visible y navegación a favoritos | Menú abierto y URL `favoritos.php` | ✅ | `capturas/06-movil-escritorio.cy.js/06-menu-movil.png` y `06-favoritos-movil.png` |
| CP-24 | RF-07 / CU-07 | Catálogo a 1280×800 | Menú horizontal visible, sin hamburguesa | Menú visible; `.nav-toggle` oculto | ✅ | `capturas/06-movil-escritorio.cy.js/06-catalogo-escritorio.png` |
| CP-25 | RF-10 / CU-12 | Reporte de cuenta a 375×812 | Sin desborde horizontal | `scrollWidth 375`, contenido visible | ✅ | `capturas/06-movil-escritorio.cy.js/06-cuenta-movil.png` |
| CP-26 | RF-03 / CU-03 | Registro nuevo → login → cambiar nombre, correo y contraseña → logout → login con datos nuevos → reporte de cuenta | Cambios guardados y login con la nueva contraseña | “Datos actualizados correctamente.” y nombre nuevo en el reporte | ✅ | `capturas/07-perfil.cy.js/07-perfil-actualizado.png` |
| CP-27 | RF-09 / CU-09 | Catálogo del perfil → favorito en “John Wick 4” → abrir Mis Favoritos → quitarlo | El título queda en favoritos y se puede quitar | Botón con clase `favorito`, título visible en la lista y eliminado al pulsar “Quitar” | ✅ | `capturas/08-favoritos.cy.js/08-favorito-agregado.png` |
| CP-28 | RF-09 / CU-10 | Catálogo → reloj de “Ver más tarde” en “John Wick 4” → comprobar fila y quitarlo | La fila aparece con el título y desaparece al quitarlo | Fila “Ver más tarde” visible, tarjeta `verdespues-item-2` y sección oculta al quitar | ✅ | `capturas/08-favoritos.cy.js/08-ver-mas-tarde.png` |
| CP-29 | RF-05 / CU-16 | Sin sesión: abrir planes y equipo | Planes y equipo visibles; contratar lleva al login | Planes Regular/Premium visibles, botón “Inicia sesión para contratar” y equipo visible | Aprobado | `capturas/09-publico.cy.js/09-planes-visitante.png` |
| CP-30 | RF-06 / CU-06 | Registro nuevo -> elegir Premium -> pagar con tarjeta Luhn válida -> intentar contratar Premium otra vez | Pago exitoso registrado y segundo intento rechazado por Premium vigente | Caso incorporado en `cypress/e2e/10-premium-y-perfiles.cy.js` | Incorporado en suite | `cypress/e2e/10-premium-y-perfiles.cy.js` |
| CP-31 | RF-04 / CU-04 | Crear perfil temporal -> pulsar eliminar y confirmar -> verificar desaparición | Perfil y datos asociados eliminados en cascada (`ON DELETE CASCADE`) | Caso incorporado en `cypress/e2e/10-premium-y-perfiles.cy.js` | Incorporado en suite | `cypress/e2e/10-premium-y-perfiles.cy.js` |
| CP-32 | RF-13 / CU-15 | Cliente intenta acceder o modificar el perfil `4_juan` de otra cuenta y enviar POST a `perfil.php` sin CSRF | Redirección en acceso cruzado, rechazo en AJAX y HTTP `403` sin token CSRF | Caso incorporado en `cypress/e2e/04-permisos.cy.js` | Incorporado en suite | `cypress/e2e/04-permisos.cy.js` |

## Evidencias complementarias

- **Log completo:** `docs/pruebas/ejecucion-cypress.txt` (29 pruebas, 0 fallos, 00:46).
- **Respuestas JSON de la API:** `docs/pruebas/evidencias/api-listado.json` y `api-crud.json`.
- **Capturas:** `docs/pruebas/capturas/` (15 PNG reales, tomadas por Cypress).
- **Semilla restaurable:** `database_mariadb.sql` (InnoDB, claves foráneas, cuentas demo).

## Limitaciones pendientes

1. **Pago simulado:** no se conecta con una pasarela real ni cobra dinero; solo valida Luhn, CVV y vencimiento.
2. **Sin correo:** no hay verificación de correo ni recuperación de contraseña.
3. **Perfiles de streaming:** se crean y eliminan; la edición de un perfil existente quedó fuera del alcance acordado. La cuenta sí se puede actualizar (CP-26).
4. **Administrador:** gestiona el catálogo (crear, editar, activar/desactivar). No administra cuentas ni membresías.
5. **Navegador de pruebas:** se usó Chrome porque el navegador Electron incluido en Cypress agotó el tiempo de espera al capturar pantallas. No es un fallo de la aplicación; el README recomienda Chrome o Edge.
6. **Cobertura visual:** se probaron 1280×800 (escritorio) y 375×812 (móvil); no se cubrieron tabletas ni otros navegadores.
7. **Datos de prueba:** las pruebas crean clientes, perfiles y títulos temporales; la semilla se reinstala para dejar la demo limpia.
8. **Video:** los títulos usan URLs externas de demostración; la reproducción real depende de que esos servicios estén disponibles.

## Cómo reproducir

En **Windows (PowerShell)**:

```powershell
# 1. Restaurar la base de demostración
C:\xampp\mysql\bin\mysql.exe -u root < database_mariadb.sql

# 2. Ejecutar las pruebas (Chrome recomendado)
$env:CYPRESS_BASE_URL="http://localhost/PF_INGWEB_CINEMAX_API"
npx cypress run --browser chrome
```

En **Linux / macOS / Git Bash**:

```bash
# 1. Restaurar la base de demostración
mysql -u root < database_mariadb.sql

# 2. Ejecutar las pruebas (Chrome recomendado)
CYPRESS_BASE_URL=http://localhost/PF_INGWEB_CINEMAX_API npx cypress run --browser chrome
```

La carpeta `docs/pruebas/capturas/` se regenera en cada ejecución. El log se puede guardar con `| tee docs/pruebas/ejecucion-cypress.txt`.
