# CINEMAX API 0.1.0 · Informe para agentes

**Corte del 5 de diciembre de 2026.** Revisión del árbol local de la rama `api`, sobre `c1550ed`, con cambios de implementación sin commit. No se detectó un P0 en el arranque limpio, las cinco operaciones HTTP ni la protección de las escrituras probadas. Esta evidencia corresponde a la copia local.

## Prioridades de entrega

| Prioridad | Pendiente | Cómo cerrarlo |
|---|---|---|
| P1 | Compose depende de dos archivos que al auditar estaban sin seguimiento. Si se publica solo el diff de archivos ya versionados, el arranque puede fallar. | Incluir [el control de esquema](config/check_api_schema.php) y [los permisos SQL](database/zz-app-privileges.sql) en el mismo cambio que [Compose](docker-compose.yml). Verificar ambos con `git ls-files` en el candidato de entrega y arrancarlo desde una copia limpia. |
| P2 | El comprobador de esquema se ejecuta también desde el navegador. Un GET anónimo a `/config/check_api_schema.php` devolvió 200 y lanzó las consultas de arranque. | Limitar el script a CLI, como el de creación de administrador. Verificar que Compose sigue arrancando y que el acceso HTTP devuelve 403 o 404. |
| P2 | Falta evidencia del recorrido visual del usuario. | En dos sesiones, abrir un título con avance, desactivarlo desde administración, comprobar que queda oculto y que el guardado tardío se rechaza. Reactivarlo y verificar el avance original. Registrar navegador, pasos y resultados. |
| P2 | El contrato describe el 401 de escritura y el ETag del detalle. El PUT exitoso menciona su ETag en texto y los errores globales 405 y 500 carecen de una referencia común en OpenAPI. | Declarar la cabecera de PUT y documentar los errores globales, incluido `Allow` en 405. Validar el contrato contra una respuesta real. |

## Evidencia de esta copia

| Comprobación en Docker aislado | Resultado observado |
|---|---|
| [Smoke oficial](tests/api-smoke.ps1) y [colección Postman](docs/cinemax-api-01.postman_collection.json) | El cliente PowerShell 7.6.9 completó las 17 comprobaciones del smoke. Newman ejecutó 8 solicitudes y 10 aserciones administrativas, con cero fallos. |
| Instalar la semilla y consultar con la cuenta de la aplicación | `API schema: OK`, 35 títulos, 20 en la primera página. MariaDB concedió SELECT, INSERT, UPDATE y DELETE sobre `cinemax_plus`. |
| Autenticar un administrador nuevo y ejecutar el ciclo HTTP | Alta 201 con Location, lectura de ETag, PUT 200, PUT sin estado 422 y versión obsoleta 412. Dos bajas dieron 204 sin cuerpo. Tras la baja, el detalle público dio 404 y volvió a 200 tras reactivarlo. |
| Acceso y errores | Listado restringido anónimo 401, escritura sin CSRF 403, método no permitido 405 con Allow. SQL, archivo de entorno y contrato bajo `docs/` devolvieron 403 por HTTP. |
| Introducir un año nulo en la base de prueba | El control de esquema salió con código 1. Tras aplicar la migración dos veces, volvió a salir con código 0. |
| Actualizar el esquema del commit anterior a la API (`3a397bc`) | Se conservaron los 35 IDs y títulos, un favorito, un pendiente y el avance sintético de 35/120 tras dos ejecuciones. Se restauró el respaldo en otra base y se comprobó el avance recuperado. |

## Flujo de trabajo para el siguiente agente

1. Registrar rama, SHA y estado con `git status --short --branch --untracked-files=all`. Revisar archivos nuevos además del diff. Contrastar implementación con el [contrato](docs/openapi.yaml) y el [plan](docs/superpowers/plans/2026-12-05-api-peliculas.md).
2. Usar Xunlie antes de editar código o documentación mantenida. Delimitar archivos y criterios comprobables. Si se delega, entregar solo la tarea acotada y revisar el diff y sus pruebas al recibirla.
3. Ejecutar las pruebas en un proyecto Compose y volumen de QA propios. Mantener el mismo nombre de proyecto y archivo de entorno en todos los comandos de esa ejecución. Usar cuentas sintéticas y variables locales. Excluir de Git contraseñas, cookies, tokens y `local-work/`.
4. Para cada cambio en rutas, campos, permisos o códigos HTTP, revisar en conjunto el controlador, OpenAPI, la colección de Postman y la pantalla consumidora. Para cambios en datos, comprobar por separado instalación nueva y migración. El [README principal](README.md) contiene los comandos.
5. En la entrega registrar SHA exacto, entorno, rol, pasos, esperado y obtenido; adjuntar evidencia sin secretos. Identificar qué se comprobó por HTTP, en navegador y con cada herramienta oficial. Repetir las pruebas afectadas después del último cambio y señalar lo que quede pendiente.
