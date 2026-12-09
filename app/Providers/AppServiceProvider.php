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

        // Usuario con sesión iniciada, disponible en todas las vistas como $usuario
        // (por ahora es de ejemplo; luego será auth()->user()).
        View::share('usuario', DatosDemo::usuario());

        // Números que se muestran en el menú lateral (ej. solicitudes por revisar)
        View::share('contadores', [
            'solicitudes' => count(DatosDemo::solicitudes()),
        ]);
    }
}
