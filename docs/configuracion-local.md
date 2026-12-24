# Configuración local después del backend base

Guía corta para actualizar una computadora que ya tenía el proyecto funcionando. Todos los comandos se ejecutan dentro de la carpeta `sistema-financiero`.

## 1. Traer los cambios

```powershell
git fetch
git switch kendall-changes
git pull
composer install
```

## 2. Ajustar el `.env`

El `.env` es personal y no se sube a git, así que hay que editarlo a mano. Deben quedar así:

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=si_asesoria
DB_USERNAME=si_app
DB_PASSWORD=(tu contraseña local)

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync

LOGIN_ACTIVO=true
ADMIN_CORREO=tu@correo.com
```

- `LOGIN_ACTIVO=false` permite entrar sin iniciar sesión mientras se programa. En producción se ignora.
- `ADMIN_CORREO` se usa para crear la primera cuenta. `ADMIN_CLAVE` es opcional.

Después de editarlo:

```powershell
php artisan config:clear
```

La base de datos se crea con `base-de-datos/schema.sql` (ver `base-de-datos/CONEXION-LARAVEL.md`), no con `php artisan migrate`.

## 3. Crear la primera cuenta

```powershell
php artisan db:seed
```

Si no pusiste `ADMIN_CLAVE`, la contraseña aparece **una sola vez** en la consola. Si ya existe un Super admin, no crea otro.

## 4. Comandos de uso diario

| Comando | Para qué sirve |
|---|---|
| `php artisan serve` | Levanta la aplicación en `http://localhost:8000` |
| `php artisan test` | Ejecuta las pruebas |
| `php artisan route:list` | Muestra todas las rutas |
| `php artisan config:clear` | Aplica los cambios del `.env` si había configuración guardada |
| `php artisan view:clear` | Borra las vistas compiladas si un cambio no se ve |

## 5. Sobre las pruebas

`php artisan test` usa la base configurada en tu `.env`. Cada prueba deshace lo que escribe, pero los consecutivos (como `CL-0001`) pueden avanzar. **Nunca se deben ejecutar contra una base de producción.**

## Ojo

`base-de-datos/reconstruir-base.ps1` **borra y vuelve a crear la base**. Úsalo solo si no te importa perder los datos locales.
