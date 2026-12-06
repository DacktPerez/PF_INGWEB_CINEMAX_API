# Trazabilidad de requisitos, casos de uso, pantallas, componentes y pruebas

**Proyecto:** CinemaxPlus — Guía de Actividad N.º 12
**Versión:** entrega final (integrada desde `api` y `entrega-final`)
**Pruebas:** 29 casos aprobados en `docs/pruebas/ejecucion-cypress.txt`

## 1. Requisitos funcionales

| ID | Requisito | Criterio de verificación |
|---|---|---|
| RF-01 | Registro de cuenta | Un visitante crea una cuenta con nombre, correo único y contraseña de al menos 6 caracteres; el servidor valida, hashea y redirige al login. Se rechazan campos inválidos y correos repetidos. |
| RF-02 | Inicio y cierre de sesión | Un usuario con credenciales válidas inicia sesión y accede a sus funciones; las rutas privadas redirigen al login sin sesión; el logout destruye la sesión. |
| RF-03 | Actualización de datos de la cuenta | El usuario autenticado cambia nombre, correo (único) y contraseña (con la contraseña actual); los cambios se reflejan en la sesión y en el reporte de cuenta. |
| RF-04 | Gestión de perfiles de streaming | El cliente crea y elimina perfiles con nombre, avatar y género favorito; la clave es única por cuenta y el borrado elimina favoritos, avance y pendientes. |
| RF-05 | Consulta de planes de membresía | Visitante y cliente ven los planes Regular y Premium con precios y beneficios; el visitante no contrata sin iniciar sesión. |
| RF-06 | Contratación de membresía Premium | El cliente elige Premium, ingresa una tarjeta válida (Luhn, CVV y vencimiento) y se registra una sola membresía vigente; los datos inválidos se rechazan. |
| RF-07 | Catálogo con filtro por género | El cliente ve los 35 títulos activos agrupados por género, con hero y filas; el filtro por género devuelve los títulos correspondientes. |
| RF-08 | Reproducción y avance | El cliente abre un título activo, el reproductor guarda minuto y duración, y el avance se retoma y se reporta por perfil. |
| RF-09 | Favoritos y "Ver más tarde" | El cliente agrega y quita títulos de sus listas por perfil; la lista "Ver más tarde" aparece en el catálogo y se actualiza sin recargar la página. |
| RF-10 | Reportes de avance y cuenta | El cliente consulta el avance por perfil (porcentaje, terminadas, promedio) y el estado de su cuenta (membresía, perfiles, historial). |
| RF-11 | Administración del catálogo | El administrador crea, edita, desactiva y reactiva títulos; la baja lógica conserva el historial de los perfiles. |
| RF-12 | API JSON de películas | La API permite listar, consultar por id, crear, actualizar y desactivar; aplica filtros, paginación, validación, 404, 401/403, CSRF y ETag; la pantalla administrativa la consume. |
| RF-13 | Control de acceso por rol | Visitante, cliente y administrador acceden solo a sus funciones; la autorización se verifica en el servidor en páginas y endpoints. |

## 2. Trazabilidad principal

| RF | Caso(s) de uso | Pantalla / ruta | Componente de implementación | Prueba(s) |
|---|---|---|---|---|
| RF-01 | CU-01, CU-16 | `registro.php`, `login.php` | `registro.php`, `modelo/ClienteDAO.php`, `modelo/PasswordUtil.php`, tabla `cliente` | CP-01, CP-03, CP-04, CP-05, CP-06 |
| RF-02 | CU-02 | `login.php`, `logout.php` | `config/bootstrap.php` (`requerirLogin`, `cuentaActual`), `modelo/ClienteDAO.php`, `login.php`, `logout.php` | CP-01, CP-12 |
| RF-03 | CU-03 | `perfil.php` | `perfil.php`, `modelo/ClienteDAO.php`, `modelo/PasswordUtil.php`, CSRF (`bootstrap.php`) | CP-26, CP-10, CP-32 |
| RF-04 | CU-04 | `usuarios.php` | `usuarios.php`, `modelo/PerfilDAO.php`, tabla `usuarios` (`ON DELETE CASCADE`) | CP-01, CP-09, CP-31 |
| RF-05 | CU-05, CU-16 | `membresia.php` | `modelo/MembresiaDAO.php`, `membresia.php` | CP-01, CP-29 |
| RF-06 | CU-06 | `membresia.php`, `pago.php` | `MembresiaDAO::procesarPagoPremium`, `modelo/TarjetaUtil.php`, `pago.php` | CP-01, CP-07, CP-08, CP-30 |
| RF-07 | CU-07, CU-16 | `index.php`, `repertorio.php` | `modelo/ContenidoDAO.php`, `modelo/PerfilDAO.php`, `repertorio.php`, `css/estilos_cinemax.css` | CP-01, CP-21, CP-22, CP-24, CP-29 |
| RF-08 | CU-08 | `reproductor.php` | `modelo/ProgresoDAO.php`, `modelo/ContenidoDAO.php`, `modelo/PerfilDAO.php`, `reproductor.php` | CP-01 |
| RF-09 | CU-09, CU-10 | `repertorio.php`, `favoritos.php` | `modelo/FavoritoDAO.php`, `modelo/VerDespuesDAO.php`, `modelo/PerfilDAO.php`, AJAX con CSRF | CP-27, CP-28 |
| RF-10 | CU-11, CU-12 | `reporte_avance.php`, `reporte_cuenta.php` | `modelo/ReporteDAO.php`, `modelo/ProgresoDAO.php`, `modelo/PerfilDAO.php` | CP-01, CP-25, CP-26 |
| RF-11 | CU-13 | `admin_peliculas.php` | `api/index.php`, `api/validacion.php`, `api/admin.js`, `modelo/ContenidoDAO.php` | CP-02, CP-20 |
| RF-12 | CU-14 | `/api/v1/peliculas`, `/api/v1/peliculas/{id}` | `api/index.php`, `api/validacion.php`, `modelo/ContenidoDAO.php`, `modelo/ConexionDB.php` | CP-11, CP-14, CP-17, CP-18, CP-19, CP-20 |
| RF-13 | CU-15 | Guards de páginas, `admin_peliculas.php`, API | `config/bootstrap.php` (`requerirLogin`, `cuentaActual`, `verificarCsrf`), `modelo/PerfilDAO.php`, `.htaccess`, `api/index.php` | CP-12, CP-13, CP-14, CP-15, CP-16, CP-32 |

## 3. Casos de uso y pruebas

| CU | Nombre | RF | Prueba(s) |
|---|---|---|---|
| CU-01 | Registro de cuenta | RF-01 | CP-01, CP-03, CP-04, CP-05, CP-06 |
| CU-02 | Inicio y cierre de sesión | RF-02 | CP-01, CP-12 |
| CU-03 | Actualización de datos de la cuenta | RF-03 | CP-10, CP-26 |
| CU-04 | Gestión de perfiles de streaming | RF-04 | CP-01, CP-09 |
| CU-05 | Consulta de planes de membresía | RF-05 | CP-01, CP-29 |
| CU-06 | Contratación de membresía Premium | RF-06 | CP-01, CP-07, CP-08 |
| CU-07 | Exploración del catálogo | RF-07 | CP-01, CP-21, CP-22, CP-24 |
| CU-08 | Reproducción y guardado de avance | RF-08 | CP-01 |
| CU-09 | Gestión de favoritos | RF-09 | CP-27 |
| CU-10 | Gestión de "Ver más tarde" | RF-09 | CP-28 |
| CU-11 | Consulta de reporte de avance | RF-10 | CP-01 |
| CU-12 | Consulta de reporte de cuenta | RF-10 | CP-25, CP-26 |
| CU-13 | Administración del catálogo | RF-11 | CP-02, CP-20 |
| CU-14 | Consumo de la API JSON | RF-12 | CP-11, CP-14, CP-17, CP-18, CP-19, CP-20 |
| CU-15 | Control de acceso por rol | RF-13 | CP-12, CP-13, CP-14, CP-15, CP-16 |
| CU-16 | Consulta de información pública | RF-05, RF-07 | CP-21, CP-22, CP-29 |

## 4. Modelos UWE

| Modelo | Archivo fuente | Imagen |
|---|---|---|
| Requisitos: actores, casos de uso y relaciones | `docs/uwe/01-requisitos.puml` | `docs/uwe/01-requisitos.png` |
| Contenido: clases, atributos y relaciones | `docs/uwe/02-contenido.puml` | `docs/uwe/02-contenido.png` |
| Navegación: nodos, enlaces y mecanismos de acceso | `docs/uwe/03-navegacion.puml` | `docs/uwe/03-navegacion.png` |
| Presentación: pantallas y elementos de interacción | `docs/uwe/04-presentacion.puml` | `docs/uwe/04-presentacion.png` |

Los modelos se generaron con PlantUML 1.2025.10 y se basan en el código final: tablas InnoDB de `database_mariadb.sql`, rutas de `*.php`, controlador `api/index.php` y el panel `admin_peliculas.php`.

## 5. Notas de coherencia

- **Una sola fuente de requisitos:** los RF-01 a RF-13 se describen en este documento y en el informe; `CU_Y_ACTORES.md` contiene los escenarios detallados.
- **Contenido ↔ base de datos:** las siete clases del modelo de contenido corresponden a las siete tablas de `database_mariadb.sql`; las relaciones coinciden con las ocho claves foráneas.
- **Navegación ↔ rutas reales:** cada nodo del modelo de navegación tiene un archivo `.php` o la ruta `/api/v1/peliculas`; no hay nodos sin implementación.
- **Pruebas ↔ evidencias:** cada CP tiene su entrada en `docs/pruebas/casos-de-prueba.md`; las capturas están en `docs/pruebas/capturas/` y los JSON de la API en `docs/pruebas/evidencias/`.
- **Excepción de alcance:** la edición de perfiles de streaming no se implementó por decisión del equipo; se documenta como limitación y no se promete en los casos de uso.
