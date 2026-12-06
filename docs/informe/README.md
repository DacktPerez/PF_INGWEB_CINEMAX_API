# Informe del proyecto

- `informe.md` — fuente editable del informe (portada, 10 secciones y anexos).
- `build_informe.py` — convierte la fuente a HTML e incrusta las imágenes en `informe-print.html`.
- `informe.html` — vista previa con rutas relativas a las imágenes.
- `Informe_CinemaxPlus.pdf` — PDF final de 33 páginas.
- `DATOS_PENDIENTES.md` — datos que debe completar el grupo.

## Regenerar el PDF

```bash
python docs/informe/build_informe.py
"C:/Program Files/Google/Chrome/Application/chrome.exe" --headless --disable-gpu --no-pdf-header-footer \
  --print-to-pdf="C:/Users/maico/Documents/PF_INGWEB_CINEMAX_API/docs/informe/Informe_CinemaxPlus.pdf" \
  "file:///C:/Users/maico/Documents/PF_INGWEB_CINEMAX_API/docs/informe/informe-print.html"
```

El archivo `informe-print.html` no se versiona porque contiene las imágenes en base64; se genera de nuevo con el script.
