<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Crea la primera cuenta de Super admin si todavía no existe ninguna.
 *
 * Uso:
 *   1. En el .env agrega (sin subir el .env a git):
 *        ADMIN_CORREO=tu@correo.com
 *        ADMIN_CLAVE=una-clave-larga-y-unica
 *   2. php artisan db:seed
 *
 * Si no pones ADMIN_CLAVE, se genera una al azar y se muestra UNA sola vez en la consola.
 * Nunca escribas contraseñas dentro de este archivo: se sube al repositorio.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Primero los bancos: deben agregarse aunque el Super admin ya exista.
        $this->call(BancosSeeder::class);

        if(Usuario::where('rol', 'super_admin')->exists()) {
            $this->command->info('Ya existe un Super admin. No se crea otro.');

            return;
        }

        $correo = env('ADMIN_CORREO');
        if (! $correo) {
            $this->command->error('Falta ADMIN_CORREO en el .env.');

            return;
        }

        $clave = env('ADMIN_CLAVE') ?: Str::password(16, symbols: false);

        Usuario::crearCuenta([
            'correo'    => $correo,
            'nombre'    => 'Administrador',
            'apellidos' => 'Principal',
            'activo'    => true,
        ], 'super_admin', $clave);

        $this->command->info("Super admin creado: {$correo}");
        if (! env('ADMIN_CLAVE')) {
            $this->command->warn("Contraseña generada (guárdala, no se vuelve a mostrar): {$clave}");
        }
    }
}
