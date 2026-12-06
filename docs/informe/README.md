# Informe del proyecto

- `informe.md` — fuente editable del informe (10 secciones y anexos).
- `build_informe.py` — convierte la fuente a HTML e incrusta las imágenes en `informe-print.html`.
- `informe.html` — vista previa con rutas relativas a las imágenes.
- `Informe_CinemaxPlus.pdf` — PDF final del proyecto (incluye portada oficial del grupo 1SF131).

## Regenerar el PDF

```bash
python docs/informe/build_informe.py
"C:/Program Files/Google/Chrome/Application/chrome.exe" --headless --disable-gpu --no-pdf-header-footer \
  --print-to-pdf="docs/informe/Informe_CinemaxPlus.pdf" \
  "docs/informe/informe-print.html"
```

El archivo `informe-print.html` no se versiona porque contiene las imágenes en base64; se genera de nuevo con el script.
