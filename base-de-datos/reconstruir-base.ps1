<#
  Reconstruye desde cero la base de datos de SI Asesoría Financiera.

  QUÉ HACE
    1. BORRA la base de datos indicada (si existe) y todo su contenido.
    2. Crea el usuario de la aplicación (si no existe) y la base nueva, con ese usuario como dueño.
    3. Ejecuta schema.sql (tablas, reglas, vistas y datos iniciales).
    4. Verifica el resultado (tablas, triggers, vistas) y muestra los datos para el .env de Laravel.

  USO (en PowerShell, desde esta carpeta)
    .\reconstruir-base.ps1
    .\reconstruir-base.ps1 -Base si_asesoria_pruebas          # otra base, por ejemplo para pruebas
    .\reconstruir-base.ps1 -Puerto 5433 -Si                    # otro puerto, sin pedir confirmación

  Las contraseñas se piden en pantalla y no se guardan en ningún archivo.
  Para ejecutarlo sin preguntar (automatización): defina antes $env:PGPASSWORD (contraseña de
  administrador) y $env:SI_APP_PASSWORD (contraseña del usuario de la aplicación).
#>
[CmdletBinding()]
param(
    [string]$Servidor      = 'localhost',
    [int]   $Puerto        = 5432,
    [string]$UsuarioAdmin  = 'postgres',   # usuario con permiso para crear bases y roles
    [string]$Base          = 'si_asesoria',
    [string]$UsuarioApp    = 'si_app',     # el que usará Laravel
    [switch]$Si                            # no pedir confirmación antes de borrar
)

$ErrorActionPreference = 'Stop'
$carpeta = Split-Path -Parent $MyInvocation.MyCommand.Path
$schema  = Join-Path $carpeta 'schema.sql'
if (-not (Test-Path $schema)) { throw "No se encuentra schema.sql junto a este script ($schema)." }

# ---- localizar psql ---------------------------------------------------------
$psql = (Get-Command psql -ErrorAction SilentlyContinue).Source
if (-not $psql) {
    $psql = Get-ChildItem 'C:\Program Files\PostgreSQL\*\bin\psql.exe' -ErrorAction SilentlyContinue |
            Sort-Object { [int]($_.FullName -replace '.*PostgreSQL\\(\d+)\\.*', '$1') } -Descending |
            Select-Object -First 1 -ExpandProperty FullName
}
if (-not $psql) { throw 'No se encontró psql.exe. Instale PostgreSQL o agregue su carpeta bin al PATH.' }

function ConvertTo-Plain([System.Security.SecureString]$s) {
    $p = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($s)
    try { [Runtime.InteropServices.Marshal]::PtrToStringBSTR($p) } finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($p) }
}

# ---- contraseñas ------------------------------------------------------------
$claveAdmin = $env:PGPASSWORD
if (-not $claveAdmin) { $claveAdmin = ConvertTo-Plain (Read-Host "Contraseña de '$UsuarioAdmin' en PostgreSQL" -AsSecureString) }
$claveApp = $env:SI_APP_PASSWORD
if (-not $claveApp) {
    $claveApp = ConvertTo-Plain (Read-Host "Contraseña que tendrá el usuario '$UsuarioApp' (la usará Laravel)" -AsSecureString)
}
if ($claveApp.Length -lt 8) { throw 'La contraseña del usuario de la aplicación debe tener al menos 8 caracteres.' }
if ($claveApp.Contains("'")) { throw "La contraseña del usuario de la aplicación no puede llevar comilla simple (')." }
if ($Base -notmatch '^[a-z_][a-z0-9_]*$' -or $UsuarioApp -notmatch '^[a-z_][a-z0-9_]*$') {
    throw 'El nombre de la base y del usuario solo pueden llevar minúsculas, números y guion bajo.'
}

# ---- confirmación -----------------------------------------------------------
if (-not $Si) {
    Write-Host ''
    Write-Host "ATENCIÓN: se va a BORRAR la base '$Base' en ${Servidor}:$Puerto con todos sus datos." -ForegroundColor Yellow
    $r = Read-Host "Escriba el nombre de la base ($Base) para confirmar"
    if ($r -ne $Base) { Write-Host 'Cancelado. No se tocó nada.'; return }
}

function Invoke-Psql([string]$Usuario, [string]$Clave, [string]$BaseDatos, [string[]]$Argumentos) {
    $env:PGPASSWORD = $Clave
    $env:PGCLIENTENCODING = 'UTF8'
    & $psql -h $Servidor -p $Puerto -U $Usuario -d $BaseDatos -v ON_ERROR_STOP=1 -X -q @Argumentos
    if ($LASTEXITCODE -ne 0) { throw "psql terminó con error (código $LASTEXITCODE)." }
}

# ---- 1 y 2. borrar y crear --------------------------------------------------
Write-Host "1/4 Borrando y creando la base '$Base'..."
$sqlAdmin = @"
select pg_terminate_backend(pid) from pg_stat_activity where datname = '$Base' and pid <> pg_backend_pid();
drop database if exists $Base;
do `$`$ begin
  if not exists (select 1 from pg_roles where rolname = '$UsuarioApp') then
    create role $UsuarioApp login password '$claveApp';
  else
    alter role $UsuarioApp login password '$claveApp';
  end if;
end `$`$;
create database $Base owner $UsuarioApp encoding 'UTF8' template template0;
"@
$tmp = Join-Path ([IO.Path]::GetTempPath()) ("si_admin_{0}.sql" -f [guid]::NewGuid())
try {
    Set-Content -Path $tmp -Value $sqlAdmin -Encoding UTF8
    Invoke-Psql $UsuarioAdmin $claveAdmin 'postgres' @('-f', $tmp) | Out-Null
} finally { Remove-Item $tmp -ErrorAction SilentlyContinue }

# ---- 3. cargar schema.sql ---------------------------------------------------
Write-Host '2/4 Cargando schema.sql (tablas, reglas, vistas y datos iniciales)...'
Invoke-Psql $UsuarioApp $claveApp $Base @('-f', $schema) | Out-Null

# ---- 4. verificar -----------------------------------------------------------
Write-Host '3/4 Verificando...'
$consulta = @"
select (select count(*) from information_schema.tables where table_schema='public' and table_type='BASE TABLE')
 || ' tablas, '
 || (select count(*) from pg_trigger t join pg_class c on c.oid=t.tgrelid join pg_namespace n on n.oid=c.relnamespace where n.nspname='public' and not t.tgisinternal)
 || ' triggers, '
 || (select count(*) from information_schema.views where table_schema='public')
 || ' vistas, '
 || (select count(*) from etapas_prestamo) || ' etapas iniciales';
"@
$env:PGPASSWORD = $claveApp
$resumen = & $psql -h $Servidor -p $Puerto -U $UsuarioApp -d $Base -X -t -A -c $consulta
if ($LASTEXITCODE -ne 0) { throw 'No se pudo verificar la base.' }
Write-Host "    OK: $resumen" -ForegroundColor Green

Write-Host '4/4 Listo. Datos para el .env de Laravel:'
Write-Host "    DB_CONNECTION=pgsql"
Write-Host "    DB_HOST=$Servidor"
Write-Host "    DB_PORT=$Puerto"
Write-Host "    DB_DATABASE=$Base"
Write-Host "    DB_USERNAME=$UsuarioApp"
Write-Host "    DB_PASSWORD=(la que acaba de escribir)"

# no dejar la contraseña en el entorno de esta sesión
Remove-Item Env:\PGPASSWORD -ErrorAction SilentlyContinue
