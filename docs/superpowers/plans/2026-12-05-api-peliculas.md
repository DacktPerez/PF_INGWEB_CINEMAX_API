# CINEMAX · Plan de la rama api

Base revisada: `3a397bc`. Las casillas indican trabajo pendiente.

## 1. Consistencia del sistema antes de la API

| Tarea | Criterio de cierre |
|---|---|
| [ ] Conservar el registro directo de `registro.php`. En `login.php`, comprobar `verificado` tras validar la contraseña y renovar la sesión antes de asignar `clienteId`. Configurar la cookie en `config/bootstrap.php`. | Cuenta verificada entra y cambia su ID de sesión. Cuenta deshabilitada queda sin acceso. El cliente conserva su recorrido de membresía y perfiles. |
| [ ] Sanear las credenciales de demostración antes de habilitar al primer administrador. Añadir `cliente.rol` con valor inicial `cliente` y asignar el administrador explícitamente. | El registro común siempre crea un cliente. Ninguna cuenta obtiene privilegios por su correo o nombre. |
| [ ] Migrar `contenido` con `estado` activo por defecto y `anio` inicialmente nullable. Identificar cada obra por ID y versión antes de completar el año. | En la semilla se conservan los 35 IDs y los siete géneros. Aplicar NOT NULL cuando todos los años estén verificados. Probar restauración en una copia, dado que las tablas son MyISAM. |
| [ ] Aplicar disponibilidad en ContenidoDAO, FavoritoDAO, VerDespuesDAO, ProgresoDAO y ReporteDAO, y al guardar avance desde `reproductor.php`. | Al desactivar un título desaparece del catálogo, listas y reporte. Una pestaña abierta deja de guardar avance. Al reactivarlo reaparecen sus asociaciones y progreso. |

## 2. Arquitectura y decisiones de la API

- [ ] **Entrada.** Un controlador frontal en `api/index.php` resuelve colección y detalle bajo `/api/v1/peliculas`. Reutiliza `ConexionDB` y la sesión existente. El router distingue ruta desconocida de método no permitido y funciona bajo raíz o subdirectorio.
- [ ] **Permisos.** GET público devuelve metadatos activos. Un administrador verificado puede consultar inactivos y escribir. La guardia consulta rol y verificación en cada petición. Para escrituras, exigir token CSRF de sesión y la cabecera prevista en el informe. Propuesta para D-04: reservar `video_url` para gestión y reproducción autenticada.
- [ ] **Operaciones.** GET colección y detalle, POST alta, PUT reemplazo completo y DELETE baja lógica idempotente. Reactivar por PUT. En PUT, omitir el video opcional lo deja en NULL. Mantener `/peliculas` como colección mixta mientras el contrato admita series.
- [ ] **Capas.** La guardia autoriza, el controlador coordina, el validador comprueba tipos y reglas, el repositorio usa PDO y la capa de respuesta serializa JSON. Mapear `id_contenido` a `id` y `duracion_min` a `duracion`. Usar lista cerrada para género y columnas de orden. Aplicar los mismos filtros al listado y al conteo.
- [ ] **Consumo.** `admin_peliculas.php` verifica el rol en servidor y usa fetch para listar, crear, editar, desactivar y reactivar. Documentar esos mismos recorridos en OpenAPI y en una colección reproducible.

## 3. Verificables de implementación

| Caso | Resultado esperado |
|---|---|
| GET anónimo, detalle inactivo, listado restringido | Activos 200. Inactivo por ID 404. Listado restringido sin sesión 401 y con cliente 403. |
| Escritura con CSRF ausente, cliente o rol revocado | 403 y datos intactos. Con CSRF válido y sesión sin titular vigente, 401. |
| Alta, edición idéntica, baja dos veces y reactivación | 201 con Location, 200, dos respuestas 204 sin cuerpo y 200. ID inexistente devuelve 404. |
| JSON ilegible, ID inválido, campo obligatorio ausente o género incorrecto | 400 para cuerpo ininterpretable o ID inválido. 422 por campo para valores fuera de contrato. |
| Búsqueda, orden y paginación | Orden estable, totales coherentes y 200 con lista vacía cuando el filtro o la página no arrojen filas. |
| Ruta desconocida, método no admitido y fallo interno | 404, 405 con Allow y 500 JSON sin trazas ni SQL. |
| Pantalla administrativa y sesión de cliente simultáneas | El administrador completa el ciclo y el cliente observa los cambios de disponibilidad sin perder historial. |

**Delegación.** Codex principal decide, edita y valida cada etapa. Qwen local puede proponer casos de prueba acotados con datos sintéticos, uno por vez. Codex verifica cada propuesta contra el contrato.

### Estados implícitos detectados en la revisión estática

Las conductas de la última columna son criterios propuestos para la implementación.

| Estado | Evidencia o ambigüedad | Regla y prueba |
|---|---|---|
| Cuenta actual con perfil de una sesión anterior | `login.php:40` asigna clienteId y conserva las claves de perfil. `reproductor.php:7` toma perfilKey de la sesión. | Al cambiar de cuenta, limpiar el perfil seleccionado. Antes de guardar, comprobar que el perfil existe y pertenece al titular actual. Probar cambio de cuenta en el mismo navegador y eliminación del perfil desde otra sesión. |
| Sesión existente con titular eliminado, sin verificar o degradado a cliente | El bootstrap valida la presencia de clienteId. El esquema actual solo modela verificado; el plan usa «deshabilitada» para verificado=0. | Usar «sin verificar» como término. En lectura pública, los tres casos reciben solo metadatos activos. En operación restringida, superada la comprobación CSRF si corresponde, titular eliminado da 401; sin verificar o degradado, 403. Fallo al consultar la BD da 500. |
| Token de formulario caducado | El plan comprueba CSRF antes de autenticar. Una pestaña con sesión expirada pierde también su token. | Con ese token, esperar 403 en escritura. Para saber si debe ofrecer login, la pantalla puede consultar el listado restringido sin CSRF: 401 indica pérdida de sesión, 403 falta de permiso. Verificar que el intento no modifica datos. |
| Título activo sin video | video_url admite NULL; ContenidoDAO lo convierte en cadena vacía. El reproductor retira el título de «ver después» antes de presentar el video. | Mantener el título visible como ficha. Si falta video, mostrar «Video no disponible», conservar el pendiente y omitir guardado de avance. Probar un PUT que borre el enlace. |
| Guardado de avance fallido con respuesta de éxito | `ProgresoDAO::guardar()` captura la excepción y devuelve void; `reproductor.php:30` responde ok tras la llamada. | Propagar el fallo hasta el manejador o devolver un resultado explícito. Probar una escritura fallida en una BD de prueba y comprobar respuesta de error y avance previo intacto. |
| Título desactivado con un formulario de edición antiguo | PUT completo incluye estado. Una edición abierta antes de la baja puede reenviar activo y reactivar el título sin intención. | Decisión pendiente del contrato. Se propone versión del registro y precondición al guardar; una versión obsoleta devuelve 412 y obliga a recargar. Probar dos sesiones de administración. |
| Catálogo parcialmente migrado | La migración admite anio=NULL y la validación final exige un entero. | Abrir la API tras verificar versión de esquema y cero años pendientes. Probar semilla incompleta: el control previo al despliegue debe fallar identificando los IDs pendientes. |

## Registro de ejecución — 5 de diciembre de 2026

Las casillas anteriores describen el cierre de cada criterio integral; quedan sin marcar si alguna parte del criterio sigue pendiente. Estado de esta continuación:

| Área | Estado | Evidencia / pendiente |
|---|---|---|
| Instalación nueva | Verificada | MariaDB inició saludable. Importación limpia de prueba: 0 clientes, 35 títulos, 35 IDs distintos, cero años nulos y cero administradores predeterminados. |
| Migración existente | Verificada | Se cargó el esquema del commit base en una base desechable y se ejecutó dos veces `database/migrations/0.1.sql`. Después de repetir: 4 clientes, 4 perfiles, 18 avances, 35 títulos, 35 IDs y cero años pendientes; los cuatro usuarios conservaron rol `cliente`. |
| API pública | Verificada | `tests/api-smoke.ps1`: 17 aserciones sobre colección/detalle, proyección pública, filtros, tipos JSON, 401/404/405/422, `Allow` y bloqueo web de SQL, migración, `local-work` y documentación. |
| Escrituras y permisos | Verificada en flujo HTTP | Visitante/admin: 201 con `Location`, PUT 200/ETag, título inactivo oculto al público (404), token ausente 403, dos sesiones y versión obsoleta 412, reactivación 200 con `video_url` nulo y DELETE repetido 204 vacío. Un administrador degradado en la base recibió 403 en la sesión existente. También se comprobó 400 para JSON/ID inválidos. |
| Pantalla administrativa | Verificada en navegador | Login de administrador, carga del catálogo y alta de título mostraron “Cambios guardados”; consola sin errores durante ese recorrido. |
| Disponibilidad en DAO | Verificada por código y consulta | `FavoritoDAO` y `VerDespuesDAO` ya insertan con `INSERT … SELECT` condicionado a estado activo; sobre un título inactivo ambos devolvieron falso y dejaron cero asociaciones. El avance usa la misma condición de disponibilidad. |
| Documentación y contratos | Verificada parcialmente | README actualizado; OpenAPI pasa `@redocly/cli lint` con una advertencia de licencia no declarada; JSON de Postman válido e incluye reactivación. No se ejecutó la colección desde Postman. Decisión del ID 51 documentada. |
| Pendiente | No verificado | No se forzó una caída SQL para observar el 500 y comprobar avance previo intacto; tampoco se ejercitó el ciclo de favorito, “ver después” y progreso desde perfiles reales ni toda la suite Cypress. |

El proyecto sigue en la rama local `api` y sin commit. El entorno Compose `cinemax01qa` usa exclusivamente el puerto local 18951 y los archivos ignorados bajo `local-work/`.
