# Datos por completar antes de entregar

El informe y el guion están completos, pero la portada y el reparto de la sustentación necesitan datos del grupo. Reemplazar los marcadores `[COMPLETAR]` en `docs/informe/informe.md` y `docs/sustentacion/guion-15min.md`, o enviarlos para regenerar el PDF.

## Portada del informe (`docs/informe/informe.md`)

- [ ] **Integrantes:** nombres completos y cédulas (5 integrantes).
- [ ] **Grupo:** número o código asignado por la facilitadora.
- [ ] **Fecha:** fecha de entrega.
- [ ] Confirmar que la facilitadora es **Ing. Vanessa Castillo M.Sc.** (ya está escrita).
- [ ] Confirmar el nombre del curso **Ingeniería Web** y la facultad (ya están escritos).

## Sustentación (`docs/sustentacion/guion-15min.md`)

- [ ] Asignar los cinco bloques a integrantes reales:
  - [ ] Integrante A: apertura, problema y alcance.
  - [ ] Integrante B: modelos UWE.
  - [ ] Integrante C: demo del proceso principal.
  - [ ] Integrante D: usuario, administrador y API.
  - [ ] Integrante E: pruebas, limitaciones y cierre.
- [ ] Confirmar quién abre y quién cierra.
- [ ] Ensayar el demo con la semilla limpia y las cuentas demo.

## Referencia del repositorio

`contactanos.php` lista a Juan Pitti (2-755-783), Virgilio Peff (8-1015-2026), Diego Pérez (8-1030-939), Eric Solis (8-1009-1180) y Jonathan Quintero (8-1015-1974). **Confirmar con el grupo** si son los cinco integrantes que presentan; el repositorio puede estar desactualizado.

## Cómo regenerar el PDF después de editar

```bash
python docs/informe/build_informe.py
"C:/Program Files/Google/Chrome/Application/chrome.exe" --headless --disable-gpu --no-pdf-header-footer \
  --print-to-pdf="C:/Users/maico/Documents/PF_INGWEB_CINEMAX_API/docs/informe/Informe_CinemaxPlus.pdf" \
  "file:///C:/Users/maico/Documents/PF_INGWEB_CINEMAX_API/docs/informe/informe-print.html"
```

El PDF actual tiene 33 páginas, portada, índice, 10 secciones y 2 anexos. La sección 10.4 también resume estos datos pendientes.
