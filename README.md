# CinemaxPlus

Plataforma académica de streaming (estilo Netflix) desarrollada con **PHP 8 + Apache + MariaDB/MySQL (PDO)**. Incluye catálogo, perfiles, favoritos, progreso de reproducción, membresías y una **API JSON versionada** con panel de administración.

Proyecto semestral de **Ingeniería Web (UTP-FISC)**.

## Funcionalidades

- Registro, inicio y cierre de sesión con contraseñas hasheadas en **bcrypt** (`password_hash`) y migración automática de cuentas previas SHA-256 + salt.
- Protección CSRF en todos los formularios autenticados de la aplicación web y en las escrituras de la API.
- Actualización de los datos de la cuenta (nombre, correo y contraseña).
- Membresías Regular (gratis) y Premium (pago simulado con validación de tarjeta por algoritmo de Luhn).
- Perfiles por cuenta; favoritos, "Ver más tarde" y avance de reproducción **por perfil**.
- Catálogo de 35 títulos con filtro por género, reproductor HTML5 y reanudación del avance.
- Reportes de avance y de cuenta.
- Rol **administrador** con panel para crear, editar, desactivar y reactivar títulos mediante la API.
- **API JSON** `GET/POST/PUT/DELETE` sobre `contenido`, con paginación, filtros, validación, ETag y CSRF.

## Requisitos

- PHP 8.1 o superior con extensión `pdo_mysql` (XAMPP 8.2 es suficiente).
- MySQL 8 o MariaDB 10.4+.
- Docker Desktop + Docker Compose (opcional, para la ejecución containerizada).
- Node.js 20+ (solo para las pruebas Cypress).

## Cuentas de demostración

| Rol | Correo | Contraseña | Acceso |
|---|---|---|---|
| Visitante | — | — | Portada, planes y equipo |
| Cliente | `carlos@gmail.com` | `123456` | Catálogo, perfiles, favoritos, reportes |
| Administrador | `admin@test.com` | `123456` | Panel `/admin_peliculas.php` y API |

> Cambia estas contraseñas en un entorno real. Las cuentas viven en `database_mariadb.sql` con hash y salt.

## Instalación con XAMPP (recomendada)

1. Copia la carpeta del proyecto a `C:\xampp\htdocs\PF_INGWEB_CINEMAX_API`.
2. Inicia **Apache** y **MySQL** desde el Panel de Control de XAMPP.
3. Importa la base de datos:
   - phpMyAdmin → *Importar* → `database_mariadb.sql`, o
   - terminal: `C:\xampp\mysql\bin\mysql.exe -u root < database_mariadb.sql`.
4. Abre `http://localhost/PF_INGWEB_CINEMAX_API/` e inicia sesión con una cuenta demo.

El script **elimina y recrea** la base `cinemax_plus` (`DROP DATABASE IF EXISTS`) y carga 35 títulos, 4 perfiles, favoritos, avance y membresías de demostración. Úsalo solo en una instalación limpia.

La conexión usa por defecto `localhost:3306`, base `cinemax_plus`, usuario `root` sin contraseña. Se puede cambiar con las variables de entorno `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASS`.

## Instalación con Docker

Requiere Docker Desktop en ejecución.

```bash
cp .env.example .env
# edita .env y cambia DB_ROOT_PASSWORD y DB_PASSWORD
docker compose up -d --build
```

Abre `http://127.0.0.1:8080/`. El servicio `db` importa `database_mariadb.sql` al crear el volumen y luego aplica `database/zz-app-privileges.sql` para que la cuenta de la aplicación (`cinemax`) solo tenga `SELECT, INSERT, UPDATE, DELETE`. El servicio `db-check` valida el esquema antes de publicar la web.

Para reiniciar la base desde cero (borra los datos del volumen):

```bash
docker compose down -v
docker compose up -d --build
```

Para una base creada con una versión anterior, haz copia de seguridad y aplica una sola vez `database/migrations/0.1.sql` como DBA; conserva cuentas e historial. El detalle está en `docs/api.md`.

## API

Base local con XAMPP: `http://localhost/PF_INGWEB_CINEMAX_API/api/v1/peliculas`.

- Contrato: [`docs/openapi.yaml`](docs/openapi.yaml).
- Documentación por endpoint con ejemplos: [`docs/api.md`](docs/api.md).
- Colección Postman: `docs/cinemax-api-01.postman_collection.json`.
- Peticiones reproducibles: `docs/api.http`.

Las escrituras (`POST`, `PUT`, `DELETE`) requieren sesión de administrador, `X-Requested-With: XMLHttpRequest` y `X-CSRF-Token`. `PUT` además exige `If-Match` con el `ETag` vigente. `DELETE` es una **baja lógica** (`estado = 'inactivo'`), por lo que conserva el historial de los perfiles.

La pantalla `admin_peliculas.php` consume la API con `fetch` y es la evidencia de integración.

## Estructura

```
api/                 Controlador de la API, validador y cliente JS del panel
config/              Bootstrap, guardias de sesión, scripts CLI
modelo/              DAOs y utilidades (PDO, PasswordUtil, TarjetaUtil)
css/                 Estilos globales
img/                 Avatares y fotos del equipo
docs/                OpenAPI, documentación de API, UWE, pruebas y diseño
cypress/             Specs y fixtures de las pruebas E2E
database/            Migración 0.1 y permisos de la cuenta de aplicación
*.php                Páginas de la aplicación
database_mariadb.sql Esquema + datos de demostración (InnoDB, claves foráneas)
```

## Documentación del proyecto

- **Actores y casos de uso:** `CU_Y_ACTORES.md`.
- **Requisitos y trazabilidad:** `docs/trazabilidad.md`.
- **Modelos UWE:** `docs/uwe/` (fuente `.puml` y PNG).
- **Mapa del sitio, recorridos y prototipos:** `docs/diseno/`.
- **Casos de prueba y evidencias:** `docs/pruebas/`.
- **API:** `docs/api.md`, `docs/openapi.yaml`, `docs/api.http` y la colección Postman.

## Pruebas

### Cypress (navegador y API)

En **Windows (PowerShell)**:

```powershell
npm install
$env:CYPRESS_BASE_URL="http://localhost/PF_INGWEB_CINEMAX_API"
npx cypress run --browser chrome
```

En **Linux / macOS / Git Bash**:

```bash
npm install
CYPRESS_BASE_URL=http://localhost/PF_INGWEB_CINEMAX_API npx cypress run --browser chrome
```

Los casos, resultados y capturas están en `docs/pruebas/`. También se puede abrir el runner con `npx cypress open`. Se recomienda Chrome o Edge: el navegador Electron que trae Cypress está deprecado y las capturas de pantalla pueden agotar el tiempo de espera.

### Smoke de la API

`tests/api-smoke.ps1` requiere PowerShell 7 (`pwsh`). También puedes usar `docs/api.http` desde VS Code (extensión REST Client) o los ejemplos `curl` de `docs/api.md`.

## Seguridad

- Consultas parametrizadas con PDO en toda la aplicación, organizadas mediante DAOs (`ClienteDAO`, `PerfilDAO`, `ContenidoDAO`, `MembresiaDAO`, `FavoritoDAO`, `VerDespuesDAO`, `ProgresoDAO`, `ReporteDAO`).
- Contraseñas protegidas con `password_hash` (bcrypt) y verificación de sesión + propiedad de perfil en el servidor (`requerirLogin()`, `cuentaActual()`, `PerfilDAO::perteneceACliente()`).
- Protección CSRF (`csrfField()` / `verificarCsrf()`) en formularios/AJAX autenticados y en escrituras de la API; la API valida autenticación (`401`) antes de CSRF (`403`), usa `ETag`/`If-Match` y omite `video_url` en respuestas públicas.
- `.htaccess` bloquea `.sql`, `.env`, `.yaml`, `docs/`, `database/`, `tests/`, `cypress/` y `.git`.
- El archivo `.env` no se versiona; usa `.env.example` como plantilla.

## Limitaciones conocidas

- El pago es simulado: no se conecta con una pasarela real ni cobra dinero.
- No se envían correos de verificación ni de recuperación de contraseña.
- Los videos son URLs externas de demostración; pueden depender de disponibilidad de terceros.
- El panel administrativo gestiona el catálogo; la gestión de cuentas y membresías se haría en una iteración futura.
