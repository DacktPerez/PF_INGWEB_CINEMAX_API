#!/usr/bin/env python3
"""Genera el HTML del informe a partir de informe.md e incrusta las imágenes."""
from __future__ import annotations

import base64
import mimetypes
import re
from pathlib import Path

import markdown

BASE = Path(__file__).resolve().parent
MD = BASE / "informe.md"


def embed_images(html: str) -> tuple[str, list[str], list[str]]:
    """Reemplaza src locales por data URI para que Chrome imprima sin acceso a archivos."""
    missing: list[str] = []
    embedded: list[str] = []

    def repl(match: re.Match[str]) -> str:
        src = match.group(1)
        if src.startswith(("data:", "http://", "https://", "#")):
            return match.group(0)
        path = (BASE / src).resolve()
        if not path.is_file():
            missing.append(src)
            return match.group(0)
        mime = mimetypes.guess_type(path.name)[0] or "application/octet-stream"
        data = base64.b64encode(path.read_bytes()).decode("ascii")
        embedded.append(src)
        return f'src="data:{mime};base64,{data}"'

    return re.sub(r'src="([^"]+)"', repl, html), embedded, missing


CSS = r"""
@page {
  size: A4;
  margin: 17mm 15mm 17mm 15mm;
  @bottom-center {
    content: "CinemaxPlus · Proyecto Semestral · " counter(page);
    font-family: "Segoe UI", Arial, sans-serif;
    font-size: 8pt;
    color: #6b7a72;
  }
}
@page :first {
  @bottom-center { content: none; }
}
html { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
body {
  margin: 0;
  font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
  font-size: 9.8pt;
  line-height: 1.42;
  color: #1f2a24;
}
p { margin: 0 0 6px; text-align: justify; }
h1 {
  font-size: 19pt;
  color: #0f5132;
  border-bottom: 2.5px solid #198754;
  padding-bottom: 4px;
  margin: 0 0 10px;
  page-break-before: always;
  page-break-after: avoid;
}
h2 {
  font-size: 13pt;
  color: #146c43;
  margin: 11px 0 5px;
  border-left: 4px solid #198754;
  padding-left: 7px;
  page-break-after: avoid;
  break-after: avoid;
}
h3 {
  font-size: 10.5pt;
  color: #1f2a24;
  margin: 9px 0 4px;
  page-break-after: avoid;
  break-after: avoid;
}
ul, ol { margin: 3px 0 7px 18px; padding: 0; }
li { margin-bottom: 2px; }
strong { color: #164a32; }
a { color: #146c43; text-decoration: none; }
table {
  width: 100%;
  border-collapse: collapse;
  margin: 5px 0 8px;
  font-size: 7.5pt;
  line-height: 1.28;
}
th {
  background: #e8f5e9;
  color: #0f5132;
  font-weight: 600;
  text-align: left;
}
th, td {
  border: 1px solid #b7d7c0;
  padding: 3px 4px;
  vertical-align: top;
  overflow-wrap: break-word;
}
thead { display: table-header-group; }
tr { page-break-inside: avoid; }
th:first-child, td:first-child { min-width: 1.3cm; }
code {
  font-family: Consolas, "Courier New", monospace;
  font-size: 8pt;
  background: #f2f6f3;
  padding: 1px 3px;
  border-radius: 3px;
}
pre {
  background: #f6f9f7;
  border: 1px solid #d7e6dc;
  border-left: 4px solid #198754;
  padding: 6px 8px;
  margin: 6px 0 10px;
  white-space: pre-wrap;
  word-break: break-word;
  font-size: 7.4pt;
  line-height: 1.35;
  page-break-inside: avoid;
}
pre code { background: none; padding: 0; font-size: inherit; }
img {
  max-width: 100%;
  max-height: 20cm;
  width: auto;
  display: block;
  margin: 5px auto 2px;
  border: 1px solid #cfded4;
}
img.wide { width: 100%; height: auto; }
img.tall { max-height: 18.5cm; width: auto; }
img.narrow { max-width: 9cm; }
.caption {
  font-size: 7.8pt;
  color: #5c6b62;
  text-align: center;
  font-style: italic;
  margin: 0 0 9px;
}
.cover {
  page-break-after: always;
  text-align: center;
  padding-top: 22mm;
}
.cover p { text-align: center; }
.cover .uni {
  font-size: 14pt;
  font-weight: 700;
  letter-spacing: 0.5px;
  color: #0f5132;
  margin: 0;
}
.cover .fac {
  font-size: 10pt;
  color: #4a5a51;
  margin: 3px 0 0;
  line-height: 1.5;
}
.cover .course {
  font-size: 12pt;
  font-weight: 700;
  letter-spacing: 2px;
  color: #198754;
  margin: 20mm 0 0;
}
.cover h1 {
  font-size: 30pt;
  border: none;
  page-break-before: avoid;
  margin: 3mm 0 0;
  color: #0f5132;
  line-height: 1.1;
}
.cover .subtitle {
  font-size: 33pt;
  font-weight: 800;
  color: #146c43;
  margin: 1mm 0 0;
  letter-spacing: 0.5px;
}
.cover .tagline {
  font-size: 11.5pt;
  color: #4a5a51;
  margin: 2mm 0 0;
}
.cover-meta {
  display: inline-block;
  text-align: left;
  margin-top: 18mm;
  border-top: 1px solid #cfe3d6;
  border-bottom: 1px solid #cfe3d6;
  padding: 7px 14px;
  font-size: 10.5pt;
  line-height: 1.9;
}
.cover-meta p { margin: 0; text-align: left; }
.repo {
  font-size: 8.5pt;
  color: #6b7a72;
  margin-top: 14mm;
  word-break: break-all;
}
.toc {
  page-break-after: always;
  padding-top: 4mm;
}
.toc-title {
  font-size: 20pt;
  color: #0f5132;
  border: none;
  border-bottom: 2.5px solid #198754;
  padding: 0 0 5px;
  margin: 0 0 8mm;
}
.toc ol { font-size: 11pt; line-height: 2.0; margin-left: 8mm; }
.toc-list { list-style: none; margin: 0; padding: 0; font-size: 10.8pt; }
.toc-list li { margin: 0; padding: 5px 0; }
.toc-list a {
  display: flex;
  align-items: baseline;
  color: #1f2a24;
  text-decoration: none;
  gap: 6px;
}
.toc-list .toc-label { flex: 0 1 auto; }
.toc-list .toc-dots {
  flex: 1 1 auto;
  border-bottom: 1px dotted #9ab5a5;
  min-width: 16px;
  transform: translateY(-3px);
}
.toc-list .toc-page {
  flex: 0 0 auto;
  font-weight: 600;
  color: #146c43;
  min-width: 22px;
  text-align: right;
}
.toc-note { font-size: 9pt; color: #6b7a72; margin-top: 12mm; }
.pagebreak { page-break-after: always; }
blockquote {
  border-left: 3px solid #cfded4;
  margin: 6px 0;
  padding: 4px 10px;
  color: #4a5a51;
  background: #f8fbf9;
}
"""

TEMPLATE = """<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>CinemaxPlus — Proyecto Semestral</title>
<meta name="author" content="Equipo CinemaxPlus — Ingeniería Web, UTP">
<meta name="description" content="Informe del Proyecto Semestral CinemaxPlus: análisis, UWE, arquitectura, API, trazabilidad y pruebas.">
<style>{css}</style>
</head>
<body>
{body}
</body>
</html>
"""


def main() -> None:
    text = MD.read_text(encoding="utf-8")
    md = markdown.Markdown(
        extensions=["tables", "fenced_code", "sane_lists", "attr_list"],
        output_format="html",
    )
    body = md.convert(text)
    html = TEMPLATE.format(css=CSS, body=body)
    (BASE / "informe.html").write_text(html, encoding="utf-8")

    embedded_html, embedded, missing = embed_images(html)
    (BASE / "informe-print.html").write_text(embedded_html, encoding="utf-8")

    print(f"informe.html: {len(html):,} caracteres")
    print(f"informe-print.html: {len(embedded_html):,} caracteres")
    print(f"imágenes incrustadas: {len(embedded)}")
    for item in embedded:
        print(f"  OK  {item}")
    if missing:
        print("FALTAN:")
        for item in missing:
            print(f"  !!  {item}")
        raise SystemExit(1)


if __name__ == "__main__":
    main()
