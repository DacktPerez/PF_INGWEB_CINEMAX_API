<div class="cover">
<p class="uni">UNIVERSIDAD TECNOLÓGICA DE PANAMÁ</p>
<p class="fac">Facultad de Ingeniería de Sistemas Computacionales<br>Departamento de Programación de Computadoras</p>
<p class="course">INGENIERÍA WEB</p>
<h1>Proyecto Semestral</h1>
<p class="subtitle">CinemaxPlus</p>
<p class="tagline">Plataforma de streaming con PHP, MariaDB y API JSON</p>
<div class="cover-meta">
<p><strong>Facilitadora:</strong> Ing. Vanessa Castillo M.Sc.</p>
<p><strong>Integrantes:</strong> Mahmoud Elsayed (E-8-216509), Gabriel Gonzalez (8-1023-761), Michael Chen (8-1034-732), Andrés Wu (8-1027-2259), Diego Pérez (8-1030-939)</p>
<p><strong>Grupo:</strong> 1SF131 – II Semestre</p>
<p><strong>Fecha:</strong> 2026</p>
</div>
<p class="repo">Repositorio: https://github.com/DacktPerez/PF_INGWEB_CINEMAX_API</p>
</div>

<div class="toc">
<h2 class="toc-title">Contenido</h2>
<ol>
<li>Portada e integrantes</li>
<li>Problema, objetivos y alcance</li>
<li>Requisitos y casos de uso</li>
<li>Modelos UWE</li>
<li>Diseño de contenido, mapa del sitio y prototipos</li>
<li>Arquitectura de la aplicación y diseño de la base de datos</li>
<li>Documentación de la API</li>
<li>Tabla de trazabilidad</li>
<li>Pruebas y resultados</li>
<li>Limitaciones, conclusiones y referencias</li>
</ol>
<p class="toc-note">Anexos: cuentas de demostración, instalación, estructura del repositorio y evidencias.</p>
</div>

# 2. Problema, objetivos y alcance

## 2.1 Contexto y problema

El consumo de cine y series se reparte entre varias plataformas, con catálogos, perfiles y listas separadas. Para un usuario resulta difícil recordar qué título estaba viendo, en qué perfil y en qué punto; para un administrador, mantener un catálogo coherente sin una herramienta de gestión es propenso a errores. En el contexto académico, además, se necesita demostrar un flujo completo que integre análisis, modelado UWE, interfaz, base de datos, backend y API.

**CinemaxPlus** resuelve ese problema con una aplicación web que centraliza un catálogo de 35 títulos, perfiles por cuenta, favoritos, lista “Ver más tarde”, avance de reproducción, membresías y reportes. El administrador mantiene el catálogo desde un panel que consume una API JSON propia. El pago Premium es simulado y valida la tarjeta con el algoritmo de Luhn.

## 2.2 Usuarios y necesidades

| Usuario | Necesidad principal | Funciones asociadas |
|---|---|---|
| Visitante | Conocer la propuesta y comparar planes antes de registrarse | Portada, planes, equipo, registro y login |
| Cliente | Ver contenido, organizarlo y retomarlo donde lo dejó | Perfiles, catálogo, reproductor, favoritos, “Ver más tarde”, reportes, datos de cuenta |
| Administrador | Mantener el catálogo disponible y consistente | Panel de catálogo, alta, edición, baja lógica y reactivación mediante API |
| Pasarela simulada | Validar el medio de pago del plan Premium | Luhn, CVV y fecha de vencimiento |

## 2.3 Objetivo general

Desarrollar una aplicación web en PHP 8 con base de datos relacional MariaDB que permita a un cliente completar el proceso de registro, membresía, selección de perfil, reproducción y seguimiento de contenido, y a un administrador gestionar el catálogo mediante una API JSON documentada, aplicando la metodología UWE y verificación con pruebas automatizadas.

## 2.4 Objetivos específicos

1. Definir requisitos funcionales verificables y casos de uso con escenarios principales y alternos.
2. Elaborar los modelos UWE de requisitos, contenido, navegación y presentación coherentes con la implementación final.
3. Implementar registro, login, logout, actualización de datos de cuenta y control de acceso por rol verificados en el servidor.
4. Diseñar una base de datos relacional con al menos siete tablas del dominio, claves foráneas e integridad referencial.
5. Implementar el CRUD del catálogo, el proceso de membresía/premium y el guardado de avance por perfil.
6. Desarrollar una API JSON propia con validación, códigos HTTP coherentes, CSRF, ETag y documentación por endpoint.
7. Consumir la API desde la pantalla administrativa y demostrar el flujo completo con pruebas en escritorio y móvil.

## 2.5 Alcance

**Incluido**

- Registro, login, logout y actualización de nombre, correo y contraseña.
- Membresías Regular y Premium con pago simulado.
- Perfiles de streaming con avatar y género favorito.
- Catálogo de 35 títulos, filtro por género, reproductor HTML5 y avance por perfil.
- Favoritos, “Ver más tarde”, reporte de avance y reporte de cuenta.
- Rol administrador con panel y API JSON de películas.
- Script de base de datos con datos de demostración, cuentas por rol, README, colección Postman, `.http` y configuración de ejemplo.
- Pruebas Cypress de flujo, CRUD, validaciones, permisos, API y navegación móvil/escritorio.

**Excluido en esta versión**

- Pasarela de pago real y cobro de dinero.
- Verificación de correo y recuperación de contraseña.
- Edición de perfiles de streaming existentes (se crean y eliminan; la cuenta sí se actualiza).
- Gestión administrativa de cuentas y membresías.
- Recomendaciones, descargas offline reales, DRM o aplicaciones móviles nativas.

## 2.6 Metodología y tecnologías

Se aplicó un desarrollo incremental con modelado UWE antes de la implementación y ajuste de los modelos al final. La verificación combinó pruebas HTTP, revisión visual y Cypress.

| Capa | Tecnología |
|---|---|
| Presentación | HTML5, CSS3, JavaScript, PHP 8.2 |
| Lógica y datos | PHP con PDO, DAOs en `modelo/`, bootstrap de sesión |
| Base de datos | MariaDB 10.4 (XAMPP) / MariaDB 10.11 (Docker), InnoDB |
| API | PHP JSON, controlador `api/index.php`, validador `api/validacion.php` |
| Pruebas | Cypress 16.5 con Chrome, `cy.request`, capturas y evidencias JSON |
| Modelos | PlantUML 1.2025.10 (UWE) |
| Despliegue | XAMPP y Docker Compose |

# 3. Requisitos y casos de uso

## 3.1 Requisitos funcionales

| ID | Requisito | Criterio verificable |
|---|---|---|
| RF-01 | Registro de cuenta | El visitante crea una cuenta con nombre, correo único y contraseña de al menos 6 caracteres; se rechazan datos inválidos y correos repetidos. |
| RF-02 | Inicio y cierre de sesión | Credenciales válidas inician sesión; las rutas privadas redirigen al login sin sesión; el logout destruye la sesión. |
| RF-03 | Actualización de datos de la cuenta | El usuario cambia nombre, correo único y contraseña con la contraseña actual; los cambios se reflejan en la sesión y el reporte. |
| RF-04 | Gestión de perfiles de streaming | El cliente crea y elimina perfiles con nombre, avatar y género favorito; la clave es única por cuenta y el borrado elimina datos asociados. |
| RF-05 | Consulta de planes | Visitante y cliente ven Regular y Premium con precios y beneficios; el visitante no contrata sin sesión. |
| RF-06 | Contratación Premium | El cliente paga con tarjeta válida (Luhn, CVV, vencimiento) y se registra una sola membresía vigente; los errores se rechazan. |
| RF-07 | Catálogo con filtro | El cliente ve los 35 títulos activos agrupados por género y el filtro devuelve los títulos correspondientes. |
| RF-08 | Reproducción y avance | El reproductor guarda minuto y duración, retoma el avance y lo reporta por perfil. |
| RF-09 | Favoritos y “Ver más tarde” | El cliente agrega y quita títulos de sus listas por perfil; la fila se actualiza sin recargar. |
| RF-10 | Reportes | El cliente consulta avance (porcentaje, terminadas, promedio) y cuenta (membresía, perfiles e historial). |
| RF-11 | Administración del catálogo | El administrador crea, edita, desactiva y reactiva títulos; la baja lógica conserva el historial. |
| RF-12 | API JSON | Listar, consultar, crear, actualizar y desactivar; filtros, paginación, validación, 404, 401/403, CSRF y ETag; una pantalla la consume. |
| RF-13 | Control de acceso por rol | Visitante, cliente y administrador acceden solo a sus funciones; la autorización se verifica en el servidor. |

## 3.2 Casos de uso

| CU | Nombre | Actor(es) | RF |
|---|---|---|---|
| CU-01 | Registro de cuenta | Visitante | RF-01 |
| CU-02 | Inicio y cierre de sesión | Visitante, Cliente, Administrador | RF-02 |
| CU-03 | Actualización de datos de la cuenta | Cliente, Administrador | RF-03 |
| CU-04 | Gestión de perfiles de streaming | Cliente | RF-04 |
| CU-05 | Consulta de planes | Visitante, Cliente | RF-05 |
| CU-06 | Contratación Premium y pago | Cliente, Pasarela | RF-06 |
| CU-07 | Exploración del catálogo | Cliente | RF-07 |
| CU-08 | Reproducción y avance | Cliente | RF-08 |
| CU-09 | Gestión de favoritos | Cliente | RF-09 |
| CU-10 | Gestión de “Ver más tarde” | Cliente | RF-09 |
| CU-11 | Reporte de avance | Cliente | RF-10 |
| CU-12 | Reporte de cuenta | Cliente | RF-10 |
| CU-13 | Administración del catálogo | Administrador | RF-11 |
| CU-14 | Consumo de la API JSON | Administrador, Visitante, Cliente | RF-12 |
| CU-15 | Control de acceso por rol | Visitante, Cliente, Administrador | RF-13 |
| CU-16 | Consulta de información pública | Visitante | RF-05, RF-07 |

La descripción completa de cada caso, con flujo básico y alternos, está en `CU_Y_ACTORES.md`. La matriz de actores y la relación con los RF están en ese mismo documento y en `docs/trazabilidad.md`.

## 3.3 Escenario principal: de visitante a cliente

1. El visitante abre la portada, consulta los planes y el equipo.
2. Se registra en `registro.php` con nombre, correo único y contraseña.
3. Inicia sesión; como no tiene membresía, el sistema lo lleva a `membresia.php`.
4. Elige Regular (gratis) y el sistema lo lleva a `usuarios.php`.
5. Crea un perfil con avatar, nombre y género favorito.
6. Entra al catálogo, filtra por género y abre un título.
7. El reproductor guarda el avance cada 10 segundos y al salir.
8. Consulta “Mi avance” (porcentaje y terminadas) y “Mi cuenta” (membresía y perfiles).
9. Actualiza su nombre o contraseña en `perfil.php`.
10. Cierra sesión; la sesión se destruye y vuelve al login.

**Resultado:** el cliente completó el proceso de principio a fin y sus datos quedaron persistidos en MariaDB, asociados a su cuenta y a su perfil.

## 3.4 Escenario administrativo

1. El administrador inicia sesión con `admin@test.com`.
2. El sistema lo redirige al panel `admin_peliculas.php` porque `rol = 'administrador'` y `verificado = 1`.
3. El panel lista los títulos mediante `GET /api/v1/peliculas`.
4. Crea un título; la API responde 201 con `Location` y `ETag`.
5. Edita el título con `PUT` e `If-Match`; si la versión cambió, recibe 412 y recarga.
6. Desactiva el título con `DELETE` (204, baja lógica); el catálogo deja de mostrarlo, pero el historial se conserva.
7. Lo reactiva con `PUT` y `estado=activo`.

## 3.5 Escenarios de error

| Escenario | Respuesta esperada |
|---|---|
| Registro con correo existente | Mensaje “El correo ya está registrado.”; no se inserta |
| Login con contraseña incorrecta | Mensaje genérico; no se revela si el correo existe |
| Acceso a página privada sin sesión | Redirección a `login.php` |
| Cliente abre el panel administrativo | 403 “Acceso restringido.” |
| Tarjeta que no pasa Luhn o vencida | Mensaje específico; no se registra la membresía |
| Correo duplicado al actualizar la cuenta | Mensaje; no se actualiza |
| API sin sesión en operación restringida | 401 `UNAUTHENTICATED` |
| API sin CSRF o sin rol | 403 `FORBIDDEN` |
| Recurso inexistente | 404 `MOVIE_NOT_FOUND` o `ROUTE_NOT_FOUND` |
| Método no permitido | 405 con cabecera `Allow` |
| `PUT` con versión obsoleta | 412 `STALE_VERSION` |
| Datos inválidos en la API | 422 con `details` por campo |

## 3.6 Decisión de alcance sobre perfiles

El equipo acordó **no editar perfiles de streaming existentes**: se crean y se eliminan. La actualización de datos personales de la cuenta sí se implementó (RF-03), porque la guía la exige de forma explícita. Esta decisión se refleja en los casos de uso y en las limitaciones del informe.

# 4. Modelos UWE

UWE (UML-based Web Engineering) organiza el desarrollo web en modelos complementarios: requisitos, contenido, navegación y presentación. Los cuatro modelos se generaron con PlantUML a partir de la versión final del código; las fuentes `.puml` y las imágenes están en `docs/uwe/`.

## 4.1 Modelo de requisitos

<img class="tall" src="../uwe/01-requisitos.png" alt="Modelo de requisitos UWE">

<p class="caption">Figura 4.1. Actores, casos de uso y relaciones de inclusión. La versión ampliada está en <code>docs/uwe/01-requisitos.png</code>.</p>

El modelo muestra los cuatro actores (Visitante, Cliente, Administrador y Pasarela simulada), los 16 casos de uso y las relaciones `include` entre sesión, API, catálogo y acceso. Las notas resumen los casos de cada actor y aclaran que la API requiere administrador, CSRF y ETag.

## 4.2 Modelo de contenido

<img class="wide" src="../uwe/02-contenido.png" alt="Modelo de contenido UWE">

<p class="caption">Figura 4.2. Clases del dominio, atributos, claves y relaciones con multiplicidades.</p>

Las siete clases corresponden a las siete tablas de `database_mariadb.sql`. `Cliente` se relaciona con `Perfil` y `Membresia`; `Perfil` con `Favorito`, `Progreso` y `VerDespues`; y `Contenido` con esas tres tablas. Las claves foráneas del modelo coinciden con las ocho restricciones InnoDB del script. La nota de `Contenido` recuerda que la baja es lógica y conserva el historial.

## 4.3 Modelo de navegación

<img class="wide" src="../uwe/03-navegacion.png" alt="Modelo de navegación UWE">

<p class="caption">Figura 4.3. Nodos de navegación, enlaces y mecanismos de acceso por rol.</p>

El modelo separa los nodos públicos, los del cliente, la suscripción y la administración. Cada nodo tiene su archivo `.php` o la ruta `/api/v1/peliculas`; los enlaces indican el mecanismo de acceso (menú, clic en título, redirección, `fetch`). Las notas aclaran que el catálogo y el reproductor usan DAOs, mientras que el panel administrativo consume la API.

## 4.4 Modelo de presentación

<img class="wide" src="../uwe/04-presentacion-parte1.png" alt="Modelo de presentación UWE, parte 1">

<p class="caption">Figura 4.4a. Pantallas públicas: portada, registro y login.</p>

<img class="wide" src="../uwe/04-presentacion-parte2.png" alt="Modelo de presentación UWE, parte 2">

<p class="caption">Figura 4.4b. Suscripción, administración y perfiles.</p>

<img class="wide" src="../uwe/04-presentacion-parte3.png" alt="Modelo de presentación UWE, parte 3">

<p class="caption">Figura 4.4c. Catálogo, reproductor, reportes y datos de cuenta.</p>

Cada clase `<<presentationClass>>` representa una pantalla y enumera sus elementos: menús, formularios, campos, botones, enlaces, listas, tablas, imágenes, video, filtros y barras de avance. Las relaciones muestran la navegación entre pantallas y el consumo de la API desde el panel administrativo.

## 4.5 Coherencia de los modelos

- **Requisitos ↔ casos de uso:** los 16 CU cubren los 13 RF y los tres roles.
- **Contenido ↔ base de datos:** las siete clases y las ocho relaciones coinciden con el script InnoDB.
- **Navegación ↔ rutas:** no hay nodos sin archivo o endpoint; no hay enlaces vacíos.
- **Presentación ↔ pantallas reales:** cada clase del modelo tiene su captura en `docs/diseno/prototipos/`.
- **Trazabilidad:** la tabla de la sección 8 conecta cada RF con su CU, ruta, componente y prueba.

# 5. Diseño de contenido, mapa del sitio y prototipos

## 5.1 Mapa del sitio

<img class="wide" src="../diseno/01-mapa-del-sitio.png" alt="Mapa del sitio">

<p class="caption">Figura 5.1. Mapa del sitio: público, cliente, administrador y servicios de API.</p>

El mapa agrupa las rutas por rol. Las páginas públicas no requieren sesión; las del cliente pasan por el login y la selección de perfil; el administrador entra al panel; la API se separa en lectura pública y escritura administrativa.

## 5.2 Recorridos por rol

### Visitante

| Paso | Pantalla | Acción | Salida |
|---|---|---|---|
| 1 | `/` | Ver propuesta, video y noticias | Botones de registro y login |
| 2 | `membresia.php` | Comparar planes | Aviso de inicio de sesión para contratar |
| 3 | `contactanos.php` | Ver el equipo | Enlaces de acceso |
| 4 | `registro.php` | Crear cuenta | `login.php?registrado=1` |
| 5 | `login.php` | Iniciar sesión | Membresía, perfiles o panel |

### Cliente

| Paso | Pantalla | Acción | Salida |
|---|---|---|---|
| 1 | `login.php` | Autenticarse | Membresía o perfiles |
| 2 | `membresia.php` / `pago.php` | Elegir plan y pagar | Membresía registrada |
| 3 | `usuarios.php` | Crear o elegir perfil | Catálogo del perfil |
| 4 | `repertorio.php` | Filtrar y abrir título | Reproductor |
| 5 | `reproductor.php` | Reproducir y salir | Avance guardado |
| 6 | `favoritos.php` | Gestionar favoritos | Lista actualizada |
| 7 | `reporte_avance.php` / `reporte_cuenta.php` | Consultar reportes | Estadísticas y cuenta |
| 8 | `perfil.php` | Actualizar datos | Datos guardados |
| 9 | Cualquier pantalla | Cerrar sesión | Login |

### Administrador

| Paso | Pantalla | Acción | Salida |
|---|---|---|---|
| 1 | `login.php` | Autenticarse | `admin_peliculas.php` |
| 2 | Panel | Buscar y listar | Lista paginada |
| 3 | Panel | Crear | 201 + Location + ETag |
| 4 | Panel | Editar con If-Match | 200 |
| 5 | Panel | Desactivar | 204 (baja lógica) |
| 6 | Panel | Reactivar | 200 |

Los recorridos completos, con caminos de error, están en `docs/diseno/recorridos.md`.

## 5.3 Prototipos de las pantallas principales

Las siguientes capturas son reales, tomadas de la aplicación con la semilla de demostración. La galería completa, con 16 pantallas y sus elementos de interacción, está en `docs/diseno/prototipos.md`.

<img class="wide" src="../diseno/prototipos/00-portada-escritorio.png" alt="Portada">
<p class="caption">Figura 5.2. Portada pública con propuesta, registro, login, video y noticias.</p>

<img class="wide" src="../diseno/prototipos/01-login.png" alt="Login">
<p class="caption">Figura 5.3. Inicio de sesión; el formulario redirige según el rol y la membresía.</p>

<img class="wide" src="../diseno/prototipos/03-planes.png" alt="Planes">
<p class="caption">Figura 5.4. Planes Regular y Premium; el visitante puede consultarlos sin cuenta.</p>

<img class="wide" src="../diseno/prototipos/05-catalogo.png" alt="Catálogo">
<p class="caption">Figura 5.5. Catálogo con hero, “Continuar viendo”, filtros y tarjetas con favorito y “Ver más tarde”.</p>

<img class="wide" src="../diseno/prototipos/06-reproductor.png" alt="Reproductor">
<p class="caption">Figura 5.6. Reproductor HTML5 con título, género y regreso al catálogo.</p>

<img class="wide" src="../diseno/prototipos/09-cuenta.png" alt="Cuenta">
<p class="caption">Figura 5.7. Reporte de cuenta con membresía, perfiles e historial; enlace a “Mis datos”.</p>

<img class="wide" src="../diseno/prototipos/10-perfil.png" alt="Mis datos">
<p class="caption">Figura 5.8. Actualización de nombre, correo y contraseña con validación de la contraseña actual.</p>

<img class="wide" src="../diseno/prototipos/11-admin.png" alt="Panel administrativo">
<p class="caption">Figura 5.9. Panel administrativo que consume la API: búsqueda, listado, edición y baja lógica.</p>

<img class="narrow" src="../diseno/prototipos/12-menu-movil.png" alt="Menú móvil">
<p class="caption">Figura 5.10. Menú móvil desplegable; la barra horizontal se reemplaza por un botón hamburguesa por debajo de 768 px.</p>

## 5.4 Contenido y adaptabilidad

- **Datos suficientes:** 35 títulos, 4 perfiles, 9 favoritos, 18 registros de avance, 4 membresías y 2 pendientes en la semilla.
- **Sin pantallas vacías:** las listas vacías tienen mensajes y un enlace de regreso; la portada tiene noticias y video; el catálogo tiene filas por género.
- **Sin enlaces sin destino:** se eliminaron los `href="#"` de la portada; todas las rutas existen.
- **Móvil:** el menú se convierte en hamburguesa; las tablas del reporte se desplazan dentro de su tarjeta; la portada no se recorta y no hay desborde horizontal a 375×812.
- **Escritorio:** barra horizontal, hero, carruseles y formularios centrados a 1280×800.

# 6. Arquitectura de la aplicación y diseño de la base de datos

## 6.1 Arquitectura

<img class="wide" src="../arquitectura/01-arquitectura.png" alt="Arquitectura">

<p class="caption">Figura 6.1. Capas de presentación, lógica y acceso a datos, API JSON y MariaDB.</p>

La aplicación separa:

- **Presentación:** páginas `.php` que renderizan HTML y el panel administrativo que consume JSON.
- **Configuración y sesión:** `config/bootstrap.php` inicia la sesión, carga helpers y centraliza `requerirLogin()` y `cuentaActual()`.
- **Lógica y acceso a datos:** DAOs en `modelo/` (`ContenidoDAO`, `FavoritoDAO`, `ProgresoDAO`, `MembresiaDAO`, `ReporteDAO`, `VerDespuesDAO`) y utilidades (`PasswordUtil`, `TarjetaUtil`).
- **API:** `api/index.php` resuelve ruta y método, valida permisos, usa `api/validacion.php` y ejecuta SQL preparado; el panel `admin_peliculas.php` la consume con `fetch`.
- **Persistencia:** PDO con consultas preparadas y `ATTR_EMULATE_PREPARES = false`; MariaDB con tablas InnoDB y claves foráneas.
- **Despliegue:** XAMPP (Apache + MySQL/MariaDB) o Docker (`php:8.2-apache` + `mariadb:10.11`).

## 6.2 Estructura del código

| Ruta | Responsabilidad |
|---|---|
| `config/bootstrap.php` | Sesión, helpers, guardias de autenticación |
| `modelo/ConexionDB.php` | Conexión PDO configurable por variables de entorno |
| `modelo/*DAO.php` | Consultas y operaciones por entidad |
| `api/index.php` | Controlador JSON de películas |
| `api/validacion.php` | Validación de filtros y cuerpos |
| `api/admin.js` | Cliente `fetch` del panel administrativo |
| `*.php` | Páginas de presentación |
| `database_mariadb.sql` | Esquema InnoDB + datos demo |
| `database/migrations/0.1.sql` | Migración para bases anteriores |
| `database/zz-app-privileges.sql` | Permisos mínimos de la cuenta de la aplicación |
| `cypress/e2e/` | Pruebas E2E y de API |
| `docs/` | UWE, diseño, pruebas, API e informe |

## 6.3 Diseño de la base de datos

El modelo completo de clases y relaciones está en la figura 4.2. El script `database_mariadb.sql` crea la base `cinemax_plus` con siete tablas InnoDB y ocho claves foráneas.

| Tabla | Filas demo | Clave primaria | Claves foráneas |
|---|---|---|---|
| `cliente` | 4 | `id` | — |
| `contenido` | 35 | `id_contenido` | — |
| `usuarios` | 4 | `perfil_key` | `cliente_id` → `cliente.id` |
| `membresias` | 4 | `id` | `cliente_id` → `cliente.id` |
| `favs` | 9 | `id_fav` | `usuario` → `usuarios.perfil_key`; `id_contenido` → `contenido.id_contenido` |
| `progreso` | 18 | `id_progreso` | `usuario` → `usuarios.perfil_key`; `id_contenido` → `contenido.id_contenido` |
| `ver_despues` | 2 | `id_ver_despues` | `usuario` → `usuarios.perfil_key`; `id_contenido` → `contenido.id_contenido` |

Decisiones de diseño:

- **InnoDB y claves foráneas:** integridad referencial y borrado en cascada de favoritos, avance y pendientes al eliminar un perfil.
- **Baja lógica de contenido:** `estado` (`activo`/`inactivo`) y `version` para ETag; conserva el historial.
- **Perfil de streaming separado de la cuenta:** `usuarios.perfil_key` es la clave del perfil; `cliente` guarda las credenciales y el rol.
- **Una membresía premium vigente:** la inserción condicional evita duplicados y conserva el historial de membresías.
- **Datos demo:** 35 títulos con año, duración, imagen y video; perfiles, favoritos, avance y membresías coherentes.

## 6.4 Seguridad

- Consultas preparadas con PDO en toda la aplicación y en la API.
- Contraseñas con SHA-256 + salt; las cuentas legacy en texto plano se re-hashean en el primer login; el script CLI de administradores usa `password_hash` (bcrypt).
- Autorización en el servidor: `requerirLogin()`, validación de que el perfil pertenece al cliente, rol `administrador` consultado en la base de datos y `.htaccess` que bloquea archivos sensibles.
- API con CSRF (`X-CSRF-Token` + `X-Requested-With`), `ETag`/`If-Match` y sin exponer contraseñas ni `video_url` a visitantes.
- Sesión con `HttpOnly`, `SameSite=Lax` y regeneración de ID al iniciar sesión.
- El archivo `.env` no se versiona; `.env.example` documenta las variables.

## 6.5 Despliegue y verificación

| Entorno | Verificación |
|---|---|
| XAMPP | Copia limpia en `htdocs/PF_INGWEB_CINEMAX_API`; 29 archivos PHP con sintaxis correcta; landing 200; login cliente y admin 302; API 200; `.sql` y `docs` 403 |
| Docker | `docker compose up -d --build`; `db-check` → `API schema: OK`; landing 200; API 200; panel admin 200; 4 clientes, 35 títulos y 4 perfiles |

El README documenta ambos caminos y las cuentas demo. El script de base elimina y recrea `cinemax_plus`; debe usarse en una instalación limpia.

# 7. Documentación de la API

La documentación completa, con ejemplos de solicitud/respuesta y errores, está en `docs/api.md`. El contrato está en `docs/openapi.yaml`; las peticiones reproducibles en `docs/api.http` y en la colección Postman.

## 7.1 Base y formato

- **XAMPP:** `http://localhost/PF_INGWEB_CINEMAX_API/api/v1`
- **Docker:** `http://127.0.0.1:8080/api/v1`
- Formato JSON UTF-8; éxito `{"success": true, "data": ...}`; error `{"success": false, "error": {"code", "message", "details"}}`.

## 7.2 Autenticación y permisos

| Operación | Sesión | Rol | CSRF | ETag |
|---|---|---|---|---|
| GET colección activa | No | — | — | — |
| GET colección inactiva/todos | Sí | Administrador | — | — |
| GET detalle activo | No | — | — | — |
| GET detalle inactivo o con video/version | Sí | Administrador | — | Se devuelve |
| POST | Sí | Administrador | Sí | — |
| PUT | Sí | Administrador | Sí | `If-Match` |
| DELETE | Sí | Administrador | Sí | — |

El token CSRF se obtiene de la sesión y se publica en `admin_peliculas.php` como `<meta name="csrf-token">`. Las escrituras exigen `X-Requested-With: XMLHttpRequest` y `X-CSRF-Token`.

## 7.3 Endpoints

| Método | Ruta | Propósito | Éxito | Errores principales |
|---|---|---|---|---|
| GET | `/peliculas` | Listar con filtros y paginación | 200 | 401, 403, 422 |
| GET | `/peliculas/{id}` | Consultar un título | 200 | 400, 404 |
| POST | `/peliculas` | Crear | 201 + Location + ETag | 400, 401, 403, 422 |
| PUT | `/peliculas/{id}` | Reemplazar | 200 + ETag | 400, 401, 403, 404, 412, 422 |
| DELETE | `/peliculas/{id}` | Desactivar | 204 | 400, 401, 403, 404 |
| — | Ruta desconocida | — | — | 404 `ROUTE_NOT_FOUND` |
| — | Método no permitido | — | — | 405 + `Allow` |
| — | Error no controlado | — | — | 500 `INTERNAL_ERROR` |

## 7.4 Parámetros y datos requeridos

**Parámetros de consulta (`GET /api/v1/peliculas`):**

| Parámetro | Tipo | Valores permitidos | Por defecto |
|---|---|---|---|
| `genero` | string | Acción, Comedia, Terror, Drama, Ciencia Ficción, Animación, Aventura | todos |
| `buscar` | string | Texto hasta 100 caracteres (búsqueda parcial en título) | — |
| `orden` | string | `id`, `titulo`, `anio`, `duracion` | `id` |
| `direccion` | string | `asc`, `desc` | `asc` |
| `pagina` | integer | ≥ 1 | `1` |
| `limite` | integer | 1 a 100 | `20` |
| `estado` | string | `activo`, `inactivo` (admin), `todos` (admin) | `activo` |

**Cuerpo JSON (`POST` y `PUT`):**

| Campo | Tipo | Requerido | Regla de validación |
|---|---|---|---|
| `titulo` | string | Sí | 1 a 150 caracteres, sin espacios al inicio/fin |
| `genero` | string | Sí | Uno de los 7 géneros permitidos |
| `anio` | integer | Sí | 1888 a año actual + 1 |
| `duracion` | integer | Sí | 1 a 600 minutos |
| `imagen_url` | string | Sí | URL `http`/`https`, máx. 255 caracteres |
| `video_url` | string / `null` | No | URL `http`/`https` (máx. 255) o `null` |
| `estado` | string | En `PUT` (opcional en `POST`) | `activo` (por defecto en `POST`) o `inactivo` |

## 7.5 Ejemplos de solicitud y respuesta por endpoint

**1. Consultar colección (`GET /api/v1/peliculas?genero=Animación&limite=2`) — Respuesta `200 OK`:**

```json
{
  "success": true,
  "data": [
    {"id": 51, "titulo": "Toy Story", "genero": "Animación", "anio": 1995, "duracion": 120, "imagen_url": "https://img.youtube.com/vi/c51ND9Hdbw0/hqdefault.jpg", "estado": "activo"},
    {"id": 52, "titulo": "Spirited Away", "genero": "Animación", "anio": 2001, "duracion": 120, "imagen_url": "https://img.youtube.com/vi/ByXuk9QqQkk/hqdefault.jpg", "estado": "activo"}
  ],
  "meta": {"pagina": 1, "limite": 2, "total": 5, "total_paginas": 3}
}
```

**2. Consultar por identificador (`GET /api/v1/peliculas/1`) — Respuesta `200 OK` (público sin `video_url`; admin agrega `video_url`, `version` y cabecera `ETag`):**

```json
{
  "success": true,
  "data": {"id": 1, "titulo": "Mad Max: Fury Road", "genero": "Acción", "anio": 2015, "duracion": 120, "imagen_url": "https://img.youtube.com/vi/hEJnMQG9ev8/hqdefault.jpg", "estado": "activo"}
}
```

**3. Crear un título (`POST /api/v1/peliculas`) — Requiere sesión admin, `X-Requested-With: XMLHttpRequest` y `X-CSRF-Token`:**

```json
{
  "titulo": "Documentacion API",
  "genero": "Drama",
  "anio": 2024,
  "duracion": 100,
  "imagen_url": "https://example.com/doc.jpg",
  "video_url": null,
  "estado": "activo"
}
```

Respuesta `201 Created` (cabeceras `Location: /PF_INGWEB_CINEMAX_API/api/v1/peliculas/61`, `ETag: "1"`):

```json
{
  "success": true,
  "data": {"id": 61, "titulo": "Documentacion API", "genero": "Drama", "anio": 2024, "duracion": 100, "imagen_url": "https://example.com/doc.jpg", "video_url": null, "estado": "activo", "version": 1}
}
```

**4. Actualizar un título (`PUT /api/v1/peliculas/61`) — Requiere sesión admin, CSRF y cabecera `If-Match: "1"`:**

Envía el objeto JSON completo (con `estado` obligatorio). Respuesta `200 OK` con cabecera `ETag: "2"` y `data.version = 2`. Si otro administrador modificó el registro, devuelve `412 STALE_VERSION`.

**5. Desactivar un título (`DELETE /api/v1/peliculas/61`) — Requiere sesión admin y CSRF:**

Realiza baja lógica (`estado = 'inactivo'`, conserva favoritos y progreso). Respuesta `204 No Content` sin cuerpo (idempotente). Para reactivarlo se usa `PUT` con `estado: "activo"`.

## 7.6 Ejemplos de error

```json
{"success":false,"error":{"code":"UNAUTHENTICATED","message":"Inicie sesión."}}
```

```json
{"success":false,"error":{"code":"FORBIDDEN","message":"Verificación de solicitud fallida."}}
```

```json
{"success":false,"error":{"code":"MOVIE_NOT_FOUND","message":"Título inexistente."}}
```

```json
{"success":false,"error":{"code":"VALIDATION_ERROR","message":"Datos inválidos.","details":{"limite":"Filtro inválido."}}}
```

```json
{"success":false,"error":{"code":"STALE_VERSION","message":"Recargue el título antes de editar."}}
```

## 7.7 Consumo desde la aplicación

`admin_peliculas.php` carga `api/admin.js`, que usa `fetch` para listar, crear, editar y desactivar. Envía la cookie de sesión, `X-Requested-With`, `X-CSRF-Token` y, en `PUT`, `If-Match`. Esto demuestra el requisito de que al menos una pantalla consuma la API propia.

# 8. Tabla de trazabilidad

| RF | Caso(s) de uso | Pantalla / ruta | Componente | Prueba(s) |
|---|---|---|---|---|
| RF-01 | CU-01, CU-16 | `registro.php`, `login.php` | `registro.php`, `PasswordUtil`, tabla `cliente` | CP-01, CP-03, CP-04, CP-05, CP-06 |
| RF-02 | CU-02 | `login.php`, `logout.php` | `bootstrap.php`, `login.php`, `logout.php` | CP-01, CP-12 |
| RF-03 | CU-03 | `perfil.php` | `perfil.php`, `PasswordUtil`, tabla `cliente` | CP-10, CP-26 |
| RF-04 | CU-04 | `usuarios.php` | `usuarios.php`, tabla `usuarios`, cascada | CP-01, CP-09 |
| RF-05 | CU-05, CU-16 | `membresia.php` | `MembresiaDAO`, `membresia.php` | CP-01, CP-29 |
| RF-06 | CU-06 | `membresia.php`, `pago.php` | `MembresiaDAO`, `TarjetaUtil`, `pago.php` | CP-01, CP-07, CP-08 |
| RF-07 | CU-07, CU-16 | `repertorio.php` | `ContenidoDAO`, `repertorio.php`, CSS | CP-01, CP-21, CP-22, CP-24, CP-29 |
| RF-08 | CU-08 | `reproductor.php` | `ProgresoDAO`, `ContenidoDAO`, `reproductor.php` | CP-01 |
| RF-09 | CU-09, CU-10 | `repertorio.php`, `favoritos.php` | `FavoritoDAO`, `VerDespuesDAO`, AJAX | CP-27, CP-28 |
| RF-10 | CU-11, CU-12 | `reporte_avance.php`, `reporte_cuenta.php` | `ReporteDAO`, `ProgresoDAO` | CP-01, CP-25, CP-26 |
| RF-11 | CU-13 | `admin_peliculas.php` | `api/index.php`, `api/admin.js`, `ContenidoDAO` | CP-02, CP-20 |
| RF-12 | CU-14 | `/api/v1/peliculas` | `api/index.php`, `api/validacion.php`, `ConexionDB` | CP-11, CP-14, CP-17, CP-18, CP-19, CP-20 |
| RF-13 | CU-15 | Guards, panel y API | `bootstrap.php`, `.htaccess`, `api/index.php` | CP-12, CP-13, CP-14, CP-15, CP-16 |

La tabla completa, con la relación RF → CU y los casos de uso por actor, está en `docs/trazabilidad.md`. Las pruebas CP están detalladas en `docs/pruebas/casos-de-prueba.md`.

# 9. Pruebas y resultados

## 9.1 Estrategia y entorno

Se combinaron pruebas HTTP con `curl`, recorridos manuales en navegador y 29 pruebas automatizadas con Cypress. Las pruebas de Cypress cubren el flujo principal, el CRUD administrativo, las validaciones, los permisos, la API y la navegación en escritorio y móvil. Se ejecutaron con **Chrome 158** (el navegador Electron incluido en Cypress agotaba el tiempo de captura) sobre XAMPP con PHP 8.2.12 y MariaDB 10.4.32.

| Dato | Valor |
|---|---|
| Pruebas | 29 |
| Aprobadas | 29 |
| Fallidas | 0 |
| Duración | 00:46 |
| Capturas | 15 |
| Evidencias JSON | `api-listado.json`, `api-crud.json` |
| Log | `docs/pruebas/ejecucion-cypress.txt` |

## 9.2 Cobertura de los tipos exigidos

| Tipo | Casos |
|---|---|
| Proceso principal completo | CP-01 |
| Operaciones sobre la entidad principal | CP-02, CP-17 a CP-20 |
| Datos inválidos y campos obligatorios | CP-03 a CP-11 |
| Acceso sin permisos | CP-12 a CP-16 |
| Respuestas correctas y errores de la API | CP-11, CP-14, CP-17 a CP-20 |
| Navegación y visualización en móvil y computadora | CP-21 a CP-25 |
| Actualización de datos de la cuenta | CP-26 |
| Listas del usuario | CP-27, CP-28 |
| Información pública | CP-29 |

## 9.3 Casos y resultados

| ID | Pasos | Resultado esperado | Resultado obtenido | Estado | Evidencia |
|---|---|---|---|---|---|
| CP-01 | Registro → login → Regular → crear perfil → filtrar Acción → reproductor → guardar avance 60/120 → reportes | Flujo completo persistido; avance 50 % visible en reportes | Recorrido completado; `POST /reproductor.php` devolvió `{"ok":true}`; reporte mostró 50 % | ✅ | Captura 01-flujo y log |
| CP-02 | Login admin → panel → crear título → editar → desactivar → reactivar | Título creado, editado, inactivo y reactivado con aviso de guardado | Título editado visible como `activo` con mensaje “Cambios guardados.” | ✅ | Captura 02-admin |
| CP-03 | `POST /registro.php` con nombre vacío, correo `invalido` y clave `123` | Rechazo con mensaje de datos inválidos | HTTP 200 con “Datos inválidos. Verifica todos los campos.” | ✅ | Log |
| CP-04 | `POST /registro.php` con correo existente `carlos@gmail.com` | Rechazo por correo duplicado | Mensaje “El correo ya está registrado.” | ✅ | Log |
| CP-05 | `POST /registro.php` con contraseñas distintas | Rechazo por confirmación | Mensaje “Las contraseñas no coinciden.” | ✅ | Log |
| CP-06 | Abrir registro vacío y pulsar “Crear cuenta” | Mensajes de campos obligatorios sin enviar | Tres mensajes visibles; formulario no enviado | ✅ | Captura 03-registro |
| CP-07 | Elegir Premium → enviar tarjeta `4111 1111 1111 1112` sin JS | Rechazo por algoritmo de Luhn en servidor | “Número de tarjeta inválido. No supera la verificación del algoritmo de Luhn.” | ✅ | Captura 03-pago |
| CP-08 | Elegir Premium → tarjeta válida con expiración `01/20` | Rechazo por tarjeta vencida | Mensaje “La tarjeta está vencida.” | ✅ | Log |
| CP-09 | `POST /usuarios.php` con nombre vacío y con 51 caracteres | Rechazo por longitud de nombre | “El nombre debe tener entre 1 y 50 caracteres.” en ambos | ✅ | Log |
| CP-10 | Login `diego@cinemax.test` → `POST /perfil.php` con correo de Carlos | Rechazo por correo duplicado | “Ese correo ya está registrado por otra cuenta.” | ✅ | Log |
| CP-11 | Admin → `POST /api/v1/peliculas` con título vacío, género inválido y año 1800 | HTTP 422 con detalle por campo | HTTP 422 `VALIDATION_ERROR` con `details.titulo` | ✅ | Log |
| CP-12 | Sin sesión: visitar `/usuarios.php` y pedir `/reporte_cuenta.php` | Redirección `302` a `login.php` | `302` a `login.php` y visita redirigida | ✅ | Log |
| CP-13 | Login cliente → pedir `/admin_peliculas.php` | HTTP 403 acceso restringido | HTTP 403 con “Acceso restringido.” | ✅ | Log |
| CP-14 | Sin sesión: `GET ?estado=inactivo` y `POST` sin CSRF | 401 `UNAUTHENTICATED` y 403 `FORBIDDEN` | 401 `UNAUTHENTICATED` y 403 `FORBIDDEN` | ✅ | Log |
| CP-15 | Cliente abre `/admin_peliculas.php` en navegador | Pantalla de acceso restringido | Texto “Acceso restringido.” visible | ✅ | Captura 04-acceso |
| CP-16 | Pedir por HTTP `.sql`, migración, OpenAPI y checker CLI | 403 en archivos protegidos y 404 en checker CLI | 403, 403, 403 y 404 | ✅ | Log |
| CP-17 | `GET /api/v1/peliculas` | 200 JSON, colección activa sin `video_url` | 200, `success=true`, 35 títulos, sin `video_url` | ✅ | JSON `api-listado` |
| CP-18 | `GET /api/v1/peliculas/1` y `?genero=Animación&limite=2` | Detalle id 1 y filtro de 2 títulos de Animación | 200 con id 1; 2 títulos de Animación | ✅ | Log |
| CP-19 | Id `999999`, `limite=101`, ruta inválida, `PATCH` y `estado=inactivo` sin sesión | 404, 422, 404, 405 con `Allow` y 401 | Todos los códigos y errores esperados | ✅ | Log |
| CP-20 | Admin: `POST` → `GET` ETag → `PUT` sin/con `If-Match` → `PUT` obsoleto → `DELETE` → `GET` público | 201, 200, 412, 200, 412, 204 y 404 público | Ciclo completo con ETag y baja lógica verificado | ✅ | JSON `api-crud` y log |
| CP-21 | Portada en escritorio a 1280×800 | Hero, botones y noticias visibles; sin `href="#"` | Correcto; ningún enlace `href="#"` | ✅ | Captura 06-portada |
| CP-22 | Portada en móvil a 375×812 | Sin desborde horizontal; botones visibles | `scrollWidth <= innerWidth`; botones visibles | ✅ | Captura 06-portada-móvil |
| CP-23 | Catálogo móvil → abrir menú hamburguesa → “Mis Favoritos” | Menú desplegable visible y navegación correcta | Menú abierto y navegación a `favoritos.php` | ✅ | Capturas 06-menu y favoritos |
| CP-24 | Catálogo en escritorio a 1280×800 | Barra horizontal visible; hamburguesa oculta | Menú visible; `.nav-toggle` oculto | ✅ | Captura 06-catálogo |
| CP-25 | Reporte de cuenta en móvil a 375×812 | Sin desborde horizontal | `scrollWidth = 375`, tablas desplazables | ✅ | Captura 06-cuenta |
| CP-26 | Registro → cambiar nombre, correo y clave → logout → login nuevo → reporte | Datos actualizados y login con nueva contraseña | “Datos actualizados correctamente.” y nuevo nombre en reporte | ✅ | Captura 07-perfil |
| CP-27 | Catálogo → marcar favorito “John Wick 4” → abrir Mis Favoritos → quitarlo | Título guardado en favoritos y quitado sin errores | Botón activo, visible en favoritos y eliminado al quitar | ✅ | Captura 08-favorito |
| CP-28 | Catálogo → marcar “Ver más tarde” en “John Wick 4” → verificar fila → quitarlo | Fila visible con tarjeta y oculta al quitarlo | Fila “Ver más tarde” actualizada por AJAX | ✅ | Captura 08-ver-más-tarde |
| CP-29 | Sin sesión: visitar planes (`membresia.php`) y equipo (`contactanos.php`) | Planes y equipo visibles; contratar lleva al login | Planes visibles, botón lleva al login y equipo visible | ✅ | Captura 09-planes |

## 9.4 Evidencias visuales

<img class="wide" src="../pruebas/capturas/01-flujo-principal.cy.js/01-flujo-principal-reporte.png" alt="Flujo principal">
<p class="caption">Figura 9.1. Reporte de cuenta al final del flujo principal (CP-01).</p>

<img class="wide" src="../pruebas/capturas/02-admin-crud.cy.js/02-admin-catalogo.png" alt="Panel admin">
<p class="caption">Figura 9.2. Panel administrativo durante el CRUD de prueba (CP-02).</p>

<img class="wide" src="../pruebas/capturas/03-validaciones.cy.js/03-pago-tarjeta-invalida.png" alt="Pago inválido">
<p class="caption">Figura 9.3. Rechazo de una tarjeta que no pasa Luhn (CP-07).</p>

<img class="narrow" src="../pruebas/capturas/06-movil-escritorio.cy.js/06-menu-movil.png" alt="Menú móvil">
<p class="caption">Figura 9.4. Menú móvil abierto durante la prueba de navegación (CP-23).</p>

<img class="wide" src="../pruebas/capturas/07-perfil.cy.js/07-perfil-actualizado.png" alt="Perfil actualizado">
<p class="caption">Figura 9.5. Reporte de cuenta con el nombre actualizado (CP-26).</p>

<img class="wide" src="../pruebas/capturas/04-permisos.cy.js/04-acceso-denegado.png" alt="Acceso denegado">
<p class="caption">Figura 9.6. Bloqueo del panel administrativo para un cliente (CP-15).</p>

## 9.5 Correcciones derivadas de las pruebas

Las pruebas detectaron y se corrigieron antes de la entrega:

1. **Membresías duplicadas:** el pago insertaba una fila nueva en cada envío. Se cambió a una inserción condicional y se valida la membresía premium vigente.
2. **Portada móvil recortada:** `height: 100vh` y `overflow: hidden` ocultaban el logo y los botones. Se cambió a `min-height` con desplazamiento y el footer dejó de ser absoluto.
3. **Menú móvil desbordado:** la barra horizontal no cabía en 390 px. Se agregó un menú hamburguesa accesible.
4. **Reporte de cuenta con desborde:** las tablas superaban el ancho móvil. Se añadió desplazamiento interno y `box-sizing` al navbar.
5. **Enlaces vacíos:** los “Leer más” con `href="#"` se eliminaron.
6. **Semilla sin cuentas:** la rama `api` había eliminado los clientes de la semilla. Se reconstruyó con cuentas demo, perfiles, favoritos, avance y membresías.
7. **Capturas de Cypress:** Electron agotaba el tiempo de captura; se ejecutó con Chrome y se mantuvieron las capturas reales.

## 9.6 Limitaciones de las pruebas

- No se probaron tabletas ni navegadores distintos de Chrome 158.
- La base de pruebas se reinstala con la semilla; las pruebas crean datos temporales que no forman parte de la entrega.
- Los videos son URLs externas: la reproducción real depende de Internet y de la disponibilidad de esos servicios.
- La prueba de pago usa tarjetas de prueba; no hay pasarela real.
- El navegador Electron de Cypress no se usa por el timeout de capturas; el README recomienda Chrome o Edge.

# 10. Limitaciones, conclusiones y referencias

## 10.1 Limitaciones

1. **Pago simulado:** no se conecta con una pasarela real ni cobra dinero; solo valida Luhn, CVV y vencimiento.
2. **Sin correo:** no hay verificación de correo ni recuperación de contraseña.
3. **Perfiles de streaming:** se crean y eliminan; no se edita un perfil existente (decisión de alcance).
4. **Administrador:** gestiona el catálogo; no administra cuentas ni membresías.
5. **Cobertura visual:** 1280×800 y 375×812; no se cubrieron tabletas ni otros navegadores.
6. **Datos de prueba:** la semilla se reinstala para dejar la demo limpia; las pruebas generan datos temporales.
7. **Video:** URLs externas de demostración; dependen de terceros.
8. **CORS y tokens:** la API está pensada para el mismo origen; no hay rate limiting ni tokens de API.

## 10.2 Conclusiones

- La aplicación permite completar el proceso principal de principio a fin: registro, membresía, perfil, catálogo, reproducción, avance y reportes.
- Los roles se verifican en el servidor; ocultar un menú no es la única barrera. El cliente recibe 403 en el panel y la API responde 401/403 según corresponda.
- La base de datos evolucionó a InnoDB con ocho claves foráneas, lo que hace explícita la integridad entre cuentas, perfiles, contenido, membresías y listas.
- La API propia cubre el CRUD del catálogo con validación, códigos coherentes, CSRF y ETag, y es consumida por una pantalla real.
- Los modelos UWE y la trazabilidad permiten explicar la relación entre requisitos, pantallas, componentes y pruebas.
- Las 29 pruebas automatizadas y las verificaciones XAMPP/Docker dan evidencia reproducible de la versión final.

## 10.3 Referencias

- Koch, N. *UML-Based Web Engineering (UWE)*. Material de modelado web.
- PHP Group. *PHP Manual: PDO, Sessions, Password Hashing*. https://www.php.net/manual/
- MariaDB Foundation. *MariaDB Documentation: InnoDB, Foreign Keys*. https://mariadb.com/kb/
- Cypress. *Cypress Documentation: cy.request, cy.session, screenshots*. https://docs.cypress.io/
- PlantUML. *PlantUML Language Reference*. https://plantuml.com/
- OWASP. *Cross-Site Request Forgery Prevention Cheat Sheet*. https://cheatsheetseries.owasp.org/
- MDN Web Docs. *HTML video, Fetch API, CSS Grid y Flexbox*. https://developer.mozilla.org/
- Documentación del proyecto: `README.md`, `docs/api.md`, `docs/trazabilidad.md`, `CU_Y_ACTORES.md`.

<div class="pagebreak"></div>

# Anexo A. Cuentas de demostración e instalación

| Rol | Correo | Contraseña |
|---|---|---|
| Visitante | — | — |
| Cliente | `carlos@gmail.com` | `123456` |
| Administrador | `admin@test.com` | `123456` |

**XAMPP:** copiar a `C:\xampp\htdocs\PF_INGWEB_CINEMAX_API`, iniciar Apache y MySQL, importar `database_mariadb.sql` y abrir `http://localhost/PF_INGWEB_CINEMAX_API/`.

**Docker:** `cp .env.example .env`, editar las claves, `docker compose up -d --build`, abrir `http://127.0.0.1:8080/`.

**Pruebas:** `npm install` y `CYPRESS_BASE_URL=http://localhost/PF_INGWEB_CINEMAX_API npx cypress run --browser chrome`.

# Anexo B. Estructura y evidencias

- Código y base: raíz del repositorio, `database_mariadb.sql`, `database/`.
- Documentación: `README.md`, `CU_Y_ACTORES.md`, `docs/`.
- UWE: `docs/uwe/` (4 `.puml` + 7 PNG).
- Diseño: `docs/diseno/` (mapa, recorridos y 16 prototipos).
- Pruebas: `docs/pruebas/` (casos, log, 15 capturas y 2 JSON).
- API: `docs/api.md`, `docs/openapi.yaml`, `docs/api.http`, Postman.
- Informe: `docs/informe/Informe_CinemaxPlus.pdf`.
- Sustentación: `docs/sustentacion/guion-15min.md`.
