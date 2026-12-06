# Guion de sustentación — CinemaxPlus

**Proyecto Semestral · Ingeniería Web · Guía de Actividad N.º 12**
**Duración objetivo: 15 minutos** (+ preguntas)

> Este guion está pensado para que los cinco integrantes se repartan la presentación. Los nombres y el orden son una propuesta: reemplazar `[COMPLETAR]` con el reparto real antes de sustentar.

## 1. Reparto sugerido

| Bloque | Tiempo | Quién | Contenido |
|---|---|---|---|
| Apertura, problema y alcance | 0:00–2:30 | [COMPLETAR: Integrante A] | Contexto, usuarios, objetivo, alcance |
| Modelos UWE | 2:30–5:30 | [COMPLETAR: Integrante B] | Requisitos, contenido, navegación, presentación |
| Demo del proceso principal | 5:30–8:30 | [COMPLETAR: Integrante C] | Registro/login, membresía, perfil, catálogo, reproducción, reporte |
| Usuario, administrador y API | 8:30–13:00 | [COMPLETAR: Integrante D] | Datos de cuenta, favoritos, panel admin, API y error |
| Pruebas, limitaciones y cierre | 13:00–15:00 | [COMPLETAR: Integrante E] | 29/29, cobertura, límites, conclusiones |

Todos deben poder responder preguntas sobre **cualquier** parte: al final hay una sección de preguntas probables con respuestas cortas.

## 2. Materiales que deben estar abiertos antes de empezar

1. Aplicación: `http://localhost/PF_INGWEB_CINEMAX_API/` (XAMPP con Apache y MySQL encendidos).
2. Base de datos importada desde `database_mariadb.sql` (deja las cuentas demo y 35 títulos).
3. Pestañas del navegador:
   - Portada (`index.php`).
   - Login (`login.php`) con `carlos@gmail.com` / `123456`.
   - Panel admin (`admin_peliculas.php`) con `admin@test.com` / `123456`.
   - `reporte_cuenta.php` (cliente).
   - `docs/pruebas/capturas/` (evidencias) y el PDF del informe.
4. Postman o `docs/api.http` con la petición de error preparada.
5. Terminal con el comando de la API listo (opcional).
6. El PDF `docs/informe/Informe_CinemaxPlus.pdf` abierto en la sección 8 (trazabilidad) y 9 (pruebas).

**Plan B:** si falla Internet o el proyector, usar las capturas de `docs/pruebas/capturas/` y el PDF. No inventar resultados: decir “esto está en la evidencia CP-XX” y mostrar la captura.

## 3. Guion detallado

### 3.1 Apertura, problema y alcance (0:00–2:30)

**A:** “Buenos días. Somos el equipo de CinemaxPlus. El problema que resolvimos es la fragmentación del consumo de streaming: catálogos, perfiles y listas separadas; el usuario no recuerda qué estaba viendo ni en qué perfil, y el administrador no tiene una herramienta sencilla para mantener el catálogo.”

Mostrar la portada:

- Tres roles: **Visitante** (información pública y planes), **Cliente** (perfiles, catálogo, reproducción, listas y reportes) y **Administrador** (catálogo y operaciones administrativas).
- **13 requisitos funcionales** y **16 casos de uso**; el objetivo general es completar el proceso de registro → membresía → perfil → reproducción → seguimiento, con una API propia y control de acceso en el servidor.
- **Alcance:** PHP 8 + MariaDB + PDO; 7 tablas; 35 títulos; perfiles; favoritos; “Ver más tarde”; avance; membresía Premium simulada con Luhn; API JSON; panel admin; pruebas Cypress.
- **Fuera de alcance:** pasarela real, verificación de correo, edición de perfiles de streaming (se crean y eliminan), administración de cuentas y recomendaciones.

**Frase de transición:** “Para que el diseño no sea solo pantallas, aplicamos UWE: primero los requisitos, después el contenido, la navegación y la presentación.”

### 3.2 Modelos UWE (2:30–5:30)

**B:** Abrir `docs/uwe/` o el PDF, sección 4.

1. **Requisitos (Figura 4.1):** actores, 16 CU, relaciones `include` (sesión, API, catálogo, acceso). Los actores Cliente y Administrador heredan los casos públicos del Visitante.
2. **Contenido (Figura 4.2):** 7 clases = 7 tablas: `cliente`, `contenido`, `usuarios`, `membresias`, `favs`, `progreso`, `ver_despues`; 8 claves foráneas; `version` y `estado` para ETag y baja lógica.
3. **Navegación (Figura 4.3):** nodos públicos, cliente, administración y API; cada nodo tiene su `.php` o `/api/v1/peliculas`; no hay enlaces vacíos.
4. **Presentación (Figura 4.4a–c):** clases `<<presentationClass>>` con sus elementos (menú, formularios, botones, tablas, video, filtros, barras).
5. **Coherencia:** el modelo de contenido se generó después del código, contra el script SQL real; la trazabilidad de la sección 8 conecta cada RF con su CU, ruta, componente y prueba.

**Frase de transición:** “Veamos el proceso principal funcionando con la semilla de demostración.”

### 3.3 Demo del proceso principal (5:30–8:30)

**C:** Usar `carlos@gmail.com` / `123456` (cliente con membresía Regular y perfiles).

1. **Login:** `login.php`; el sistema redirige a `usuarios.php` porque el cliente ya tiene membresía.
2. **Perfiles:** mostrar los perfiles existentes; explicar que se crean y eliminan, y que la cuenta se actualiza en `perfil.php`.
3. **Catálogo:** `repertorio.php`; mostrar “Continuar viendo”, filtros por género, tarjetas con favorito y “Ver más tarde”.
4. **Reproductor:** abrir un título; mostrar el `<video>` y la barra; explicar que el avance se guarda cada 10 segundos y al salir. Si el video externo no carga, decir que la URL es de demostración y que el guardado se verificó con CP-01.
5. **Reporte:** `reporte_avance.php` (porcentaje, terminadas) y `reporte_cuenta.php` (membresía, perfiles, historial). Mostrar que los datos son por perfil.
6. **Datos de cuenta:** `perfil.php`; mostrar nombre, correo y cambio de contraseña con la contraseña actual; no cambiar nada en la demo o cambiar el nombre y restaurarlo.

**Mensaje clave:** “El flujo no es solo visual: cada paso persiste en MariaDB y se verificó de punta a punta con CP-01.”

### 3.4 Usuario, administrador y API (8:30–13:00)

**D:** Dividir en tres partes.

**(a) Funciones del cliente (1 min):**

- `favoritos.php`: agregar/quitar favorito y “Ver más tarde”; las filas se actualizan con AJAX.
- `perfil.php`: actualización de nombre, correo y contraseña; validación de correo duplicado y contraseña actual.
- Control de acceso: un cliente que intenta `admin_peliculas.php` recibe **403** (CP-13/CP-15), no solo se oculta el menú.

**(b) Administrador (1.5 min):**

- Login `admin@test.com` / `123456`; el sistema lo lleva al panel.
- El panel consume `GET /api/v1/peliculas` con `fetch`; mostrar la lista y la búsqueda.
- Crear un título “Demo sustentación”; la API responde **201** con `Location` y `ETag`.
- Editar con `If-Match`; si otro usuario cambió la versión, la API responde **412 `STALE_VERSION`** y el panel pide recargar.
- Desactivar con `DELETE` (204, baja lógica); el título deja de aparecer en el catálogo, pero conserva historial. Reactivar con `PUT`.
- Si se creó el título de demo, desactivarlo o reimportar la semilla al terminar.

**(c) API y error (1.5 min):**

Abrir el panel → DevTools → Network, o Postman/`.http`:

- `GET /api/v1/peliculas?limite=3` → 200, JSON con `total` y `items`.
- `GET /api/v1/peliculas/99999` → **404**:

```json
{"success":false,"error":{"code":"MOVIE_NOT_FOUND","message":"Título inexistente."}}
```

- `POST /api/v1/peliculas` sin sesión → **401 `UNAUTHENTICATED`**.
- Con sesión admin y sin `X-CSRF-Token` → **403 `FORBIDDEN`**.
- Con datos inválidos (título vacío, género inexistente, año 1800) → **422 `VALIDATION_ERROR`** con `details`.
- `PUT` con `If-Match` obsoleto → **412 `STALE_VERSION`**.

Explicar: sesión + rol verificado en el servidor, CSRF, ETag, consultas preparadas, sin exponer contraseñas ni `video_url` a visitantes. La documentación completa está en `docs/api.md`, `docs/openapi.yaml`, `docs/api.http` y la colección Postman.

### 3.5 Pruebas, limitaciones y cierre (13:00–15:00)

**E:**

- **29/29 pruebas Cypress**, 00:46, Chrome 158; 15 capturas y 2 JSON de evidencia.
- Cobertura de los 6 tipos: flujo principal, CRUD, datos inválidos/campos obligatorios, permisos, API (éxito y error), móvil/escritorio.
- Mostrar `docs/pruebas/casos-de-prueba.md` y una captura; explicar que las pruebas crean datos temporales y que la semilla se reimporta para la demo.
- **Correcciones reales:** membresías duplicadas, portada móvil recortada, menú desbordado, tablas del reporte, enlaces `href="#"`, semilla sin cuentas. Esto demuestra que las pruebas se usaron, no solo se reportaron.
- **Limitaciones:** pago simulado, sin correo, sin edición de perfiles de streaming, admin solo de catálogo, cobertura 1280×800 y 375×812, videos externos, API del mismo origen sin rate limiting.
- **Conclusión:** el sistema cumple el proceso completo, los roles se validan en el servidor, la base es relacional con integridad, la API está documentada y consumida, y la entrega es reproducible con XAMPP o Docker.
- Cierre: “Gracias. Quedamos atentos a sus preguntas.”

## 4. Preguntas probables y respuestas cortas

**1. ¿Por qué PDO y no `mysqli`?**
PDO permite consultas preparadas con marcadores nombrados, una sola API para MariaDB/MySQL y separa el acceso a datos. Todas las consultas de la app y de la API usan `prepare`/`execute`; no se concatenan valores.

**2. ¿Por qué SHA-256 + salt y no `password_hash`?**
Es compatibilidad con las cuentas legacy del proyecto (la rama original guardaba texto plano y SHA-256). Las cuentas nuevas se re-hashean y el script CLI de administradores usa `password_hash` (bcrypt). Para una versión nueva migraríamos todo a `password_hash`.

**3. ¿Por qué baja lógica en contenido?**
Para conservar favoritos, avance e historial. `DELETE` cambia `estado` a `inactivo` y `version`; el catálogo filtra activos, pero los reportes históricos siguen funcionando.

**4. ¿Para qué ETag e `If-Match`?**
Concurrencia optimista: si dos administradores editan el mismo título, el segundo recibe 412 y no pisa el cambio del primero. `version` se incrementa en cada `PUT`.

**5. ¿Cómo se protege la API contra CSRF?**
Las escrituras exigen sesión, `X-Requested-With: XMLHttpRequest` y `X-CSRF-Token`; el token se genera en la sesión y se publica en el panel. Sin él, 403.

**6. ¿Dónde se verifica el rol?**
En el servidor: `requerirLogin()`, consulta del `rol` en `cliente`, `requerirAdmin()` en páginas y API. Ocultar el menú es solo cosmético; el cliente recibe 403.

**7. ¿Por qué no se editan los perfiles de streaming?**
Fue una decisión de alcance acordada: se crean y eliminan. La guía exige actualizar los datos de la cuenta, y eso sí está en `perfil.php` (nombre, correo y contraseña).

**8. ¿Por qué el administrador solo gestiona el catálogo?**
El alcance definido por el equipo: catálogo y operaciones administrativas. La estructura permitiría añadir `admin_usuarios.php` y `admin_membresias.php` con los mismos guards y DAOs.

**9. ¿Cómo se garantiza la integridad de la base?**
InnoDB, 8 claves foráneas, `ON DELETE CASCADE` en favoritos/avance/pendientes al borrar un perfil, y una sola membresía vigente por cliente. La semilla se importa sin errores.

**10. ¿Qué pasa si se cae el video externo?**
El reproductor HTML5 usa URLs de demostración; el avance se guarda con `fetch`/POST y se verificó con `cy.request`. En producción se alojarían los videos o se usaría un CDN con DRM.

**11. ¿Cómo se instaló y verificó?**
Dos caminos: XAMPP (copiar a `htdocs`, importar `database_mariadb.sql`, Apache/MySQL) y Docker (`cp .env.example .env`, `docker compose up -d --build`). Verificamos landing 200, login 302, API 200, panel 200, `db-check: OK`, 29 PHP sin errores de sintaxis y 403 en `.sql`/`docs`.

**12. ¿Qué evidencias tienen?**
29/29, log `docs/pruebas/ejecucion-cypress.txt`, 15 capturas reales, 2 JSON de API, tabla de casos con pasos/resultado/evidencia, y el PDF con la sección 9.

**13. ¿Qué mejorarían?**
Migrar a `password_hash` en todas las cuentas, verificación de correo, recuperación de contraseña, administración de cuentas, rate limiting/tokens para la API, CI y pruebas en Firefox/Edge/tabletas.

**14. ¿Cuál es la relación UWE–código?**
Requisitos → 16 CU; contenido → 7 tablas; navegación → archivos `.php` y `/api/v1/peliculas`; presentación → pantallas y elementos; trazabilidad → RF/CU/ruta/componente/CP.

**15. ¿Por qué 35 títulos y 5 por género?**
Es un volumen de demostración suficiente para filtros, carruseles y reportes; no está cableado en la lógica: se puede cambiar la semilla sin tocar el código.

## 5. Checklist 10 minutos antes

- [ ] Apache y MySQL encendidos; `http://localhost/PF_INGWEB_CINEMAX_API/` responde 200.
- [ ] Semilla importada; `carlos@gmail.com` y `admin@test.com` funcionan.
- [ ] Panel admin abre; la API responde `GET /api/v1/peliculas?limite=3`.
- [ ] Pestañas y PDF abiertos; capturas de respaldo en `docs/pruebas/capturas/`.
- [ ] Postman/`.http` con la petición 404 o 422 preparada.
- [ ] Proyector/zoom probado; el texto del PDF se lee.
- [ ] Todos los integrantes saben dónde está el guion y qué bloque les toca.
- [ ] Cerrar sesión de las cuentas de prueba al terminar; reimportar la semilla si se crearon títulos de demo.

## 6. Frases de seguridad

- “Ese comportamiento está cubierto por la prueba CP-XX; puedo mostrar la captura.”
- “Esa función quedó fuera del alcance acordado; está en la sección 10.1 de limitaciones.”
- “El dato viene de la semilla de demostración; la consulta está en `database_mariadb.sql`.”
- “No lo probamos en ese navegador; la limitación está documentada.”
- “La API devuelve ese código porque la autorización se valida en el servidor, no en el menú.”
