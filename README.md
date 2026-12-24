<div align="center">

# SI · Asesoría Financiera

**Sistema de gestión de clientes, préstamos, referidos y comisiones para asesorías financieras.**

![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?logo=postgresql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?logo=alpinedotjs&logoColor=white)
![Estado](https://img.shields.io/badge/estado-backend_base-F79009)
![Licencia](https://img.shields.io/badge/licencia-MIT-12B76A)

[Equipo y enlaces](#equipo-y-enlaces) ·
[Stack](#stack-tecnológico) ·
[Requisitos](#requisitos-previos) ·
[Instalación](#instalación-y-ejecución-local) ·
[Pruebas](#pruebas) ·
[Estructura](#estructura-del-proyecto)

</div>

---

El sistema permite a un equipo de asesores financieros seguir el ciclo completo de cada cliente en un solo lugar: desde que llena su formulario de registro hasta que un banco aprueba su préstamo y se pagan las comisiones a socios y referidores.

Dentro de la empresa sirve para:

- **Captar clientes** con un enlace único y un formulario público por pasos.
- **Gestionar la ficha** de cada cliente: datos, documentos, socios asignados y buró de crédito.
- **Dar seguimiento a los préstamos** por banco y etapa.
- **Controlar la red comercial:** socios, referidos y comisiones.

## Estado Actual

| Parte | Estado |
| --- | --- |
| Inicio y cierre de sesión, con bloqueo tras intentos fallidos | Listo |
| Modelos sobre PostgreSQL y bitácora de cambios | Listo |
| Pantallas conectadas a la base de datos | Pendiente: todavía muestran datos de ejemplo (`app/Demo/DatosDemo.php`) |
| Permisos por rol | Pendiente: por ahora todos los roles ven todo |

## Equipo y Enlaces

- **Equipo responsable:** [HANZEL1213](https://github.com/HANZEL1213) y [CodedBySibaja](https://github.com/CodedBySibaja)
- **Canal de comunicación:** por definir
- **Tablero de tareas:** por definir
- **Documentación:**
  - [Configuración local](docs/configuracion-local.md)
  - [Consultas de clientes](docs/consultas-de-clientes.md)
- **Repositorio:** <https://github.com/HANZEL1213/sistema-financiero>
- **Entornos:**
  - Local: <http://localhost:8000>
  - Staging: por definir
  - Producción: por definir

## Stack Tecnológico

| Capa | Tecnología | Versión |
| --- | --- | --- |
| Lenguaje | PHP | 8.3 o superior |
| Framework | Laravel | 13.46.0 (según `composer.lock`) |
| Base de datos | PostgreSQL | esquema propio en `schema.sql` |
| Vistas | Blade con componentes reutilizables | incluido en Laravel |
| Estilos | Tailwind CSS sobre la plantilla TailAdmin, ya compilado en `public/assets` | 4 |
| Interactividad | Alpine.js | 3 |
| Gráficos | ApexCharts | carga bajo demanda |
| Pruebas | PHPUnit | 12 |
| Estilo de código | Laravel Pint | 1 |

No se usan servicios externos como Redis, colas o almacenamiento en la nube.

## Requisitos Previos

- PHP **8.3** o superior, con las extensiones habituales de Laravel y `pdo_pgsql`
- [Composer](https://getcomposer.org) 2
- [PostgreSQL](https://www.postgresql.org) en marcha
- [Git](https://git-scm.com)
- La carpeta `base-de-datos` (con `schema.sql`), que **no está en este repositorio**: se pide al equipo
- Permiso de colaborador en el repositorio para subir cambios

No hace falta Node.js para ejecutar el sistema.

## Instalación y Ejecución Local

> [!WARNING]
> No usar `composer setup` ni `php artisan migrate`: la base de datos se crea con `schema.sql`, no con migraciones de Laravel.

1. Clonar el repositorio e instalar las dependencias:

   ```bash
   git clone https://github.com/HANZEL1213/sistema-financiero.git
   cd sistema-financiero
   composer install
   ```

2. Crear la base de datos siguiendo `base-de-datos/CONEXION-LARAVEL.md`. El script `reconstruir-base.ps1` **borra** la base si ya existe.

3. Crear el archivo `.env` a partir de `.env.example` y generar la clave:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. En `.env`, escribir la contraseña de la base en `DB_PASSWORD` y el correo de la primera cuenta en `ADMIN_CORREO` (quitando el `#`).

5. Crear la primera cuenta de Super admin:

   ```bash
   php artisan db:seed
   ```

   Si no se definió `ADMIN_CLAVE`, la contraseña se muestra **una sola vez** en la consola.

6. Levantar el servidor y abrir <http://localhost:8000>:

   ```bash
   php artisan serve
   ```

Mientras se programa, `LOGIN_ACTIVO=false` permite entrar sin iniciar sesión. En producción se ignora.

Para probar el formulario público del cliente:

| URL | Resultado |
| --- | --- |
| `/registro/demo` | Formulario disponible |
| `/registro/usado` | Enlace ya utilizado |
| `/registro/vencido` | Enlace vencido |
| `/registro/anulado` | Enlace anulado |

## Pruebas

```bash
php artisan test
```

Las pruebas usan la base configurada en `.env`. Nunca se deben ejecutar contra una base de producción.

Antes de subir cambios también se recomienda aplicar el estilo de código con `vendor/bin/pint`.

## Estructura del Proyecto

```text
sistema-financiero/
├── app/
│   ├── Demo/DatosDemo.php   # Datos de ejemplo que aún usan las pantallas
│   ├── Http/                # Controladores y middleware de acceso
│   ├── Models/              # Modelos de la base de datos
│   └── Observers/           # Bitácora de cambios
├── config/sistema.php       # Marca, menú lateral, colores y acceso
├── docs/                    # Guías del proyecto
├── public/assets/           # CSS, JavaScript, fuentes e imágenes
├── resources/views/
│   ├── layouts/             # Plantillas base
│   ├── components/          # Componentes reutilizables
│   └── modulos/             # Una carpeta por módulo
├── routes/web.php           # Rutas
└── tests/                   # Pruebas
```

## Contribuir

1. Crear una rama desde `main`: `git switch -c feature/nombre-corto`.
2. Hacer commits pequeños y descriptivos.
3. Verificar con `php artisan test`.
4. Abrir un Pull Request explicando qué cambia y por qué.

## Licencia

Distribuido bajo la licencia [MIT](https://opensource.org/licenses/MIT).
