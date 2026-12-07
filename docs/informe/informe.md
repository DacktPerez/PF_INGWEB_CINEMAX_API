<div class="cover" id="sec-1">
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
<ul class="toc-list">
<li><a href="#sec-1"><span class="toc-label">1. Portada e integrantes</span><span class="toc-dots"></span><span class="toc-page">1</span></a></li>
<li><a href="#sec-2"><span class="toc-label">2. Problema, objetivos y alcance</span><span class="toc-dots"></span><span class="toc-page">3</span></a></li>
<li><a href="#sec-3"><span class="toc-label">3. Requisitos y casos de uso</span><span class="toc-dots"></span><span class="toc-page">5</span></a></li>
<li><a href="#sec-4"><span class="toc-label">4. Modelos UWE</span><span class="toc-dots"></span><span class="toc-page">7</span></a></li>
<li><a href="#sec-5"><span class="toc-label">5. Diseño de contenido, mapa del sitio y prototipos</span><span class="toc-dots"></span><span class="toc-page">12</span></a></li>
<li><a href="#sec-6"><span class="toc-label">6. Arquitectura de la aplicación y diseño de la base de datos</span><span class="toc-dots"></span><span class="toc-page">19</span></a></li>
<li><a href="#sec-7"><span class="toc-label">7. Documentación de la API</span><span class="toc-dots"></span><span class="toc-page">22</span></a></li>
<li><a href="#sec-8"><span class="toc-label">8. Tabla de trazabilidad</span><span class="toc-dots"></span><span class="toc-page">25</span></a></li>
<li><a href="#sec-9"><span class="toc-label">9. Pruebas y resultados</span><span class="toc-dots"></span><span class="toc-page">26</span></a></li>
<li><a href="#sec-10"><span class="toc-label">10. Limitaciones, conclusiones y referencias</span><span class="toc-dots"></span><span class="toc-page">32</span></a></li>
<li><a href="#sec-anexos"><span class="toc-label">Anexos: cuentas de demostración, instalación y evidencias</span><span class="toc-dots"></span><span class="toc-page">33</span></a></li>
</ul>
</div>

# 2. Problema, objetivos y alcance {#sec-2}

## 2.1 Contexto y problema

El consumo de cine y series suele repartirse entre distintas plataformas, con catálogos, perfiles y listas independientes. Para el usuario final resulta incómodo recordar qué título estaba viendo, en qué perfil y en qué minuto lo dejó; del lado administrativo, mantener un catálogo actualizado sin una herramienta dedicada facilita inconsistencias en los datos. En el marco de la asignatura, el proyecto busca integrar en una sola solución el análisis de requisitos, el modelado UWE, el diseño de interfaces, la persistencia relacional y una API propia.

**CinemaxPlus** aborda esta necesidad mediante una aplicación web que centraliza un catálogo de 35 títulos, perfiles independientes por cuenta, favoritos, lista "Ver más tarde", control de avance de reproducción, membresías y reportes. El administrador gestiona el catálogo desde un panel web conectado a la API JSON del proyecto. Para el plan Premium se implementó un flujo de pago simulado con validación de tarjeta mediante el algoritmo de Luhn.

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
- Pruebas funcionales de flujo, CRUD, validaciones, permisos, API y navegación móvil/escritorio.

**Excluido en esta versión**

- Pasarela de pago real y cobro de dinero.
- Verificación de correo y recuperación de contraseña.
- Edición de perfiles de streaming existentes (se crean y eliminan; la cuenta sí se actualiza).
- Gestión administrativa de cuentas y membresías.
- Recomendaciones, descargas offline reales, DRM o aplicaciones móviles nativas.

## 2.6 Metodología y tecnologías

Se aplicó un desarrollo incremental con modelado UWE antes de la implementación y ajuste de los modelos al final. La verificación combinó pruebas HTTP (`curl`, Postman, `docs/api.http` y `api-smoke.ps1`) y recorridos funcionales en navegador.

| Capa | Tecnología |
|---|---|
| Presentación | HTML5, CSS3, JavaScript, PHP 8.2 |
| Lógica y datos | PHP con PDO, DAOs en `modelo/`, bootstrap de sesión |
| Base de datos | MariaDB 10.4 (XAMPP) / MariaDB 10.11 (Docker), InnoDB |
| API | PHP JSON, controlador `api/index.php`, validador `api/validacion.php` |
| Pruebas | Google Chrome (escritorio y móvil), Postman, `curl`, `api-smoke.ps1` y capturas |
| Modelos | PlantUML 1.2025.10 (UWE) |
| Despliegue | XAMPP y Docker Compose |

# 3. Requisitos y casos de uso {#sec-3}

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
| CU-05 | Consulta de planes | Visitante, Cliente, Administrador | RF-05 |
| CU-06 | Contratación Premium y pago | Cliente, Pasarela | RF-06 |
| CU-07 | Exploración del catálogo | Cliente | RF-07 |
| CU-08 | Reproducción y avance | Cliente | RF-08 |
| CU-09 | Gestión de favoritos | Cliente | RF-09 |
| CU-10 | Gestión de “Ver más tarde” | Cliente | RF-09 |
| CU-11 | Reporte de avance | Cliente | RF-10 |
| CU-12 | Reporte de cuenta | Cliente | RF-10 |
| CU-13 | Administración del catálogo | Administrador | RF-11 |
| CU-14 | Consumo de la API JSON | Visitante, Cliente, Administrador | RF-12 |
| CU-15 | Control de acceso por rol (transversal) | Visitante, Cliente, Administrador | RF-13 |
| CU-16 | Consulta de información pública | Visitante, Cliente, Administrador | RF-05, RF-07 |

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

En esta versión se decidió **no incluir la edición de perfiles de streaming existentes**: los perfiles se crean y se eliminan según necesidad. Por el contrario, sí se implementó la actualización de los datos personales y credenciales de la cuenta principal (RF-03) en `perfil.php`. Esta decisión se refleja tanto en los casos de uso como en la sección de limitaciones.

# 4. Modelos UWE {#sec-4}

La metodología UWE (UML-based Web Engineering) organiza el diseño de una aplicación web en cuatro modelos complementarios: requisitos, contenido, navegación y presentación. Los diagramas se elaboraron con PlantUML y se revisaron al cierre del desarrollo para asegurar correspondencia con la implementación final; los archivos fuente `.puml` y sus imágenes se encuentran en `docs/uwe/`.

## 4.1 Modelo de requisitos

<img class="tall" src="../uwe/01-requisitos.png" alt="Modelo de requisitos UWE">

<p class="caption">Figura 4.1. Actores, casos de uso y relaciones de inclusión. La versión ampliada está en <code>docs/uwe/01-requisitos.png</code>.</p>

El modelo muestra los cuatro actores (Visitante, Cliente, Administrador y Pasarela simulada como actor secundario), los 16 casos de uso clasificados con estereotipos UWE (`<<navigation>>` y `<<process>>`) y agrupados en paquetes funcionales. `CU-15` (RF-13) se representa como salvaguarda transversal incluida por el área protegida de cliente, el panel administrativo y las operaciones restringidas de `CU-14`, mientras la herencia desde `Visitante` evita asociaciones redundantes.

## 4.2 Modelo de contenido

<img class="wide" src="../uwe/02-contenido.png" alt="Modelo de contenido UWE">

<p class="caption">Figura 4.2. Clases del dominio, composiciones, enumeraciones y restricciones de unicidad.</p>

Las siete clases del dominio (`Cliente`, `Perfil`, `Membresia`, `Contenido`, `Favorito`, `Progreso`, `VerDespues`) y las tres enumeraciones (`RolCuenta`, `TipoPlan`, `EstadoContenido`) corresponden directamente a las siete tablas InnoDB de `database_mariadb.sql` y sus ocho claves foráneas con `ON DELETE CASCADE`, modeladas como composiciones (`*--`). Las entidades puente explicitan la restricción `{unique: Perfil + Contenido}`, y la leyenda documenta el mapeo físico de `Perfil` sobre `usuarios`, la baja lógica con `version` en `Contenido` y la regla de una sola membresía Premium vigente.

## 4.3 Modelo de navegación

<img class="wide" src="../uwe/03-navegacion.png" alt="Modelo de navegación UWE">

<p class="caption">Figura 4.3. Nodos de navegación, primitivas de acceso UWE y transiciones por rol.</p>

El modelo organiza las pantallas en los paquetes Público, Suscripción, Cliente y Administración, empleando clases de navegación (`<<navigationClass>>`), primitivas de acceso UWE (`<<menu>>`, `<<index>>`, `<<query>>`) y nodos de proceso (`<<processClass>>` para `logout.php` y `/api/v1/peliculas`). La barra `Menú cliente` conecta bidireccionalmente Catálogo, Favoritos, Mi Avance y Mi Cuenta, y `Filtro de género <<query>>` alimenta a `Índice por género <<index>>`, garantizando que ninguna vista quede como callejón sin salida.

## 4.4 Modelo de presentación

<img class="wide" src="../uwe/04-presentacion-parte1.png" alt="Modelo de presentación UWE, parte 1">

<p class="caption">Figura 4.4a. Pantallas públicas: portada, equipo, registro y login.</p>

<img class="wide" src="../uwe/04-presentacion-parte2.png" alt="Modelo de presentación UWE, parte 2">

<p class="caption">Figura 4.4b. Suscripción, selección de perfiles y panel administrativo con su barra reutilizable.</p>

<img class="wide" src="../uwe/04-presentacion-parte3.png" alt="Modelo de presentación UWE, parte 3">

<p class="caption">Figura 4.4c. Catálogo, reproductor, reportes y datos de cuenta con composición de NavbarCliente.</p>

Siguiendo la metodología UWE, el modelo de presentación describe exclusivamente la **estructura y composición de interfaz** de cada vista `<<presentationPage>>` mediante estereotipos UI (`<<menu>>`, `<<form>>`, `<<input>>`, `<<select>>`, `<<button>>`, `<<anchor>>`, `<<list>>`, `<<table>>`, `<<video>>`, `<<image>>`, `<<text>>`, `<<query>>`) y composiciones (`*--`) hacia las barras reutilizables `NavbarCliente` y `NavbarAdmin`, separando las transiciones entre pantallas (Figura 4.3) y el servicio JSON (Figura 6.1). Tanto el diagrama integral (`04-presentacion.puml`) como sus tres vistas parciales (`04-presentacion-parte1/2/3.puml`) están versionados y sincronizados 1:1 en `docs/uwe/`.

## 4.5 Coherencia entre los modelos

- **Requisitos y casos de uso:** los 16 casos de uso cubren los 13 requisitos funcionales definidos para los tres roles del sistema y sus controles transversales de seguridad.
- **Contenido y base de datos:** las siete clases del dominio, sus tres enumeraciones, las restricciones de unicidad y las ocho composiciones coinciden con el esquema InnoDB de `database_mariadb.sql`.
- **Navegación y rutas:** cada nodo del modelo corresponde a una página `.php` o a un recurso de `/api/v1/peliculas`, con retorno y salida explícitos en todas las pantallas.
- **Presentación y pantallas reales:** cada `<<presentationPage>>` refleja los controles HTML implementados en los scripts PHP (formularios con CSRF, filtros, carruseles, tablas y barras compartidas) y sus capturas de referencia en `docs/diseno/prototipos/`.
- **Trazabilidad:** la tabla de la sección 8 enlaza cada requisito con sus casos de uso, rutas, componentes y pruebas.

# 5. Diseño de contenido, mapa del sitio y prototipos {#sec-5}

## 5.1 Mapa del sitio

<img class="wide" src="../diseno/01-mapa-del-sitio.png" alt="Mapa del sitio">

<p class="caption">Figura 5.1. Mapa del sitio: público, cliente, administrador y servicios de API.</p>

El mapa agrupa las rutas por rol, incluyendo las vistas compartidas (`membresia.php` y `contactanos.php`) y distinguiendo en la API el recurso de colección (`/api/v1/peliculas`) y el de detalle (`/api/v1/peliculas/{id}`). Las páginas públicas no requieren sesión; las del cliente pasan por el login y la selección de perfil; el administrador entra al panel; la API separa la lectura pública de la escritura administrativa.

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
<p class="caption">Figura 5.9. Panel administrativo conectado a la API: búsqueda, listado paginado, edición y baja lógica (captura funcional previa al ajuste de la barra verde unificada en la versión final de <code>admin_peliculas.php</code>).</p>

<img class="narrow" src="../diseno/prototipos/12-menu-movil.png" alt="Menú móvil">
<p class="caption">Figura 5.10. Menú móvil desplegable; la barra horizontal se reemplaza por un botón hamburguesa por debajo de 768 px.</p>

## 5.4 Contenido y adaptabilidad

- **Datos suficientes:** 35 títulos, 4 perfiles, 9 favoritos, 18 registros de avance, 4 membresías y 2 pendientes en la semilla.
- **Sin pantallas vacías:** las listas vacías tienen mensajes y un enlace de regreso; la portada tiene noticias y video; el catálogo tiene filas por género.
- **Sin enlaces sin destino:** se eliminaron los `href="#"` de la portada; todas las rutas existen.
- **Móvil:** el menú se convierte en hamburguesa; las tablas del reporte se desplazan dentro de su tarjeta; la portada no se recorta y no hay desborde horizontal a 375×812.
- **Escritorio:** barra horizontal, hero, carruseles y formularios centrados a 1280×800.

# 6. Arquitectura de la aplicación y diseño de la base de datos {#sec-6}

## 6.1 Arquitectura

<img class="wide" src="../arquitectura/01-arquitectura.png" alt="Arquitectura">

<p class="caption">Figura 6.1. Arquitectura física (nodos Cliente, Apache/PHP y MariaDB) y lógica (presentación, API JSON, bootstrap y capa DAO).</p>

La aplicación separa en tres nodos de ejecución y cinco componentes lógicos:

- **Cliente web y presentación:** páginas `.php` con hoja de estilos unificada (`css/estilos_cinemax.css`) y `js/nav.js`; el panel administrativo (`admin_peliculas.php`) importa `GENEROS` desde `api/validacion.php` y carga `api/admin.js` para consumir la API vía `fetch` con `X-CSRF-Token` e `If-Match`.
- **Configuración y sesión:** `config/bootstrap.php` inicia la sesión, carga helpers de escape (`esc`, `escJs`), centraliza la protección CSRF (`csrfToken`, `csrfField`, `verificarCsrf`) y las guardias `requerirLogin()` y `cuentaActual()` (apoyada en `ClienteDAO`).
- **Lógica y acceso a datos:** ocho DAOs en `modelo/` (`ClienteDAO`, `PerfilDAO`, `ContenidoDAO`, `FavoritoDAO`, `ProgresoDAO`, `MembresiaDAO`, `ReporteDAO`, `VerDespuesDAO`) y utilidades (`PasswordUtil`, `TarjetaUtil`), eliminando SQL directo de las vistas.
- **API JSON v1:** `api/index.php` resuelve ruta y método, verifica autenticación (`401`) y rol/CSRF (`403`) mediante `bootstrap.php`, valida con `api/validacion.php` y opera a través de `ContenidoDAO`.
- **Persistencia:** PDO con consultas preparadas y `ATTR_EMULATE_PREPARES = false`; MariaDB con tablas InnoDB y claves foráneas.
- **Despliegue:** XAMPP (Apache + MariaDB 10.4) o Docker (`php:8.2-apache` + `mariadb:10.11`).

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
| `tests/api-smoke.ps1` | Script de verificación rápida de endpoints de la API |
| `docs/` | UWE, diseño, pruebas, API e informe |

## 6.3 Diseño de la base de datos

El modelo completo de clases y relaciones está en la figura 4.2. El script `database_mariadb.sql` crea la base `cinemax_plus` con siete tablas InnoDB y ocho claves foráneas.

| Tabla | Filas demo | Clave primaria | Claves foráneas |
|---|---|---|---|
| `cliente` | 4 | `id` | Ninguna |
| `contenido` | 35 | `id_contenido` | Ninguna |
| `usuarios` | 4 | `perfil_key` | `cliente_id` referencia `cliente.id` |
| `membresias` | 4 | `id` | `cliente_id` referencia `cliente.id` |
| `favs` | 9 | `id_fav` | `usuario` referencia `usuarios.perfil_key`; `id_contenido` referencia `contenido.id_contenido` |
| `progreso` | 18 | `id_progreso` | `usuario` referencia `usuarios.perfil_key`; `id_contenido` referencia `contenido.id_contenido` |
| `ver_despues` | 2 | `id_ver_despues` | `usuario` referencia `usuarios.perfil_key`; `id_contenido` referencia `contenido.id_contenido` |

Decisiones de diseño:

- **InnoDB y claves foráneas:** integridad referencial y borrado en cascada de favoritos, avance y pendientes al eliminar un perfil.
- **Baja lógica de contenido:** `estado` (`activo`/`inactivo`) y `version` para ETag; conserva el historial.
- **Perfil de streaming separado de la cuenta:** `usuarios.perfil_key` es la clave del perfil; `cliente` guarda las credenciales y el rol.
- **Una membresía premium vigente:** la inserción condicional evita duplicados y conserva el historial de membresías.
- **Datos demo:** 35 títulos con año, duración, imagen y video; perfiles, favoritos, avance y membresías coherentes.

## 6.4 Seguridad

- Consultas preparadas con PDO en toda la aplicación y en la API, encapsuladas en la capa DAO (`modelo/*DAO.php`).
- Contraseñas protegidas con `password_hash` (**bcrypt**) en registros, cambios de clave y cuenta administradora de demostración, con migración transparente de cuentas previas SHA-256 + salt en el inicio de sesión.
- Protección CSRF (`csrfField()` / `verificarCsrf()`) tanto en los formularios y acciones AJAX autenticadas de la aplicación web (`perfil.php`, `usuarios.php`, `membresia.php`, `pago.php`, `repertorio.php`, `favoritos.php`, `reproductor.php`) como en las escrituras de la API (`X-CSRF-Token` + `X-Requested-With`).
- Autorización en el servidor: `requerirLogin()`, validación de propiedad de perfil mediante `PerfilDAO::perteneceACliente()`, verificación de rol `administrador` en base de datos y bloqueo de archivos sensibles en `.htaccess`.
- Sesión con `HttpOnly`, `SameSite=Lax`, modo estricto y regeneración de ID al iniciar sesión; la API verifica autenticación (`401`) antes de CSRF (`403`), usa `ETag`/`If-Match` y omite `video_url` en respuestas públicas.
- El archivo `.env` no se versiona; `.env.example` documenta las variables.

## 6.5 Despliegue y verificación

| Entorno | Verificación realizada |
|---|---|
| XAMPP | Instalación limpia en `htdocs/PF_INGWEB_CINEMAX_API`. Se validó la sintaxis de los 31 archivos PHP sin errores, el acceso público a la portada, el inicio de sesión de cliente y administrador, las consultas a la API y el bloqueo HTTP (403) de los archivos SQL y la carpeta `docs/`. |
| Docker | Despliegue mediante `docker compose up -d --build`. El contenedor de verificación `db-check` validó el esquema (`API schema: OK`) y se comprobó el funcionamiento de la portada, el panel administrativo y la carga inicial de 4 clientes, 35 títulos y 4 perfiles. |

El README documenta ambos caminos y las cuentas demo. El script de base elimina y recrea `cinemax_plus`; debe usarse en una instalación limpia.

# 7. Documentación de la API {#sec-7}

La documentación completa, con ejemplos de solicitud/respuesta y errores, está en `docs/api.md`. El contrato está en `docs/openapi.yaml`; las peticiones reproducibles en `docs/api.http` y en la colección Postman.

## 7.1 Base y formato

- **XAMPP:** `http://localhost/PF_INGWEB_CINEMAX_API/api/v1`
- **Docker:** `http://127.0.0.1:8080/api/v1`
- Formato JSON UTF-8; éxito `{"success": true, "data": ...}`; error `{"success": false, "error": {"code", "message", "details"}}`.

## 7.2 Autenticación y permisos

| Operación | Sesión | Rol | CSRF | ETag |
|---|---|---|---|---|
| GET colección activa | No | Público | No aplica | No aplica |
| GET colección inactiva/todos | Sí | Administrador | No aplica | No aplica |
| GET detalle activo | No | Público | No aplica | No aplica |
| GET detalle inactivo o con video/version | Sí | Administrador | No aplica | Se devuelve |
| POST | Sí | Administrador | Sí | No aplica |
| PUT | Sí | Administrador | Sí | `If-Match` |
| DELETE | Sí | Administrador | Sí | No aplica |

El token CSRF se genera en la sesión y se expone en `admin_peliculas.php` mediante `<meta name="csrf-token">`. Las operaciones de escritura requieren las cabeceras `X-Requested-With: XMLHttpRequest` y `X-CSRF-Token`.

## 7.3 Endpoints

| Método | Ruta | Propósito | Éxito | Errores principales |
|---|---|---|---|---|
| GET | `/peliculas` | Listar con filtros y paginación | 200 | 401, 403, 422 |
| GET | `/peliculas/{id}` | Consultar un título | 200 | 400, 404 |
| POST | `/peliculas` | Crear | 201 + Location + ETag | 400, 401, 403, 422 |
| PUT | `/peliculas/{id}` | Reemplazar | 200 + ETag | 400, 401, 403, 404, 412, 422 |
| DELETE | `/peliculas/{id}` | Desactivar | 204 | 400, 401, 403, 404 |
| Cualquiera | Ruta desconocida | Manejo de rutas inválidas | No aplica | 404 `ROUTE_NOT_FOUND` |
| No soportado | Método no permitido | Validación de método HTTP | No aplica | 405 + `Allow` |
| Interno | Error no controlado | Captura global de excepciones | No aplica | 500 `INTERNAL_ERROR` |

## 7.4 Parámetros y datos requeridos

### Parámetros de consulta (`GET /api/v1/peliculas`)

| Parámetro | Tipo | Valores permitidos | Por defecto |
|---|---|---|---|
| `genero` | string | Acción, Comedia, Terror, Drama, Ciencia Ficción, Animación, Aventura | Todos |
| `buscar` | string | Texto hasta 100 caracteres (búsqueda parcial en título) | Sin filtro |
| `orden` | string | `id`, `titulo`, `anio`, `duracion` | `id` |
| `direccion` | string | `asc`, `desc` | `asc` |
| `pagina` | integer | Mayor o igual a 1 | `1` |
| `limite` | integer | 1 a 100 | `20` |
| `estado` | string | `activo`, `inactivo` (admin), `todos` (admin) | `activo` |

### Cuerpo JSON (`POST` y `PUT`)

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

**1. Consultar colección (`GET /api/v1/peliculas?genero=Animación&limite=2`), respuesta `200 OK`:**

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

**2. Consultar por identificador (`GET /api/v1/peliculas/1`), respuesta `200 OK` (público sin `video_url`; el administrador recibe además `video_url`, `version` y cabecera `ETag`):**

```json
{
  "success": true,
  "data": {"id": 1, "titulo": "Mad Max: Fury Road", "genero": "Acción", "anio": 2015, "duracion": 120, "imagen_url": "https://img.youtube.com/vi/hEJnMQG9ev8/hqdefault.jpg", "estado": "activo"}
}
```

**3. Crear un título (`POST /api/v1/peliculas`, requiere sesión admin, `X-Requested-With: XMLHttpRequest` y `X-CSRF-Token`):**

```json
{
  "titulo": "Documentación API",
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
  "data": {"id": 61, "titulo": "Documentación API", "genero": "Drama", "anio": 2024, "duracion": 100, "imagen_url": "https://example.com/doc.jpg", "video_url": null, "estado": "activo", "version": 1}
}
```

**4. Actualizar un título (`PUT /api/v1/peliculas/61`, requiere sesión admin, CSRF y cabecera `If-Match: "1"`):**

```json
{
  "titulo": "Documentación API (edición)",
  "genero": "Drama",
  "anio": 2024,
  "duracion": 105,
  "imagen_url": "https://example.com/doc.jpg",
  "video_url": null,
  "estado": "activo"
}
```

Respuesta `200 OK` (cabecera `ETag: "2"`; si la versión cambió previamente devuelve `412 STALE_VERSION`):

```json
{
  "success": true,
  "data": {"id": 61, "titulo": "Documentación API (edición)", "genero": "Drama", "anio": 2024, "duracion": 105, "imagen_url": "https://example.com/doc.jpg", "video_url": null, "estado": "activo", "version": 2}
}
```

**5. Desactivar un título (`DELETE /api/v1/peliculas/61`, requiere sesión admin y CSRF):**

```http
DELETE /PF_INGWEB_CINEMAX_API/api/v1/peliculas/61 HTTP/1.1
X-Requested-With: XMLHttpRequest
X-CSRF-Token: <token_vigente>
```

Respuesta: `204 No Content` (cuerpo vacío; cambia `estado` a `inactivo` para conservar favoritos y avance, y es idempotente; se reactiva mediante `PUT` con `estado: "activo"`).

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

La vista `admin_peliculas.php` carga el cliente `api/admin.js`, el cual consume la API mediante `fetch` para listar, filtrar, crear, editar y desactivar títulos del catálogo. En cada operación envía la cookie de sesión y, para las escrituras, adjunta `X-Requested-With`, `X-CSRF-Token` y `If-Match` en el caso de `PUT`. De esta manera, el módulo administrativo opera directamente sobre la API propia del sistema.

# 8. Tabla de trazabilidad {#sec-8}

| RF | Caso(s) de uso | Pantalla / ruta | Componente | Prueba(s) |
|---|---|---|---|---|
| RF-01 | CU-01, CU-16 | `registro.php`, `login.php` | `registro.php`, `ClienteDAO`, `PasswordUtil` | CP-01, CP-03, CP-04, CP-05, CP-06 |
| RF-02 | CU-02 | `login.php`, `logout.php` | `bootstrap.php`, `ClienteDAO`, `login.php`, `logout.php` | CP-01, CP-12 |
| RF-03 | CU-03 | `perfil.php` | `perfil.php`, `ClienteDAO`, `PasswordUtil`, CSRF | CP-10, CP-26 |
| RF-04 | CU-04 | `usuarios.php` | `usuarios.php`, `PerfilDAO`, cascada InnoDB | CP-01, CP-09 |
| RF-05 | CU-05, CU-16 | `membresia.php` | `MembresiaDAO`, `membresia.php` | CP-01, CP-29 |
| RF-06 | CU-06 | `membresia.php`, `pago.php` | `MembresiaDAO`, `TarjetaUtil`, `pago.php` | CP-01, CP-07, CP-08 |
| RF-07 | CU-07, CU-16 | `repertorio.php` | `ContenidoDAO`, `PerfilDAO`, `repertorio.php`, CSS | CP-01, CP-21, CP-22, CP-24, CP-29 |
| RF-08 | CU-08 | `reproductor.php` | `ProgresoDAO`, `ContenidoDAO`, `PerfilDAO`, `reproductor.php` | CP-01 |
| RF-09 | CU-09, CU-10 | `repertorio.php`, `favoritos.php` | `FavoritoDAO`, `VerDespuesDAO`, `PerfilDAO`, AJAX + CSRF | CP-27, CP-28 |
| RF-10 | CU-11, CU-12 | `reporte_avance.php`, `reporte_cuenta.php` | `ReporteDAO`, `ProgresoDAO`, `PerfilDAO` | CP-01, CP-25, CP-26 |
| RF-11 | CU-13 | `admin_peliculas.php` | `api/index.php`, `api/admin.js`, `ContenidoDAO` | CP-02, CP-20 |
| RF-12 | CU-14 | `/api/v1/peliculas` | `api/index.php`, `api/validacion.php`, `ContenidoDAO` | CP-11, CP-14, CP-17, CP-18, CP-19, CP-20 |
| RF-13 | CU-15 | Guards, panel y API | `bootstrap.php`, `PerfilDAO`, `.htaccess`, `api/index.php` | CP-12, CP-13, CP-14, CP-15, CP-16 |

La tabla completa, junto con la relación detallada entre requisitos, casos de uso y actores, se encuentra en `docs/trazabilidad.md`, y el detalle de cada caso de prueba en `docs/pruebas/casos-de-prueba.md`.

# 9. Pruebas y resultados {#sec-9}

## 9.1 Estrategia y entorno

Para validar la aplicación se combinaron recorridos funcionales en **Google Chrome** (escritorio `1280×800` y vista móvil `375×812`) con pruebas de endpoints HTTP mediante Postman, `curl`, `docs/api.http` y el script `tests/api-smoke.ps1`. Se ejecutaron 29 casos de prueba sobre XAMPP con PHP 8.2.12 y MariaDB 10.4.32, cubriendo el flujo principal, el CRUD administrativo, las validaciones de formularios y API, el control de acceso y la adaptación móvil.

| Dato | Valor |
|---|---|
| Casos ejecutados | 29 |
| Aprobados | 29 |
| Fallidos | 0 |
| Entorno | Google Chrome, XAMPP (PHP 8.2.12, MariaDB 10.4.32) |
| Capturas | 15 (`docs/pruebas/capturas/`) |
| Evidencias JSON | `api-listado.json`, `api-crud.json` |
| Colecciones API | `docs/api.http`, Postman y `tests/api-smoke.ps1` |

## 9.2 Cobertura de pruebas por área

| Área evaluada | Casos |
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
| CP-01 | Registrar cuenta, iniciar sesión, elegir plan Regular, crear perfil, filtrar Acción, reproducir, guardar avance 60/120 y abrir reportes | Flujo completo persistido y avance visible en los reportes | Recorrido completado; `POST /reproductor.php` devolvió `{"ok":true}` y el avance se reflejó en el reporte | Aprobado | Captura 01-flujo |
| CP-02 | Iniciar sesión como admin, abrir panel, crear un título, editarlo, desactivarlo y reactivarlo | Título creado, editado, inactivo y reactivado con aviso de guardado | Título editado visible como `activo` con mensaje "Cambios guardados." | Aprobado | Captura 02-admin |
| CP-03 | Enviar `POST /registro.php` con nombre vacío, correo `invalido` y clave `123` | Rechazo con mensaje de datos inválidos | HTTP 200 con "Datos inválidos. Verifica todos los campos." | Aprobado | Verificación HTTP |
| CP-04 | Enviar `POST /registro.php` con correo existente `carlos@gmail.com` | Rechazo por correo duplicado | Mensaje "El correo ya está registrado." | Aprobado | Verificación HTTP |
| CP-05 | Enviar `POST /registro.php` con contraseñas distintas | Rechazo por confirmación | Mensaje "Las contraseñas no coinciden." | Aprobado | Verificación HTTP |
| CP-06 | Abrir registro vacío y pulsar "Crear cuenta" | Mensajes de campos obligatorios sin enviar | Tres mensajes visibles; formulario no enviado | Aprobado | Captura 03-registro |
| CP-07 | Elegir Premium y enviar tarjeta `4111 1111 1111 1112` sin validación JS | Rechazo por algoritmo de Luhn en servidor | "Número de tarjeta inválido. No supera la verificación del algoritmo de Luhn." | Aprobado | Captura 03-pago |
| CP-08 | Elegir Premium y enviar tarjeta válida con expiración `01/20` | Rechazo por tarjeta vencida | Mensaje "La tarjeta está vencida." | Aprobado | Verificación HTTP |
| CP-09 | Enviar `POST /usuarios.php` con nombre vacío y con 51 caracteres | Rechazo por longitud de nombre | "El nombre debe tener entre 1 y 50 caracteres." en ambos casos | Aprobado | Verificación HTTP |
| CP-10 | Iniciar sesión como `diego@cinemax.test` y enviar `POST /perfil.php` con el correo de Carlos | Rechazo por correo duplicado | "Ese correo ya está registrado por otra cuenta." | Aprobado | Verificación HTTP |
| CP-11 | Como admin, enviar `POST /api/v1/peliculas` con título vacío, género inválido y año 1800 | HTTP 422 con detalle por campo | HTTP 422 `VALIDATION_ERROR` con `details.titulo` | Aprobado | Postman / `api.http` |
| CP-12 | Sin sesión, visitar `/usuarios.php` y solicitar `/reporte_cuenta.php` | Redirección `302` a `login.php` | `302` hacia `login.php` y visita redirigida | Aprobado | Verificación HTTP |
| CP-13 | Con sesión de cliente, solicitar `/admin_peliculas.php` | HTTP 403 acceso restringido | HTTP 403 con "Acceso restringido." | Aprobado | Verificación HTTP |
| CP-14 | Sin sesión, consultar `GET ?estado=inactivo` y `POST /api/v1/peliculas`; como admin, `POST` sin CSRF | 401 `UNAUTHENTICATED` sin sesión y 403 `FORBIDDEN` sin CSRF | 401 `UNAUTHENTICATED` y 403 `FORBIDDEN` | Aprobado | Postman / `api.http` |
| CP-15 | Como cliente, abrir `/admin_peliculas.php` en el navegador | Pantalla de acceso restringido | Texto "Acceso restringido." visible | Aprobado | Captura 04-acceso |
| CP-16 | Solicitar por HTTP `.sql`, migración, OpenAPI y script CLI `check_api_schema.php` | 403 en archivos protegidos y 404 en el script CLI | 403, 403, 403 y 404 | Aprobado | `api-smoke.ps1` |
| CP-17 | Consultar `GET /api/v1/peliculas` | 200 JSON, colección activa sin `video_url` | 200, `success=true`, 35 títulos, sin `video_url` | Aprobado | JSON `api-listado` |
| CP-18 | Consultar `GET /api/v1/peliculas/1` y filtrar `?genero=Animación&limite=2` | Detalle del id 1 y filtro de 2 títulos de Animación | 200 con id 1 y 2 títulos de Animación | Aprobado | `api-smoke.ps1` |
| CP-19 | Probar id `999999`, `limite=101`, ruta inválida, `PATCH` y `estado=inactivo` sin sesión | 404, 422, 404, 405 con `Allow` y 401 | Todos los códigos y mensajes esperados | Aprobado | `api-smoke.ps1` |
| CP-20 | Como admin: crear (`POST`), leer `ETag`, actualizar sin/con `If-Match`, probar versión obsoleta, desactivar (`DELETE`) y consultar en público | 201, 200, 412, 200, 412, 204 y 404 público | Ciclo completo con ETag y baja lógica verificado | Aprobado | JSON `api-crud` |
| CP-21 | Abrir portada en escritorio a 1280×800 | Hero, botones y noticias visibles; sin `href="#"` | Correcto; ningún enlace `href="#"` | Aprobado | Captura 06-portada |
| CP-22 | Abrir portada en móvil a 375×812 | Sin desborde horizontal y botones visibles | `scrollWidth <= innerWidth` y botones visibles | Aprobado | Captura 06-portada-móvil |
| CP-23 | En catálogo móvil, abrir menú hamburguesa y entrar a "Mis Favoritos" | Menú desplegable visible y navegación correcta | Menú abierto y navegación a `favoritos.php` | Aprobado | Capturas 06-menu y favoritos |
| CP-24 | Abrir catálogo en escritorio a 1280×800 | Barra horizontal visible y hamburguesa oculta | Menú visible y `.nav-toggle` oculto | Aprobado | Captura 06-catálogo |
| CP-25 | Abrir reporte de cuenta en móvil a 375×812 | Sin desborde horizontal | `scrollWidth = 375`, tablas desplazables | Aprobado | Captura 06-cuenta |
| CP-26 | Registrar cuenta, cambiar nombre/correo/clave, cerrar sesión, ingresar con nuevos datos y revisar reporte | Datos actualizados e inicio de sesión con la nueva contraseña | "Datos actualizados correctamente." y nombre actualizado en el reporte | Aprobado | Captura 07-perfil |
| CP-27 | En catálogo, marcar favorito "John Wick 4", abrir Mis Favoritos y quitarlo | Título guardado en favoritos y retirado sin errores | Botón activo, título visible en favoritos y eliminado al quitar | Aprobado | Captura 08-favorito |
| CP-28 | En catálogo, marcar "Ver más tarde" en "John Wick 4", comprobar fila y quitarlo | Fila visible con tarjeta y oculta al quitarlo | Fila "Ver más tarde" actualizada por AJAX | Aprobado | Captura 08-ver-más-tarde |
| CP-29 | Sin sesión, visitar planes (`membresia.php`) y equipo (`contactanos.php`) | Planes y equipo visibles; contratar redirige al login | Planes visibles, botón redirige al login y equipo visible | Aprobado | Captura 09-planes |

## 9.4 Evidencias visuales

<img class="wide" src="../pruebas/capturas/01-flujo-principal/01-flujo-principal-reporte.png" alt="Flujo principal">
<p class="caption">Figura 9.1. Reporte de avance por perfil tras la reproducción (CP-01).</p>

<img class="wide" src="../pruebas/capturas/02-admin-crud/02-admin-catalogo.png" alt="Panel admin">
<p class="caption">Figura 9.2. Panel administrativo conectado a la API del catálogo (CP-02).</p>

<img class="wide" src="../pruebas/capturas/03-validaciones/03-pago-tarjeta-invalida.png" alt="Pago inválido">
<p class="caption">Figura 9.3. Rechazo de una tarjeta que no pasa Luhn (CP-07).</p>

<img class="narrow" src="../pruebas/capturas/06-movil-escritorio/06-menu-movil.png" alt="Menú móvil">
<p class="caption">Figura 9.4. Menú móvil abierto durante la prueba de navegación (CP-23).</p>

<img class="wide" src="../pruebas/capturas/07-perfil/07-perfil-actualizado.png" alt="Perfil actualizado">
<p class="caption">Figura 9.5. Reporte de cuenta con el nombre actualizado (CP-26).</p>

<img class="wide" src="../pruebas/capturas/04-permisos/04-acceso-denegado.png" alt="Acceso denegado">
<p class="caption">Figura 9.6. Bloqueo del panel administrativo para un cliente (CP-15).</p>

## 9.5 Correcciones derivadas de las pruebas

Durante la ejecución de las pruebas se detectaron y corrigieron los siguientes problemas:

1. **Membresías duplicadas:** el formulario de pago insertaba una fila nueva en cada envío. Se cambió a una inserción condicional validando si ya existe una membresía Premium vigente.
2. **Portada móvil recortada:** las reglas `height: 100vh` y `overflow: hidden` ocultaban parte del contenido en pantallas pequeñas. Se ajustó a `min-height` con desplazamiento vertical y pie de página en flujo normal.
3. **Menú móvil desbordado:** la barra horizontal superaba el ancho de 390 px, por lo que se añadió un menú desplegable accesible.
4. **Reporte de cuenta con desborde:** las tablas y correos largos excedían el ancho de las tarjetas. Se incorporó desplazamiento horizontal interno y ajuste de línea (`overflow-wrap: anywhere`).
5. **Enlaces sin destino:** se retiraron los enlaces "Leer más" con `href="#"` de la portada y se incorporó el acceso directo a la pantalla de planes.
6. **Datos iniciales incompletos:** al integrar el módulo de API se habían omitido las cuentas cliente en el script SQL; se reconstruyó la semilla completa con usuarios de prueba, perfiles, favoritos, avance y membresías.
7. **Orden de autenticación en la API:** se corrigió `api/index.php` para validar sesión (`401`) antes que CSRF (`403`) en solicitudes de escritura.

## 9.6 Alcance y consideraciones de las pruebas

- Las pruebas visuales abarcaron resoluciones de escritorio (1280×800) y móvil (375×812) en Google Chrome; no se evaluaron tabletas ni otros navegadores como Firefox o Safari.
- Los escenarios de prueba crean cuentas, perfiles y títulos temporales, por lo que se recomienda reimportar `database_mariadb.sql` antes de realizar una demostración limpia.
- La validación del flujo de pago emplea números de tarjeta de prueba (Luhn) y el reproductor utiliza enlaces externos de video para demostración.

# 10. Limitaciones, conclusiones y referencias {#sec-10}

## 10.1 Limitaciones del sistema

1. **Pago simulado:** el módulo Premium valida número de tarjeta (Luhn), CVV y vencimiento, pero no se conecta con una pasarela bancaria real ni procesa cobros.
2. **Sin envío de correos:** no cuenta con verificación de correo electrónico ni recuperación de contraseña vía SMTP.
3. **Edición de perfiles de streaming:** los perfiles pueden crearse y eliminarse, pero no editarse posteriormente; la edición sí está disponible para los datos de la cuenta principal.
4. **Alcance administrativo:** el panel de administración gestiona el catálogo de películas y series; la administración de cuentas y membresías queda planteada para una iteración futura.
5. **Alojamiento multimedia:** los videos corresponden a URLs externas de demostración, por lo que su reproducción depende de la conectividad y disponibilidad de terceros.
6. **Seguridad de API en origen único:** la API está diseñada para consumo desde el mismo origen mediante sesión y token CSRF; no implementa CORS, limitación de tasa ni autenticación por tokens independientes.

## 10.2 Conclusiones

- CinemaxPlus permite recorrer de principio a fin el flujo completo de una plataforma de streaming académica: registro, selección de membresía, administración de perfiles, consulta del catálogo, reproducción con guardado de avance y reportes por perfil.
- El control de acceso se aplica directamente en el servidor antes de renderizar páginas o atender solicitudes de la API, garantizando respuestas 302, 401 y 403 según el rol y estado de sesión.
- La base de datos relacional sobre InnoDB con ocho claves foráneas asegura integridad referencial y limpieza en cascada al eliminar perfiles, mientras que la baja lógica del catálogo preserva el historial de visualización.
- La API JSON propia cubre las operaciones CRUD sobre la entidad principal con validaciones estrictas, manejo de concurrencia optimista mediante `ETag`/`If-Match` y consumo directo desde el panel administrativo.
- Los modelos UWE junto con la matriz de trazabilidad y los 29 casos de prueba documentados respaldan la coherencia entre el diseño planteado, el código implementado y el despliegue reproducible en XAMPP y Docker.

## 10.3 Referencias

- Koch, N., Knapp, A., Zhang, G., & Baumeister, H. (2008). *UML-Based Web Engineering: An Approach Based on Standards*. En Rossi, G., Pastor, O., Schwabe, D., & Olsina, L. (Eds.), *Web Engineering: Modelling and Implementing Web Applications* (pp. 157-191). Springer.
- PHP Group. *PHP Manual: PDO, Sessions y Password Hashing*. https://www.php.net/manual/
- MariaDB Foundation. *MariaDB Knowledge Base: InnoDB y Foreign Keys*. https://mariadb.com/kb/
- OWASP Foundation. *Cross-Site Request Forgery Prevention Cheat Sheet*. https://cheatsheetseries.owasp.org/
- MDN Web Docs. *HTML Video Element, Fetch API, CSS Grid y Flexbox*. https://developer.mozilla.org/
- OpenAPI Initiative. *OpenAPI Specification 3.0.3*. https://spec.openapis.org/oas/v3.0.3
- PlantUML. *PlantUML Language Reference Guide*. https://plantuml.com/

# Anexos {#sec-anexos}

## Anexo A. Cuentas de demostración e instalación

| Rol | Correo | Contraseña |
|---|---|---|
| Visitante | No requiere | No requiere |
| Cliente | `carlos@gmail.com` | `123456` |
| Administrador | `admin@test.com` | `123456` |

**XAMPP:** copiar la carpeta del proyecto en `C:\xampp\htdocs\PF_INGWEB_CINEMAX_API`, iniciar Apache y MySQL, importar `database_mariadb.sql` y abrir `http://localhost/PF_INGWEB_CINEMAX_API/`.

**Docker:** copiar `.env.example` como `.env`, ajustar las contraseñas, ejecutar `docker compose up -d --build` y abrir `http://127.0.0.1:8080/`.

**Verificación rápida de la API:**

```powershell
# PowerShell 7 (smoke test)
pwsh tests/api-smoke.ps1 -BaseUrl http://localhost/PF_INGWEB_CINEMAX_API
```

También se pueden importar las peticiones reproducibles en Postman (`docs/cinemax-api-01.postman_collection.json`) o ejecutar `docs/api.http` desde VS Code.

## Anexo B. Estructura y evidencias del repositorio

- Código fuente y base de datos: raíz del repositorio, `modelo/` (8 DAOs + utilidades), `database_mariadb.sql` y carpeta `database/`.
- Documentación de análisis y diseño: `README.md`, `CU_Y_ACTORES.md` y `docs/trazabilidad.md`.
- Modelos UWE: `docs/uwe/` (7 archivos `.puml` y 7 diagramas PNG sincronizados 1:1).
- Diseño e interfaces: `docs/diseno/` (mapa del sitio, recorridos por rol y 16 capturas de pantallas).
- Pruebas y evidencias: `docs/pruebas/` (29 casos documentados, 15 capturas y 2 respuestas JSON) y `tests/api-smoke.ps1`.
- Documentación y colecciones de la API: `docs/api.md`, `docs/openapi.yaml`, `docs/api.http` y colección Postman.
- Informe final: entregado como archivo independiente `Informe_CinemaxPlus.pdf`.
