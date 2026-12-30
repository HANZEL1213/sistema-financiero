<?php

namespace Database\Seeders;

use App\Models\Banco;
use Illuminate\Database\Seeder;

/**
 * Agrega los bancos iniciales, solo si la tabla está vacía. Así, correrlo otra vez
 * no duplica ni deshace los cambios hechos desde el sistema.
 *
 * Uso: php artisan db:seed --class=BancosSeeder
 *
 * Los demás catálogos (etapas, estados, buró) los carga base-de-datos/schema.sql.
 */
class BancosSeeder extends Seeder
{
    public function run(): void
    {
        if (Banco::exists()) {
            return;
        }

        Banco::create(['nombre' => 'BAC Credomatic', 'siglas' => 'BAC', 'tipo' => 'banco']);
        Banco::create(['nombre' => 'Banco Nacional', 'siglas' => 'BN', 'tipo' => 'banco']);
        Banco::create(['nombre' => 'Banco de Costa Rica', 'siglas' => 'BCR', 'tipo' => 'banco']);
        Banco::create(['nombre' => 'Banco Popular', 'siglas' => 'BP', 'tipo' => 'banco']);
        Banco::create(['nombre' => 'Coopealianza', 'tipo' => 'cooperativa']);
    }
}
