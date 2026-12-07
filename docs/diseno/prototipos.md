# Prototipos de las pantallas principales

**Proyecto:** CinemaxPlus — Guía de Actividad N.º 12
**Fecha de captura:** 6 de diciembre de 2026
**Datos:** semilla `database_mariadb.sql` (cuentas y títulos de demostración)
**Tamaños:** escritorio 1280×800; móvil 375×812 (iPhone X)

Todas las imágenes son **capturas reales** de la aplicación en XAMPP. No hay maquetas ni pantallas inventadas. Las capturas de evidencia de las pruebas están en `docs/pruebas/capturas/`; estas son las de la versión de demostración.

## Índice

| # | Pantalla | RF / CU | Archivo |
|---|---|---|---|
| 00 | Portada (escritorio) | RF-07, RF-05 / CU-16 | `prototipos/00-portada-escritorio.png` |
| 01 | Iniciar sesión | RF-02 / CU-02 | `prototipos/01-login.png` |
| 02 | Registro de cuenta | RF-01 / CU-01 | `prototipos/02-registro.png` |
| 03 | Planes de membresía | RF-05 / CU-05 | `prototipos/03-planes.png` |
| 04 | Selección de perfiles | RF-04 / CU-04 | `prototipos/04-perfiles.png` |
| 05 | Catálogo | RF-07 / CU-07 | `prototipos/05-catalogo.png` |
| 06 | Reproductor y avance | RF-08 / CU-08 | `prototipos/06-reproductor.png` |
| 07 | Mis favoritos | RF-09 / CU-09 | `prototipos/07-favoritos.png` |
| 08 | Reporte de avance | RF-10 / CU-11 | `prototipos/08-avance.png` |
| 09 | Reporte de cuenta | RF-10 / CU-12 | `prototipos/09-cuenta.png` |
| 10 | Mis datos | RF-03 / CU-03 | `prototipos/10-perfil.png` |
| 11 | Panel de catálogo | RF-11, RF-12 / CU-13, CU-14 | `prototipos/11-admin.png` |
| 12 | Menú móvil | RF-07, RF-13 / CU-07, CU-15 | `prototipos/12-menu-movil.png` |
| 13 | Portada móvil | RF-05, RF-07 / CU-16 | `prototipos/13-portada-movil.png` |
| 14 | Favoritos móvil | RF-09 / CU-09 | `prototipos/14-favoritos-movil.png` |
| 15 | Cuenta móvil | RF-10 / CU-12 | `prototipos/15-cuenta-movil.png` |

## 00. Portada (escritorio)

![Portada](prototipos/00-portada-escritorio.png)

- **Elementos:** logo, título, descripción, botones “Regístrate gratis” e “Iniciar sesión”, video destacado, noticias y footer.
- **Interacción:** los botones llevan a registro/login; el video abre YouTube; el pie enlaza al equipo.
- **Cubre:** RF-05, RF-07; CU-16.

## 01. Iniciar sesión

![Iniciar sesión](prototipos/01-login.png)

- **Elementos:** formulario de correo y contraseña, botón para mostrar/ocultar la contraseña, botón “Iniciar sesión”, enlace a registro.
- **Interacción:** valida el formato en el navegador y las credenciales en el servidor; redirige según el rol y la membresía.
- **Cubre:** RF-02, CU-02.

## 02. Registro de cuenta

![Registro](prototipos/02-registro.png)

- **Elementos:** nombre, correo, contraseña, confirmación, barra de fuerza, iconos de coincidencia, botón “Crear cuenta”.
- **Interacción:** mensajes de campos obligatorios; el servidor valida correo único, longitudes y contraseñas.
- **Cubre:** RF-01, CU-01.

## 03. Planes de membresía

![Planes](prototipos/03-planes.png)

- **Elementos:** tarjetas Regular ($0) y Premium ($9.99), listas de beneficios, botones de contratación.
- **Interacción:** el visitante ve los planes y el aviso “Inicia sesión para contratar”; el cliente autenticado selecciona un plan.
- **Cubre:** RF-05, CU-05; el pago se completa en `pago.php` (RF-06).

## 04. Selección de perfiles

![Perfiles](prototipos/04-perfiles.png)

- **Elementos:** tarjetas de perfil con avatar, nombre, botón de eliminar, tarjeta “Añadir perfil” y enlaces a “Datos de mi cuenta” y “Cerrar sesión”.
- **Interacción:** elegir un perfil abre el catálogo; el modal permite crear un perfil con avatar y género favorito.
- **Cubre:** RF-04, CU-04; enlace a RF-03.

## 05. Catálogo

![Catálogo](prototipos/05-catalogo.png)

- **Elementos:** navbar, hero con título y botones “Reproducir”/“Agregar”, “Continuar viendo”, filtros por género, carruseles con favorito, “Ver más tarde” y barra de avance.
- **Interacción:** cada tarjeta abre el reproductor; los botones AJAX actualizan favoritos y pendientes sin recargar.
- **Cubre:** RF-07, CU-07; enlaza RF-08 y RF-09.

## 06. Reproductor y avance

![Reproductor](prototipos/06-reproductor.png)

- **Elementos:** reproductor HTML5, título, género, enlace “Volver al catálogo”.
- **Interacción:** guarda el avance cada 10 segundos, al pausar y al salir; al volver retoma el minuto guardado.
- **Cubre:** RF-08, CU-08.

## 07. Mis favoritos

![Favoritos](prototipos/07-favoritos.png)

- **Elementos:** avatar y nombre del perfil, contador de títulos, tarjetas con “Reproducir” y “Quitar”.
- **Interacción:** quitar actualiza la tarjeta y el contador; la lista vacía muestra un enlace al catálogo.
- **Cubre:** RF-09, CU-09.

## 08. Reporte de avance

![Avance](prototipos/08-avance.png)

- **Elementos:** tarjetas de total, terminadas y promedio; lista con barra de progreso, porcentaje, minutos y fecha.
- **Interacción:** se calcula por perfil; los títulos completados se marcan como “Terminada”.
- **Cubre:** RF-10, CU-11.

## 09. Reporte de cuenta

![Cuenta](prototipos/09-cuenta.png)

- **Elementos:** resumen del cliente, membresía actual, perfiles, fecha de registro, historial de membresías, tabla de perfiles, botón “Editar mis datos”.
- **Interacción:** el botón abre `perfil.php`; las tablas se desplazan en móvil.
- **Cubre:** RF-10, CU-12; enlace a RF-03.

## 10. Mis datos

![Mis datos](prototipos/10-perfil.png)

- **Elementos:** nombre, correo, contraseña actual, nueva contraseña, confirmación, “Guardar cambios”, “Volver a mi cuenta”, “Cerrar sesión”.
- **Interacción:** el correo debe ser único; para cambiar la contraseña se exige la actual; la sesión se actualiza.
- **Cubre:** RF-03, CU-03.

## 11. Panel de catálogo (administrador)

![Panel de catálogo](prototipos/11-admin.png)

- **Elementos:** búsqueda por título y estado, lista paginada, botones “Editar”/“Desactivar”, formulario de alta/edición, “Guardar” y “Nuevo título”.
- **Interacción:** el panel consume `GET/POST/PUT/DELETE /api/v1/peliculas` con `fetch`, CSRF y `If-Match`; la baja es lógica.
- **Cubre:** RF-11, RF-12; CU-13 y CU-14.

## 12. Menú móvil

![Menú móvil](prototipos/12-menu-movil.png)

- **Elementos:** botón hamburguesa, menú desplegable con Inicio, Mis Favoritos, Mi Avance, Mi Cuenta y Nuestro Equipo; logo y avatar.
- **Interacción:** el menú se abre/cierra sin recargar; en escritorio se muestra la barra horizontal.
- **Cubre:** RF-07, RF-13; CU-07 y CU-15.

## 13. Portada móvil

![Portada móvil](prototipos/13-portada-movil.png)

- **Elementos:** logo, título, descripción, botones “Regístrate gratis” e “Iniciar sesión”, video, noticias y footer.
- **Interacción:** la página es desplazable, no se recorta y no tiene desbordes horizontales.
- **Cubre:** RF-05, RF-07; CU-16.

## 14. Favoritos móvil

![Favoritos móvil](prototipos/14-favoritos-movil.png)

- **Elementos:** navbar con menú, tarjetas de favoritos, botones de reproducción y quitado.
- **Interacción:** la cuadrícula se adapta al ancho; el menú sigue disponible.
- **Cubre:** RF-09, CU-09.

## 15. Cuenta móvil

![Cuenta móvil](prototipos/15-cuenta-movil.png)

- **Elementos:** resumen, membresía, perfiles, tablas con desplazamiento interno y botón “Editar mis datos”.
- **Interacción:** no hay desborde horizontal de la página; las tablas se desplazan dentro de su tarjeta.
- **Cubre:** RF-10, CU-12.

## Notas de diseño

- **Consistencia:** todas las pantallas de cliente y la versión final del panel administrativo (`admin_peliculas.php`) comparten navbar, tipografía, botones y tarjetas (`css/estilos_cinemax.css`); la captura `11-admin.png` corresponde al prototipo funcional capturado antes del ajuste visual de la barra administrativa.
- **Adaptabilidad:** escritorio y móvil comparten las mismas rutas; el menú cambia a hamburguesa por debajo de 768 px y las tablas se desplazan en móvil.
- **Datos:** los prototipos usan la semilla de demostración (35 títulos, perfiles, favoritos y avance).
- **Evidencia:** las capturas de las pruebas (con títulos temporales) están separadas en `docs/pruebas/capturas/`.
