<div align="center">

# SI · Asesoría Financiera

**Sistema de gestión de clientes, préstamos, referidos y comisiones para asesorías financieras.**

![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?logo=alpinedotjs&logoColor=white)
![Estado](https://img.shields.io/badge/estado-frontend_con_datos_demo-F79009)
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

> [!IMPORTANT]
> En la rama `main` las pantallas funcionan con **datos de ejemplo** (`app/Demo/DatosDemo.php`) y no hay inicio de sesión real. El backend base (modelos, autenticación y bitácora) se está desarrollando en la rama `kendall-changes`.

## Equipo y Enlaces

- **Equipo responsable:** [HANZEL1213](https://github.com/HANZEL1213) y [CodedBySibaja](https://github.com/CodedBySibaja)
- **Canal de comunicación:** por definir
- **Tablero de tareas:** por definir
- **Documentación:** este README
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
| Vistas | Blade con componentes reutilizables | incluido en Laravel |
| Estilos | Tailwind CSS sobre la plantilla TailAdmin | 4 |
| Interactividad | Alpine.js | 3 |
| Gráficos | ApexCharts | carga bajo demanda |
| Build | Vite con `laravel-vite-plugin` | 8 y 3 |
| Base de datos | SQLite (configuración actual de `main`) | 3 |
| Pruebas | PHPUnit | 12 |
| Estilo de código | Laravel Pint | 1 |

No se usan servicios externos como Redis, colas o almacenamiento en la nube.

## Requisitos Previos

- PHP **8.3** o superior, con las extensiones habituales de Laravel y `pdo_sqlite`
- [Composer](https://getcomposer.org) 2
- [Node.js](https://nodejs.org) 20.19 o superior, con npm
- [Git](https://git-scm.com)
- Permiso de colaborador en el repositorio para subir cambios

## Instalación y Ejecución Local

1. Clonar el repositorio:

   ```bash
   git clone https://github.com/HANZEL1213/sistema-financiero.git
   cd sistema-financiero
   ```

2. Instalar y configurar todo:

   ```bash
   composer setup
   ```

   Este comando instala las dependencias de PHP y Node, crea el archivo `.env`, genera la clave de la aplicación, ejecuta las migraciones y compila los assets.

3. Levantar el servidor:

   ```bash
   php artisan serve
   ```

4. Abrir <http://localhost:8000>.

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

Antes de subir cambios también se recomienda aplicar el estilo de código con `vendor/bin/pint`.

## Estructura del Proyecto

```text
sistema-financiero/
├── app/Demo/DatosDemo.php   # Datos de ejemplo de todas las vistas
├── config/sistema.php       # Marca, menú lateral y colores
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
