#requires -Version 7.0
[CmdletBinding()]
param([string]$BaseUrl = 'http://127.0.0.1:18951')
$ErrorActionPreference = 'Stop'
$BaseUrl = $BaseUrl.TrimEnd('/')
function Check($condition, $name) { if (-not $condition) { throw "FAIL: $name" }; Write-Host "PASS: $name" }
function Request($url, $method = 'GET') {
    try { Invoke-WebRequest -Uri $url -Method $method -SkipHttpErrorCheck -MaximumRedirection 0 }
    catch { throw "No se pudo conectar a $url : $($_.Exception.Message)" }
}
$list = Request "$BaseUrl/api/v1/peliculas"
Check ($list.StatusCode -eq 200) 'GET colección = 200'
Check ($list.Headers['Content-Type'] -like 'application/json*') 'Content-Type JSON'
$data = $list.Content | ConvertFrom-Json
Check ($data.success -is [bool] -and $data.success) 'success es boolean true'
Check ($data.data.Count -gt 0 -and $data.data[0].id -is [long]) 'colección no vacía e id numérico'
Check (-not ($data.data[0].PSObject.Properties.Name -contains 'video_url')) 'público no recibe video_url'
$detail = Request "$BaseUrl/api/v1/peliculas/$($data.data[0].id)"
Check ($detail.StatusCode -eq 200) 'GET detalle = 200'
$filtered = Request "$BaseUrl/api/v1/peliculas?genero=Animaci%C3%B3n&orden=anio&direccion=desc&pagina=1&limite=2"
Check ($filtered.StatusCode -eq 200 -and ($filtered.Content | ConvertFrom-Json).data.Count -le 2) 'filtros y límite aplicados'
Check ((Request "$BaseUrl/api/v1/peliculas?limite=101").StatusCode -eq 422) 'filtro inválido = 422'
Check ((Request "$BaseUrl/api/v1/peliculas?estado=inactivo").StatusCode -eq 401) 'listado inactivo sin sesión = 401'
Check ((Request "$BaseUrl/api/v1/peliculas?estado=todos").StatusCode -eq 401) 'listado mixto sin sesión = 401'
Check ((Request "$BaseUrl/api/v1/peliculas/99999999").StatusCode -eq 404) 'detalle inexistente = 404'
Check ((Request "$BaseUrl/api/v1/desconocida").StatusCode -eq 404) 'ruta desconocida = 404'
$method = Request "$BaseUrl/api/v1/peliculas" 'PATCH'
Check ($method.StatusCode -eq 405 -and ($method.Headers['Allow'] -join ', ') -eq 'GET, POST') 'método no permitido = 405 con Allow'
foreach ($path in @('/database_mariadb.sql','/database/migrations/0.1.sql','/local-work/test.env','/docs/openapi.yaml')) {
    Check ((Request "$BaseUrl$path").StatusCode -eq 403) "bloqueo HTTP de $path"
}
Write-Host 'Smoke test completado.'

