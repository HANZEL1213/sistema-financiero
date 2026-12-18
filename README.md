<div align="center">

# SI · Asesoría Financiera

**Sistema de gestión de clientes, préstamos, referidos y comisiones para asesorías financieras.**

![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?logo=alpinedotjs&logoColor=white)
![Estado](https://img.shields.io/badge/estado-frontend_con_datos_demo-F79009)
![Licencia](https://img.shields.io/badge/licencia-MIT-12B76A)

[Visión general](#-visión-general) ·
[Módulos](#-módulos) ·
[Instalación](#-instalación) ·
[Arquitectura](#-arquitectura) ·
[Guía de desarrollo](#-guía-de-desarrollo) ·
[Hoja de ruta](#-hoja-de-ruta)

</div>

---

## 📌 Visión general

**SI · Asesoría Financiera** es una aplicación web para que un equipo de asesores financieros lleve el ciclo completo de cada cliente: desde que llena un formulario de registro hasta que su préstamo es aprobado por un banco y se pagan las comisiones a socios y referidores.

El sistema cubre:

- **Captación:** el asesor genera un enlace único y el cliente completa un formulario público de 6 pasos, sin iniciar sesión.
- **Gestión del cliente:** ficha completa con datos personales, carpetas de documentos, socios asignados, buró de crédito, préstamos y rebajos.
- **Seguimiento de préstamos:** cada solicitud por cliente y banco, con etapas e historial de cambios.
- **Red comercial:** socios, referidos y el cálculo de comisiones pendientes y pagadas.
- **Catálogos y administración:** bancos, machotes (plantillas de documentos), códigos del buró, etapas, estados y usuarios con permisos.

> [!IMPORTANT]
> **Estado actual del proyecto: frontend completo con datos de ejemplo.**
> Todas las pantallas están construidas y funcionan, pero leen sus datos de `app/Demo/DatosDemo.php` en lugar de una base de datos. El backend (modelos, migraciones, controladores y autenticación) es la siguiente fase. Las vistas se diseñaron para **no cambiar** cuando eso ocurra; ver [Conectar el backend real](#conectar-el-backend-real).

---

## 🧩 Módulos

| Módulo | Ruta | Qué permite hacer |
| --- | --- | --- |
| **Dashboard** | `/` | KPIs, gráficos de préstamos por mes y por banco, clientes por etapa, cartera, meta mensual, top de socios, pendientes y alertas del buró. |
| **Clientes** | `/clientes` | Listado con búsqueda y filtros por etapa, socio y referidor. Alta, edición, eliminación y acceso rápido por WhatsApp. |
| **Ficha de cliente** | `/clientes/{id}` | Pestañas de datos, carpetas, préstamos, buró, referidos y rebajos, con historial de socios asignados. |
| **Carpetas** | `/clientes/{id}/carpetas/{carpeta}` | Archivos de cada carpeta del cliente, con zona de carga. |
| **Solicitudes** | `/solicitudes` | Enlaces de registro generados y solicitudes recibidas. Revisión, aprobación, corrección o rechazo. |
| **Préstamos** | `/prestamos` | Seguimiento por cliente y banco, cambio de etapa e historial. |
| **Socios** | `/socios` | Alta y edición de socios que gestionan clientes. |
| **Referidos** | `/referidos` | Personas referidas y su estado (en gestión, convertido, descartado). |
| **Comisiones** | `/comisiones` | Comisiones por pagar, pagadas o canceladas. |
| **Buró de crédito** | `/buro` | Registros del buró por cliente, con nivel de riesgo. |
| **Bancos** | `/bancos` | Catálogo de bancos y sus documentos requeridos. |
| **Machotes** | `/machotes` | Plantillas de documentos por banco. |
| **Configuración** | `/configuracion` | Etapas del proceso y del préstamo, estados internos, códigos CIC y tipos de referidor. |
| **Seguridad y acceso** | `/seguridad` | Usuarios y matriz de permisos. |
| **Login** | `/login` | Pantalla de acceso. |
| **Formulario público** | `/registro/{token}` | Formulario que llena el cliente con el enlace recibido. |

### Formulario de registro del cliente

El asesor genera un enlace desde **Solicitudes**. El cliente lo abre sin iniciar sesión y recorre una bienvenida más seis pasos: cédula (con foto), datos personales, contacto, domicilio, trabajo y revisión final. Al enviar, ve una página de agradecimiento.

Lo que corresponde al asesor (referido, socios, etapa y estado) **no se pregunta al cliente**: se completa al revisar la solicitud.

Para probar los distintos estados del enlace en local:

| URL | Resultado |
| --- | --- |
| `/registro/demo` | Formulario disponible |
| `/registro/usado` | Enlace ya utilizado |
| `/registro/vencido` | Enlace vencido |
| `/registro/anulado` | Enlace anulado |

---

## 🛠 Stack tecnológico

| Capa | Tecnología |
| --- | --- |
| Backend | PHP 8.3+ · Laravel 13 |
| Vistas | Blade con componentes anónimos reutilizables |
| Estilos | Tailwind CSS 4 sobre la plantilla TailAdmin · modo claro y oscuro |
| Interactividad | Alpine.js (stores globales y componentes propios) |
| Gráficos | ApexCharts, cargados por gráfico bajo demanda |
| Build | Vite 8 con `laravel-vite-plugin` |
| Pruebas | PHPUnit 12 |
| Calidad de código | Laravel Pint |
| Fuente | Outfit, servida localmente (sin depender de Google Fonts) |

---

## 🚀 Instalación

### Requisitos

- PHP **8.3** o superior, con las extensiones habituales de Laravel
- [Composer](https://getcomposer.org) 2
- [Node.js](https://nodejs.org) 20.19 o superior y npm
- SQLite (incluido con PHP) para el entorno por defecto

### Puesta en marcha rápida

```bash
git clone https://github.com/HANZEL1213/sistema-financiero.git
cd sistema-financiero

composer setup
```

`composer setup` instala dependencias de PHP y Node, crea el archivo `.env` a partir de `.env.example`, genera la clave de la aplicación, ejecuta las migraciones y compila los assets.

### Ejecutar en desarrollo

```bash
composer dev
```

Si prefieres levantar solo el servidor de PHP:

```bash
php artisan serve
```

Abre <http://localhost:8000>.

> [!NOTE]
> Las pantallas no requieren base de datos para mostrarse, porque usan datos de ejemplo. No hay un login que bloquee el acceso en esta fase: la sesión simulada es **Carlos Rodríguez · Super admin**.

### Comandos útiles

| Comando | Descripción |
| --- | --- |
| `composer dev` | Entorno de desarrollo. |
| `composer test` | Limpia la configuración y ejecuta las pruebas. |
| `php artisan test` | Ejecuta las pruebas de PHPUnit. |
| `vendor/bin/pint` | Aplica el estilo de código del proyecto. |
| `npm run build` | Compila los assets con Vite. |
| `php artisan optimize` | Cachea configuración, rutas, vistas y eventos (recomendado en producción). |

---

## 🏗 Arquitectura

### Estructura del proyecto

```text
sistema-financiero/
├── app/
│   ├── Demo/DatosDemo.php        # Datos de ejemplo que alimentan todas las vistas
│   ├── Providers/                # Comparte $usuario y $contadores con todas las vistas
│   ├── Support/                  # Utilidades: variantes de UI, fusión de clases Tailwind, i18n
│   └── View/Components/          # Componentes de vista con clase
├── config/
│   └── sistema.php               # Marca, menú lateral, paleta de colores y colores por estado
├── public/assets/
│   ├── css/                      # app.css (plantilla) y sistema.css (estilos propios)
│   ├── js/
│   │   ├── sistema/              # stores.js y componentes.js (Alpine)
│   │   ├── modulos/              # JS específico: registro.js, enlaces.js
│   │   └── chunks/               # Gráficos y librerías cargadas bajo demanda
│   ├── fonts/ · images/
├── resources/views/
│   ├── layouts/                  # app (con menú), auth, publico, head, header, sidebar, footer
│   ├── components/               # Biblioteca de componentes: ui/, svg/, formulario/, tabla/, modal/...
│   └── modulos/                  # Una carpeta por módulo, con partials/ y modales/
├── routes/web.php                # Rutas del frontend
└── tests/                        # Pruebas
```

### Flujo de una pantalla

```mermaid
flowchart LR
    R[routes/web.php] -->|datos| D[DatosDemo]
    R -->|view + variables| V[resources/views/modulos/*]
    V --> L[layouts/app]
    L --> S[sidebar · header · footer]
    V --> C[components: ui, tabla, modal, kpi...]
    C --> P[config/sistema.php<br/>paleta y colores]
```

1. Cada ruta de `routes/web.php` obtiene sus datos de `DatosDemo` y abre una vista de `resources/views/modulos`.
2. La vista extiende `layouts.app` y define sus secciones (`titulo`, `contenido`) y, opcionalmente, `@push('modales')` y `@push('scripts')`.
3. Los componentes (`<x-tabla>`, `<x-kpi>`, `<x-modal>`, `<x-etiqueta>`...) mantienen la interfaz consistente.
4. `config/sistema.php` centraliza el menú, la marca y el color de cada etapa o estado.

### Diseño y componentes

- **Modo claro y oscuro**, con preferencia guardada en `localStorage` y sin parpadeo al cargar.
- **Menú lateral** expandible, contraíble y responsivo (se abre como panel en móvil).
- **Modales** controlados desde un store global: `$store.modal.abrir('nuevoCliente', { ... })`.
- **Avisos flotantes** ("Guardado correctamente") mediante `<x-aviso />`.
- **Etiquetas coloreadas** por valor (etapa, estado, comisión, nivel...) a partir de `config/sistema.php`, con una paleta única de seis colores: `azul`, `verde`, `ambar`, `rojo`, `morado` y `gris`.
- **Tablas filtrables** con el componente Alpine `tablaFiltrable`.

---

## 👩‍💻 Guía de desarrollo

### Agregar una opción al menú

Edita `config/sistema.php` → `menu`:

```php
['texto' => 'Reportes', 'ruta' => 'reportes.index', 'activo' => 'reportes.*', 'icono' => 'bar-chart'],
```

El `icono` es el nombre de un componente en `resources/views/components/svg`. Para mostrar un número rojo junto a la opción, agrega `'contador' => 'clave'` y define esa clave en `AppServiceProvider`.

### Crear una vista nueva

```blade
@extends('layouts.app')

@section('titulo', 'Reportes')

@section('contenido')
    {{-- contenido --}}
@endsection

@push('modales')
    {{-- ventanas modales --}}
@endpush
```

### Agregar un color o estado

Añade el valor y su color en `config/sistema.php` → `colores`. Todas las etiquetas, avatares y gráficos que lo usan se actualizan solos.

### Conectar el backend real

Las rutas actuales son funciones que entregan datos de ejemplo. La migración está pensada para no tocar las vistas:

1. Crear los modelos, migraciones y controladores de cada módulo.
2. Reemplazar `DatosDemo::clientes()` (y equivalentes) por consultas reales que devuelvan **los mismos nombres de variable y la misma forma de datos**.
3. Sustituir `View::share('usuario', ...)` en `AppServiceProvider` por `auth()->user()`.
4. Validar el `{token}` de `/registro/{token}` contra la tabla de enlaces (que no esté usado, vencido ni anulado).
5. Mover las rutas a controladores para poder usar `php artisan route:cache`.

---

## 🔒 Producción

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan optimize
```

Antes de publicar:

- `APP_ENV=production` y `APP_DEBUG=false`.
- Usar `php artisan optimize`, que evita la compilación de vistas en la primera visita.
- Servir `/assets` directamente desde Nginx o Apache, con caché largo y compresión.
- El proyecto fuerza HTTPS automáticamente cuando `APP_ENV=production`.

---

## 🗺 Hoja de ruta

- [x] Diseño y maquetación de todas las pantallas
- [x] Formulario público de registro de seis pasos
- [x] Modo claro y oscuro
- [x] Biblioteca de componentes reutilizables
- [ ] Modelos, migraciones y controladores
- [ ] Autenticación y permisos por rol
- [ ] Persistencia de solicitudes y carga real de archivos
- [ ] Generación de documentos a partir de machotes
- [ ] Cálculo automático de comisiones y rebajos
- [ ] Pruebas automatizadas de cada módulo

---

## 🤝 Contribuir

1. Crea una rama desde `main`: `git switch -c feature/nombre-corto`.
2. Mantén el estilo con `vendor/bin/pint` y verifica con `composer test`.
3. Haz commits pequeños y descriptivos.
4. Abre un Pull Request explicando qué cambia y por qué.

## 📄 Licencia

Distribuido bajo la licencia [MIT](https://opensource.org/licenses/MIT).
