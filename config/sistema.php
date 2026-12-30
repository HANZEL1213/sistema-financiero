<?php

/*
|--------------------------------------------------------------------------
| Configuración visual del sistema
|--------------------------------------------------------------------------
| - marca:   nombre que se muestra en el menú y en el login.
| - menu:    opciones del menú lateral (grupo → opciones).
|            'ruta'   = nombre de la ruta en routes/web.php
|            'activo' = patrón para marcarla como activa (ej. clientes.*)
|            'icono'  = componente de resources/views/components/svg
|            'contador' = (opcional) número rojo al lado, viene de $contadores
|                         (ver AppServiceProvider)
| - colores: color de cada etiqueta según su valor.
|            Colores disponibles: azul, verde, ambar, rojo, morado, gris.
*/

return [

    /*
    | Optimizaciones de carga (se apagan desde .env si algo falla):
    |   SISTEMA_CSS_MIN=false   usa el CSS original (app.css) en vez de app.min.css
    |   SISTEMA_PRECARGA=false  apaga la precarga de páginas al pasar el mouse
    */
    'css_min'  => env('SISTEMA_CSS_MIN', true),
    'precarga' => env('SISTEMA_PRECARGA', true),

    // Interruptor del inicio de sesión (solo para desarrollar). LOGIN_ACTIVO=false en el .env
    // deja entrar a todas las pantallas sin login. En producción se ignora (ver AccesoSistema).
    'login_activo' => env('LOGIN_ACTIVO', true),

    'marca' => [
        'sigla'  => 'SI',
        'nombre' => 'Asesoría Financiera',
        'lema'   => 'Gestión de clientes, referidos y comisiones',
        'whatsapp' => '8888-0000',   // teléfono de contacto que ve el cliente en el formulario
    ],

    'menu' => [
        'Principal' => [
            ['texto' => 'Dashboard',  'ruta' => 'dashboard',          'activo' => 'dashboard',     'icono' => 'grid'],
            ['texto' => 'Clientes',   'ruta' => 'clientes.index',     'activo' => 'clientes.*',    'icono' => 'users'],
            ['texto' => 'Solicitudes', 'ruta' => 'solicitudes.index', 'activo' => 'solicitudes.*', 'icono' => 'envelope', 'contador' => 'solicitudes'],
            ['texto' => 'Préstamos',  'ruta' => 'prestamos.index',    'activo' => 'prestamos.*',   'icono' => 'credit-card'],
            ['texto' => 'Socios',     'ruta' => 'socios.index',       'activo' => 'socios.*',      'icono' => 'user-circle'],
            ['texto' => 'Referidos',  'ruta' => 'referidos.index',    'activo' => 'referidos.*',   'icono' => 'link'],
            ['texto' => 'Comisiones', 'ruta' => 'comisiones.index',   'activo' => 'comisiones.*',  'icono' => 'coins'],
        ],
        'Catálogos' => [
            ['texto' => 'Buró de crédito', 'ruta' => 'buro.index',     'activo' => 'buro.*',      'icono' => 'bar-chart'],
            ['texto' => 'Bancos',          'ruta' => 'bancos.index',   'activo' => 'bancos.*',    'icono' => 'bank'],
            ['texto' => 'Machotes',        'ruta' => 'machotes.index', 'activo' => 'machotes.*',  'icono' => 'page'],
        ],
        'Administración' => [
            ['texto' => 'Configuración',       'ruta' => 'configuracion.index', 'activo' => 'configuracion.*', 'icono' => 'gear'],
            ['texto' => 'Seguridad y acceso',  'ruta' => 'seguridad.index',     'activo' => 'seguridad.*',     'icono' => 'key'],
        ],
    ],

    /*
    | Paleta: clases de Tailwind de cada color. La usan las etiquetas,
    | KPIs, avatares, barras y notas, para que todo combine.
    */
    'paleta' => [
        'azul'   => ['suave' => 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',   'solido' => 'bg-brand-500',  'texto' => 'text-brand-600 dark:text-brand-400',   'punto' => 'bg-brand-500',  'borde' => 'border-brand-200 dark:border-brand-500/30'],
        'verde'  => ['suave' => 'bg-green-50 text-green-700 dark:bg-green-500/15 dark:text-green-400',   'solido' => 'bg-green-500',  'texto' => 'text-green-600 dark:text-green-400',   'punto' => 'bg-green-500',  'borde' => 'border-green-200 dark:border-green-500/30'],
        'ambar'  => ['suave' => 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400',   'solido' => 'bg-amber-500',  'texto' => 'text-amber-600 dark:text-amber-400',   'punto' => 'bg-amber-500',  'borde' => 'border-amber-200 dark:border-amber-500/30'],
        'rojo'   => ['suave' => 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-400',           'solido' => 'bg-red-500',    'texto' => 'text-red-600 dark:text-red-400',       'punto' => 'bg-red-500',    'borde' => 'border-red-200 dark:border-red-500/30'],
        'morado' => ['suave' => 'bg-violet-50 text-violet-700 dark:bg-violet-500/15 dark:text-violet-400', 'solido' => 'bg-violet-500', 'texto' => 'text-violet-600 dark:text-violet-400', 'punto' => 'bg-violet-500', 'borde' => 'border-violet-200 dark:border-violet-500/30'],
        'celeste' => ['suave' => 'bg-sky-50 text-sky-700 dark:bg-sky-500/15 dark:text-sky-400',         'solido' => 'bg-sky-500',    'texto' => 'text-sky-600 dark:text-sky-400',       'punto' => 'bg-sky-500',    'borde' => 'border-sky-200 dark:border-sky-500/30'],
        'gris'   => ['suave' => 'bg-gray-100 text-gray-700 dark:bg-white/10 dark:text-gray-300',         'solido' => 'bg-gray-400',   'texto' => 'text-gray-600 dark:text-gray-400',     'punto' => 'bg-gray-400',   'borde' => 'border-gray-200 dark:border-gray-700'],
    ],

    /*
    | Mismo color en hexadecimal, para los gráficos (ApexCharts).
    */
    'hex' => [
        'azul' => '#465FFF', 'verde' => '#12B76A', 'ambar' => '#F79009',
        'rojo' => '#F04438', 'morado' => '#7A5AF8', 'gris' => '#98A2B3', 'celeste' => '#0BA5EC',
    ],

    'colores' => [
        'etapa' => [
            'Análisis'    => 'azul',
            'Aprobación'  => 'ambar',
            'Aprobado'    => 'verde',
            'No aprobado' => 'rojo',
        ],
        'estado' => [
            'Apto'        => 'verde',
            'En revisión' => 'ambar',
            'No apto'     => 'rojo',
            'Sin definir' => 'gris',
        ],
        'referido' => [
            'En gestión' => 'ambar',
            'Convertido' => 'verde',
            'Descartado' => 'gris',
        ],
        'comision' => [
            'Pagada'    => 'verde',
            'Pendiente' => 'ambar',
            'Cancelada' => 'rojo',
        ],
        'nivel' => [
            'Bajo'  => 'verde',
            'Medio' => 'ambar',
            'Alto'  => 'rojo',
        ],
        'tipoReferidor' => [
            'Cliente' => 'azul',
            'Socio'   => 'morado',
            'Externo' => 'gris',
        ],
        'enlace' => [
            'Pendiente'   => 'gris',
            'En progreso' => 'azul',
            'Enviado'     => 'morado',
            'Usado'       => 'verde',
            'Vencido'     => 'ambar',
            'Anulado'     => 'rojo',
        ],
        'solicitud' => [
            'Por revisar'       => 'ambar',
            'Corrección pedida' => 'azul',
            'Aprobada'          => 'verde',
            'Rechazada'         => 'rojo',
        ],
        'cuenta' => [
            'Activa'   => 'verde',
            'Inactiva' => 'gris',
        ],
    ],

];
