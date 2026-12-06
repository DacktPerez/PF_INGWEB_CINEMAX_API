# Recorridos de navegación por rol

**Proyecto:** CinemaxPlus — Guía de Actividad N.º 12
**Mapa del sitio:** `docs/diseno/01-mapa-del-sitio.png`
**Prototipos:** `docs/diseno/prototipos.md`

Todas las pantallas tienen una salida: menú superior, botón “Volver”, enlace al catálogo o cierre de sesión. No hay enlaces `#` ni pantallas vacías en la versión final.

## 1. Visitante

**Objetivo:** conocer la plataforma, consultar planes y equipo, y decidir si se registra.

| Paso | Pantalla / ruta | Acción | Resultado |
|---|---|---|---|
| 1 | Portada `/` | Ver propuesta, video y noticias | Botones “Regístrate gratis” e “Iniciar sesión” |
| 2 | Planes `membresia.php` | Comparar Regular y Premium | Aviso “Puedes consultar los planes sin cuenta”; botones “Inicia sesión para contratar” |
| 3 | Equipo `contactanos.php` | Ver integrantes y roles | Información del equipo; enlace a login/registro |
| 4 | Registro `registro.php` | Completar nombre, correo y contraseña | Redirección a `login.php?registrado=1` |
| 5 | Login `login.php` | Ingresar credenciales | Cliente → membresía/perfiles; administrador → panel |

**Caminos de error**
- Ruta privada sin sesión → redirección a `login.php`.
- Contratar un plan sin sesión → el POST redirige al login.
- Registro con correo existente o datos inválidos → mensaje y formulario conservado.

## 2. Cliente

**Objetivo:** contratar una membresía, crear un perfil, ver contenido y consultar su actividad.

| Paso | Pantalla / ruta | Acción | Resultado |
|---|---|---|---|
| 1 | Login `login.php` | Autenticarse | Si no tiene membresía → `membresia.php`; si ya tiene → `usuarios.php` |
| 2 | Planes `membresia.php` | Elegir Regular o Premium | Regular → perfiles; Premium → `pago.php` |
| 3 | Pago `pago.php` | Ingresar tarjeta válida | Pago exitoso; una sola membresía Premium vigente |
| 4 | Perfiles `usuarios.php` | Elegir, crear o eliminar un perfil | Perfil activo en sesión; “Datos de mi cuenta” disponible |
| 5 | Catálogo `repertorio.php` | Filtrar por género, abrir un título | Hero, “Continuar viendo”, “Ver más tarde” y carruseles |
| 6 | Reproductor `reproductor.php` | Reproducir, pausar o salir | Avance guardado; al volver se retoma |
| 7 | Favoritos `favoritos.php` | Reproducir o quitar un favorito | Lista actualizada |
| 8 | Mi avance `reporte_avance.php` | Consultar estadísticas | Total, terminadas, promedio y detalle por título |
| 9 | Mi cuenta `reporte_cuenta.php` | Ver membresía, perfiles e historial | Resumen de la cuenta |
| 10 | Mis datos `perfil.php` | Cambiar nombre, correo o contraseña | Datos actualizados y sesión renovada |
| 11 | Cualquier pantalla | Cerrar sesión | Vuelta a `login.php` |

**Caminos de error**
- Sin perfil seleccionado → redirección a `usuarios.php`.
- Tarjeta inválida, vencida o CVV incorrecto → mensaje en `pago.php`.
- Correo duplicado al actualizar la cuenta → mensaje en `perfil.php`.
- Título inactivo → no aparece en el catálogo y el reproductor redirige al catálogo.

## 3. Administrador

**Objetivo:** mantener el catálogo que consume la aplicación.

| Paso | Pantalla / ruta | Acción | Resultado |
|---|---|---|---|
| 1 | Login `login.php` | Autenticarse con rol administrador | Redirección a `admin_peliculas.php` |
| 2 | Panel `admin_peliculas.php` | Ver la lista y buscar por título/estado | Lista paginada de 20 títulos por página |
| 3 | Panel | Crear un título | `POST /api/v1/peliculas` → 201, `Location` y `ETag` |
| 4 | Panel | Editar un título | `PUT /api/v1/peliculas/{id}` con `If-Match` → 200 |
| 5 | Panel | Desactivar un título | `DELETE /api/v1/peliculas/{id}` → 204; baja lógica |
| 6 | Panel | Reactivar un título | `PUT` con `estado=activo` → 200 |
| 7 | Panel | Cerrar sesión | Vuelta a `login.php` |

**Caminos de error**
- Cliente que intenta abrir el panel → 403 “Acceso restringido.”.
- Edición con `If-Match` obsoleto → 412; el panel pide recargar.
- Datos inválidos → 422 con detalle por campo.
- Baja repetida → 204 idempotente.

## 4. Recorrido de la API

| Método | Ruta | Rol | Resultado |
|---|---|---|---|
| GET | `/api/v1/peliculas` | Público (activos); admin (`estado=todos`) | 200 con `data` y `meta` |
| GET | `/api/v1/peliculas/{id}` | Público (activo); admin (incluye inactivo) | 200; 404 si no existe |
| POST | `/api/v1/peliculas` | Administrador + CSRF | 201 + `Location`/`ETag`; 422 si hay errores |
| PUT | `/api/v1/peliculas/{id}` | Administrador + CSRF + `If-Match` | 200; 412 si la versión cambió |
| DELETE | `/api/v1/peliculas/{id}` | Administrador + CSRF | 204 (baja lógica, idempotente) |

La pantalla `admin_peliculas.php` es la que consume la API con `fetch`; el catálogo y el reproductor usan los DAO sobre la misma tabla.

## 5. Matriz de navegación por rol

| Pantalla | Visitante | Cliente | Administrador |
|---|---|---|---|
| Portada, planes, equipo | Sí | Sí | Sí |
| Login / registro | Sí | No | No |
| Pago Premium, perfiles, catálogo, reproductor | No | Sí | No |
| Favoritos, Ver más tarde, reportes | No | Sí | No |
| Mis datos | No | Sí | Sí |
| Panel de catálogo | No | No | Sí |
| API de escritura | No | No | Sí |

## 6. Correspondencia con los prototipos

| Paso del recorrido | Prototipo |
|---|---|
| Portada | `prototipos/00-portada-escritorio.png` |
| Login | `prototipos/01-login.png` |
| Registro | `prototipos/02-registro.png` |
| Planes | `prototipos/03-planes.png` |
| Perfiles | `prototipos/04-perfiles.png` |
| Catálogo | `prototipos/05-catalogo.png` |
| Reproductor | `prototipos/06-reproductor.png` |
| Favoritos | `prototipos/07-favoritos.png` |
| Mi avance | `prototipos/08-avance.png` |
| Mi cuenta | `prototipos/09-cuenta.png` |
| Mis datos | `prototipos/10-perfil.png` |
| Panel admin | `prototipos/11-admin.png` |
| Menú móvil | `prototipos/12-menu-movil.png` |
