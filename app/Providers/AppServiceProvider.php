<?php

namespace App\Providers;

use App\Demo\DatosDemo;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Forzar HTTPS en producción
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        // Bitácora automática: estos modelos anotan cada creación, cambio y eliminación.
        foreach ([
            \App\Models\Usuario::class, \App\Models\Cliente::class, \App\Models\ClientePerfil::class,
            \App\Models\ClienteColaborador::class, \App\Models\ClienteBuro::class, \App\Models\Prestamo::class,
            \App\Models\PrestamoRebajo::class, \App\Models\Comision::class, \App\Models\Banco::class,
            \App\Models\BancoDocumento::class, \App\Models\Machote::class, \App\Models\EtapaPrestamo::class, \App\Models\EstadoCliente::class,
            \App\Models\EnlaceRegistro::class, \App\Models\Configuracion::class,
        ] as $modelo) {
            $modelo::observe(\App\Observers\AuditoriaObserver::class);
        }

        // Usuario con sesión iniciada, disponible en las vistas con menú como $usuario
        // (nombre, correo y rol). Se arma al dibujar la vista, porque al arrancar
        // la app la sesión todavía no está leída.
        View::composer(['layouts.header', 'layouts.sidebar', 'modulos.dashboard.partials.bienvenida'], function ($vista) {
            $vista->with('usuario', auth()->user()?->paraVista() ?? ['nombre' => '', 'correo' => '', 'rol' => '']);
        });

        // Máximo que se puede subir, para las vistas que lo muestran o lo controlan.
        View::composer(
            ['layouts.app', 'modulos.bancos.modales.documento', 'modulos.machotes.modales.formulario'],
            fn ($vista) => $vista->with('maxMb', \App\Models\Archivo::maximoMb())
        );

        // Números que se muestran en el menú lateral (ej. solicitudes por revisar)
        // Por ahora de ejemplo; luego: Cliente::sinFiltroVisible()->where('estado_id', Cliente::ESTADO_POR_REVISAR)->count()
        View::share('contadores', [
            'solicitudes' => count(DatosDemo::solicitudes()),
        ]);
    }
}
