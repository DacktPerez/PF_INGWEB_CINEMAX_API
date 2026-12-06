# Actores, casos de uso y escenarios — CinemaxPlus

**Proyecto:** CinemaxPlus — Guía de Actividad N.º 12
**Versión:** entrega final (integrada desde `api` y `entrega-final`)
**Alcance:** plataforma de streaming con catálogo, perfiles, membresías, reportes, API JSON y panel administrativo.

Este documento describe la versión **final** del sistema. Los requisitos funcionales (RF-01 a RF-13) y su trazabilidad están en `docs/trazabilidad.md`; las pruebas en `docs/pruebas/casos-de-prueba.md`.

## 1. Actores

### 1.1 Visitante
Persona sin sesión iniciada. Consulta la portada, los planes y la información del equipo; puede registrarse o iniciar sesión. No accede a catálogo, perfiles, reportes ni API restringida.

### 1.2 Cliente (usuario registrado)
Persona con cuenta verificada. Contrata una membresía, crea perfiles de streaming, explora el catálogo, reproduce títulos, gestiona favoritos y "Ver más tarde", consulta su avance y actualiza los datos de su cuenta.

### 1.3 Administrador
Usuario con `rol = 'administrador'` y `verificado = 1`. Inicia sesión en el panel administrativo y gestiona el catálogo mediante la API: crea, edita, desactiva y reactiva títulos. No administra cuentas ni membresías en esta versión.

### 1.4 Pasarela de pago simulada
Componente externo simulado que recibe los datos de la tarjeta y confirma el pago Premium. No se conecta con un banco real; valida el número con el algoritmo de Luhn, el CVV y la fecha de vencimiento.

## 2. Casos de uso

### CU-01 — Registro de cuenta
- **Actor principal:** Visitante.
- **Requisito:** RF-01.
- **Archivos:** `registro.php`, `modelo/PasswordUtil.php`, `modelo/ConexionDB.php`.
- **Precondición:** el correo no está registrado.
- **Flujo básico:**
  1. El visitante abre `registro.php`.
  2. Ingresa nombre, correo, contraseña y confirmación.
  3. El servidor valida formato, longitudes y coincidencia de contraseñas.
  4. Genera un salt y guarda el hash SHA-256 en `cliente` con rol `cliente`.
  5. Redirige a `login.php?registrado=1`.
- **Flujos alternos:**
  - A1: correo ya registrado → mensaje “El correo ya está registrado.”.
  - A2: datos inválidos o contraseñas distintas → mensaje y formulario conservado.
  - A3: el navegador muestra mensajes de campos obligatorios antes de enviar.

### CU-02 — Inicio y cierre de sesión
- **Actores:** Visitante, Cliente, Administrador.
- **Requisito:** RF-02.
- **Archivos:** `login.php`, `logout.php`, `config/bootstrap.php`.
- **Flujo básico:**
  1. El usuario abre `login.php` e ingresa correo y contraseña.
  2. El sistema verifica el hash (SHA-256 + salt o bcrypt para administradores) y el campo `verificado`.
  3. Regenera la sesión y guarda `clienteId`, `userEmail` y `userName`.
  4. Redirige a `admin_peliculas.php` si es administrador; a `usuarios.php` si ya tiene membresía; a `membresia.php` si es su primer acceso.
  5. El logout destruye la sesión y vuelve al login.
- **Flujos alternos:**
  - A1: credenciales incorrectas o cuenta no verificada → mensaje genérico.
  - A2: ruta privada sin sesión → redirección a `login.php`.
  - A3: cuenta legacy en texto plano → se re-hashea en el primer login.

### CU-03 — Actualización de datos de la cuenta
- **Actor principal:** Cliente (también administrador).
- **Requisito:** RF-03.
- **Archivos:** `perfil.php`, `modelo/PasswordUtil.php`.
- **Flujo básico:**
  1. El usuario autenticado abre `perfil.php` desde “Mi Cuenta” o “Perfiles”.
  2. Modifica nombre y/o correo.
  3. Si desea cambiar la contraseña, ingresa la contraseña actual, la nueva y su confirmación.
  4. El servidor valida longitudes, formato del correo, unicidad y contraseña actual.
  5. Guarda los cambios y actualiza la sesión; redirige a `perfil.php?ok=1`.
- **Flujos alternos:**
  - A1: correo de otra cuenta → “Ese correo ya está registrado por otra cuenta.”.
  - A2: contraseña actual incorrecta → error y sin cambios.
  - A3: nueva contraseña menor a 6 caracteres o confirmación distinta → error.

### CU-04 — Gestión de perfiles de streaming
- **Actor principal:** Cliente.
- **Requisito:** RF-04.
- **Archivos:** `usuarios.php`, tabla `usuarios`.
- **Flujo básico:**
  1. El cliente abre `usuarios.php` después del login.
  2. Pulsa “Añadir perfil”, elige avatar, nombre y género favorito.
  3. El sistema genera `perfil_key = clienteId + '_' + nombreNormalizado`.
  4. Guarda el perfil y lo muestra en la selección.
  5. Al elegir un perfil, el catálogo trabaja con ese `perfilKey`.
- **Flujos alternos:**
  - A1: nombre vacío o mayor a 50 caracteres → mensaje.
  - A2: perfil duplicado → “Ya existe un perfil con ese nombre.”.
  - A3: eliminación → se borran favoritos, avance y pendientes por las claves foráneas en cascada; si era el perfil activo, se limpia la sesión.
- **Nota de alcance:** no se edita un perfil existente; se crea uno nuevo o se elimina. La cuenta sí se actualiza en CU-03.

### CU-05 — Consulta de planes de membresía
- **Actores:** Visitante, Cliente.
- **Requisito:** RF-05.
- **Archivos:** `membresia.php`, `modelo/MembresiaDAO.php`.
- **Flujo básico:**
  1. El visitante o cliente abre `membresia.php`.
  2. El sistema muestra los planes Regular ($0) y Premium ($9.99) con beneficios.
  3. El visitante ve el aviso “Inicia sesión para contratar”.
  4. El cliente autenticado puede seleccionar un plan.
- **Flujos alternos:**
  - A1: visitante intenta contratar → redirección al login.
  - A2: cliente con Premium vigente → “Ya tienes una membresía Premium activa.”.

### CU-06 — Contratación de membresía Premium y pago simulado
- **Actores:** Cliente, Pasarela simulada.
- **Requisito:** RF-06.
- **Archivos:** `membresia.php`, `pago.php`, `modelo/MembresiaDAO.php`, `modelo/TarjetaUtil.php`.
- **Flujo básico:**
  1. El cliente elige Premium en `membresia.php`.
  2. `pago.php` muestra el formulario de tarjeta.
  3. El cliente ingresa número, titular, expiración MM/AA y CVV.
  4. El servidor valida campos, formato de fecha, vencimiento, Luhn y CVV.
  5. Si es válido, registra una membresía Premium con vencimiento a un mes y muestra “Pago exitoso”.
  6. Redirige a `usuarios.php` después de 3 segundos.
- **Flujos alternos:**
  - A1: tarjeta que no pasa Luhn → error.
  - A2: tarjeta vencida → “La tarjeta está vencida.”.
  - A3: CVV inválido → error según la marca.
  - A4: ya existe Premium vigente → no se inserta otra; mensaje informativo.
  - A5: membresía Regular → se registra sin pago y se redirige a perfiles.

### CU-07 — Exploración del catálogo
- **Actor principal:** Cliente.
- **Requisito:** RF-07.
- **Archivos:** `repertorio.php`, `modelo/ContenidoDAO.php`.
- **Flujo básico:**
  1. El cliente elige un perfil y entra a `repertorio.php`.
  2. El sistema carga los 35 títulos activos agrupados por género.
  3. Muestra hero, “Continuar viendo”, “Ver más tarde” y carruseles.
  4. El cliente filtra por género con los chips.
  5. Puede abrir un título, marcarlo como favorito o agregarlo a “Ver más tarde”.
- **Flujos alternos:**
  - A1: género sin resultados → mensaje y enlace “Ver todo”.
  - A2: título inactivo → no aparece en el catálogo ni en el reproductor.

### CU-08 — Reproducción y guardado de avance
- **Actor principal:** Cliente.
- **Requisito:** RF-08.
- **Archivos:** `reproductor.php`, `modelo/ProgresoDAO.php`, `modelo/ContenidoDAO.php`.
- **Flujo básico:**
  1. El cliente abre un título desde el catálogo o favoritos.
  2. El reproductor HTML5 carga la URL del video y el título.
  3. Cada 10 segundos, al pausar o al salir, guarda el avance con `sendBeacon`.
  4. Al volver, retoma desde el minuto guardado.
  5. Al abrir el reproductor, el título sale de “Ver más tarde”.
- **Flujos alternos:**
  - A1: id inexistente o título inactivo → redirección al catálogo.
  - A2: sin perfil en sesión → redirección a `usuarios.php`.
  - A3: error de guardado → se registra en el log sin romper la reproducción.

### CU-09 — Gestión de favoritos
- **Actor principal:** Cliente.
- **Requisito:** RF-09.
- **Archivos:** `repertorio.php`, `favoritos.php`, `modelo/FavoritoDAO.php`.
- **Flujo básico:**
  1. El cliente pulsa el corazón de una tarjeta.
  2. El AJAX valida que el perfil pertenezca al cliente y alterna el favorito.
  3. El botón cambia de estado sin recargar.
  4. En `favoritos.php` se listan los títulos guardados.
  5. El cliente puede reproducir o quitar un favorito.
- **Flujos alternos:**
  - A1: perfil ajeno o id inválido → JSON de error.
  - A2: lista vacía → mensaje y enlace al catálogo.

### CU-10 — Gestión de "Ver más tarde"
- **Actor principal:** Cliente.
- **Requisito:** RF-09.
- **Archivos:** `repertorio.php`, `modelo/VerDespuesDAO.php`.
- **Flujo básico:**
  1. El cliente pulsa el reloj de una tarjeta.
  2. El AJAX alterna el título en `ver_despues`.
  3. La fila “Ver más tarde” aparece o se actualiza sin recargar.
  4. Al reproducir el título, se quita automáticamente de la lista.
- **Flujos alternos:**
  - A1: perfil ajeno o id inválido → JSON de error.
  - A2: lista vacía → la sección se oculta.

### CU-11 — Consulta de reporte de avance
- **Actor principal:** Cliente.
- **Requisito:** RF-10.
- **Archivos:** `reporte_avance.php`, `modelo/ReporteDAO.php`, `modelo/ProgresoDAO.php`.
- **Flujo básico:**
  1. El cliente abre “Mi Avance” desde el menú.
  2. El sistema muestra total de películas en curso, terminadas y promedio.
  3. Lista cada título con porcentaje, minutos vistos y fecha.
- **Flujos alternos:**
  - A1: sin avance → mensaje “Este perfil todavía no ha comenzado a ver ninguna película.”.
  - A2: sin perfil en sesión → redirección a `usuarios.php`.

### CU-12 — Consulta de reporte de cuenta
- **Actor principal:** Cliente.
- **Requisito:** RF-10.
- **Archivos:** `reporte_cuenta.php`, `modelo/ReporteDAO.php`.
- **Flujo básico:**
  1. El cliente abre “Mi Cuenta”.
  2. El sistema muestra nombre, correo, membresía actual, perfiles y fecha de registro.
  3. Muestra el historial de membresías y la tabla de perfiles.
  4. Ofrece “Editar mis datos” (CU-03).
- **Flujos alternos:**
  - A1: cuenta sin datos → mensaje para volver a iniciar sesión.
  - A2: membresía vencida → se muestra como “(vencida)”.

### CU-13 — Administración del catálogo
- **Actor principal:** Administrador.
- **Requisito:** RF-11.
- **Archivos:** `admin_peliculas.php`, `api/admin.js`, `api/index.php`, `api/validacion.php`.
- **Precondición:** sesión con rol `administrador` y `verificado = 1`; token CSRF.
- **Flujo básico:**
  1. El administrador inicia sesión y llega a `admin_peliculas.php`.
  2. La pantalla consume `GET /api/v1/peliculas` y lista los títulos.
  3. Crea un título con el formulario (título, género, año, duración, imagen, video, estado).
  4. La API responde 201 con `Location` y `ETag`.
  5. Para editar, envía `PUT` con `If-Match`; para desactivar, `DELETE` (baja lógica); para reactivar, `PUT` con `estado=activo`.
- **Flujos alternos:**
  - A1: cliente intenta abrir el panel → 403.
  - A2: datos inválidos → 422 con detalle por campo.
  - A3: versión obsoleta → 412 y recarga.
  - A4: baja repetida → 204 idempotente.

### CU-14 — Consumo de la API JSON
- **Actores:** Administrador (escrituras), Visitante (lectura pública), Cliente (lectura).
- **Requisito:** RF-12.
- **Archivos:** `api/index.php`, `api/validacion.php`, `config/bootstrap.php`.
- **Endpoints:**
  - `GET /api/v1/peliculas` — colección con filtros, orden y paginación.
  - `GET /api/v1/peliculas/{id}` — detalle; el administrador recibe `video_url` y `ETag`.
  - `POST /api/v1/peliculas` — crear (201).
  - `PUT /api/v1/peliculas/{id}` — reemplazar (200; `If-Match` obligatorio; 412 si cambió).
  - `DELETE /api/v1/peliculas/{id}` — baja lógica (204, idempotente).
- **Seguridad:** sesión de administrador, `X-Requested-With: XMLHttpRequest`, `X-CSRF-Token`; sin contraseñas ni datos sensibles; `video_url` solo para administradores.
- **Errores:** 400 JSON inválido, 401 sin sesión, 403 sin permisos/CSRF, 404 inexistente, 405 método no permitido con `Allow`, 422 validación, 500 interno.
- **Flujos alternos:**
  - A1: visitante pide `estado=inactivo` → 401.
  - A2: cliente intenta escribir → 403.
  - A3: ruta desconocida → 404 `ROUTE_NOT_FOUND`.

### CU-15 — Control de acceso por rol
- **Actores:** Visitante, Cliente, Administrador.
- **Requisito:** RF-13.
- **Archivos:** `config/bootstrap.php`, `admin_peliculas.php`, `api/index.php`, `.htaccess`.
- **Flujo básico:**
  1. Las páginas privadas llaman a `requerirLogin()`; sin sesión redirigen a `login.php`.
  2. Las páginas de perfil validan que `perfil_key` pertenezca al `clienteId`.
  3. El panel administrativo y las escrituras de la API consultan el rol y `verificado` en la base de datos.
  4. `.htaccess` bloquea `.sql`, `.env`, `.yaml`, `docs/`, `database/`, `tests/`, `cypress/` y `.git`.
- **Flujos alternos:**
  - A1: cliente en panel admin → 403 “Acceso restringido.”.
  - A2: sesión inexistente en API restringida → 401.
  - A3: escritura sin CSRF → 403.

### CU-16 — Consulta de información pública
- **Actor principal:** Visitante.
- **Requisitos:** RF-05, RF-07.
- **Archivos:** `index.php`, `membresia.php`, `contactanos.php`.
- **Flujo básico:**
  1. El visitante abre la portada y ve la propuesta, el video y las noticias.
  2. Consulta los planes en `membresia.php` sin iniciar sesión.
  3. Consulta el equipo en `contactanos.php`.
  4. Puede registrarse o iniciar sesión.
- **Flujos alternos:**
  - A1: intenta contratar un plan → se le pide iniciar sesión.
  - A2: abre una ruta privada → redirección al login.

## 3. Matriz de actores y casos de uso

| Caso de uso | Visitante | Cliente | Administrador | Pasarela |
|---|---|---|---|---|
| CU-01 Registro | ✅ | — | — | — |
| CU-02 Sesión | ✅ | ✅ | ✅ | — |
| CU-03 Datos de la cuenta | — | ✅ | ✅ | — |
| CU-04 Perfiles de streaming | — | ✅ | — | — |
| CU-05 Planes | ✅ | ✅ | — | — |
| CU-06 Premium y pago | — | ✅ | — | ✅ |
| CU-07 Catálogo | — | ✅ | — | — |
| CU-08 Reproducción y avance | — | ✅ | — | — |
| CU-09 Favoritos | — | ✅ | — | — |
| CU-10 Ver más tarde | — | ✅ | — | — |
| CU-11 Reporte de avance | — | ✅ | — | — |
| CU-12 Reporte de cuenta | — | ✅ | — | — |
| CU-13 Administrar catálogo | — | — | ✅ | — |
| CU-14 API JSON | Lectura pública | Lectura | ✅ | — |
| CU-15 Control de acceso | ✅ | ✅ | ✅ | — |
| CU-16 Información pública | ✅ | ✅ | ✅ | — |

## 4. Escenario principal completo

1. El visitante se registra en `registro.php`.
2. Inicia sesión y elige la membresía Regular.
3. Crea un perfil de streaming.
4. Entra al catálogo, filtra por género y abre un título.
5. El reproductor guarda el avance.
6. Consulta “Mi Avance” y “Mi Cuenta”.
7. Actualiza sus datos en `perfil.php`.
8. El administrador crea o desactiva un título desde el panel; la baja lógica conserva el historial del cliente.

**Evidencia:** CP-01 (flujo completo), CP-02 (administración), CP-26 (datos de cuenta), CP-27 y CP-28 (listas del usuario).

## 5. Relación con los requisitos

| RF | Casos de uso |
|---|---|
| RF-01 Registro | CU-01 |
| RF-02 Sesión | CU-02 |
| RF-03 Datos de la cuenta | CU-03 |
| RF-04 Perfiles | CU-04 |
| RF-05 Planes | CU-05, CU-16 |
| RF-06 Premium | CU-06 |
| RF-07 Catálogo | CU-07, CU-16 |
| RF-08 Reproducción | CU-08 |
| RF-09 Listas | CU-09, CU-10 |
| RF-10 Reportes | CU-11, CU-12 |
| RF-11 Administración | CU-13 |
| RF-12 API | CU-14 |
| RF-13 Control de acceso | CU-15 |
