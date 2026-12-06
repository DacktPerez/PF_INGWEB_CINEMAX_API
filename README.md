# CINEMAX Plus

Plataforma académica de streaming en PHP 8 y MariaDB. La rama `api` añade la API JSON versionada y una pantalla administrativa para mantener el catálogo.

Para recorrer el código, consulte la [guía de arquitectura de la API](api/README.md). Para preparar la entrega, consulte el [informe para agentes](informe.md).

## Ejecución aislada con Docker

Requiere Docker Compose. Cree `local-work/test.env` (no se versiona) con `DB_ROOT_PASSWORD`, `DB_PASSWORD` y `WEB_PORT=18951`; use secretos aleatorios. Arranque con:

```powershell
docker compose -p cinemax01qa --env-file local-work/test.env up -d --build
```

La base nueva carga `database_mariadb.sql` una sola vez al crear el volumen y luego limita la cuenta de aplicación mediante `database/zz-app-privileges.sql`. No vuelva a importar esa semilla sobre datos existentes. Para una instalación anterior, haga copia de seguridad y aplique una sola vez `database/migrations/0.1.sql`; la migración conserva cuentas e historial.

### Actualizar un volumen MariaDB existente

En un volumen previo, las variables `MARIADB_USER` y `MARIADB_PASSWORD` de Compose no crean ni cambian usuarios: MariaDB solo las aplica al inicializar un volumen vacío. Antes de actualizar, detenga el sitio y arranque únicamente la base:

```powershell
docker compose -p cinemax01qa --env-file local-work/test.env stop web
docker compose -p cinemax01qa --env-file local-work/test.env up -d db
docker compose -p cinemax01qa --env-file local-work/test.env exec db mariadb -uroot -p cinemax_plus
```

Introduzca la contraseña DBA que ya tiene guardada ese volumen. En el cliente MariaDB, cree o actualice la cuenta de aplicación con el mismo valor que `DB_PASSWORD` en `local-work/test.env` (reemplace el marcador; dentro de un literal SQL, duplique cada comilla simple):

```sql
CREATE USER IF NOT EXISTS 'cinemax'@'%' IDENTIFIED BY 'VALOR_DE_DB_PASSWORD';
ALTER USER 'cinemax'@'%' IDENTIFIED BY 'VALOR_DE_DB_PASSWORD';
REVOKE ALL PRIVILEGES, GRANT OPTION FROM 'cinemax'@'%';
GRANT SELECT, INSERT, UPDATE, DELETE ON cinemax_plus.* TO 'cinemax'@'%';
FLUSH PRIVILEGES;
```

En una base nueva, Compose ejecuta `database/zz-app-privileges.sql` después de importar la semilla para limitar `cinemax` a esos permisos CRUD. En un volumen existente, después de aprovisionar la cuenta, cierre el cliente y ejecute la migración 0.1 como DBA. `db-check` consulta las columnas que usa la API y rechaza años pendientes; web no se inicia ni publica el puerto si falta una tabla o columna, hay años nulos o falla PDO:

```powershell
docker compose -p cinemax01qa --env-file local-work/test.env cp database/migrations/0.1.sql db:/tmp/cinemax-migration-0.1.sql
docker compose -p cinemax01qa --env-file local-work/test.env exec db mariadb -uroot -p cinemax_plus -e "source /tmp/cinemax-migration-0.1.sql"
docker compose -p cinemax01qa --env-file local-work/test.env up -d --build
docker compose -p cinemax01qa --env-file local-work/test.env exec web php /var/www/html/config/check_api_schema.php
```

Abra la API después de que el chequeo termine con código 0 y muestre `API schema: OK`. El volumen existente conserva su contraseña DBA al cambiar `DB_ROOT_PASSWORD`.

Cree el primer administrador en la terminal del contenedor. El comando pide la contraseña por entrada estándar, nunca como argumento:

```powershell
docker compose -p cinemax01qa --env-file local-work/test.env exec web php config/crear_admin.php admin@ejemplo.test
```

La contraseña debe tener al menos 16 caracteres. Las cuentas creadas por el registro normal reciben rol `cliente`.

## API 0.1

Base local: `http://127.0.0.1:18951/api/v1/peliculas`. Consulte [docs/openapi.yaml](docs/openapi.yaml) para contratos y respuestas. La pantalla administrativa se abre en `/admin_peliculas.php` con una cuenta administradora.

Para una edición autenticada, conserve la cookie de sesión y envíe `X-Requested-With: XMLHttpRequest` y `X-CSRF-Token` (token de la sesión). `PUT` también requiere el `ETag` recibido mediante `If-Match`. `DELETE` es una baja lógica.

## Verificación HTTP

Con el contenedor activo, ejecute el smoke test público:

```powershell
pwsh -File .\tests\api-smoke.ps1 -BaseUrl http://127.0.0.1:18951
```

El smoke test requiere PowerShell 7 o posterior (`pwsh`).

El script comprueba listado, detalle, filtros, tipos JSON, errores de ruta/método y que SQL/archivos locales no se sirvan. Las operaciones administrativas requieren sesión y CSRF y se documentan en OpenAPI.

## Referencias de datos

La obra con ID 51 conserva el título `Toy Story`; su año corresponde a la película original (1995), verificado por IMDb `tt0114709`. La miniatura heredada apunta al tráiler de *Toy Story 5*. Se preserva esa URL existente por continuidad visual y porque el título almacenado es el dato canónico de esta versión.

Importe `docs/cinemax-api-01.postman_collection.json` en Postman para el ciclo administrativo; ejecute `tests/api-smoke.ps1` para validar las rutas públicas y los bloqueos de archivos locales.
