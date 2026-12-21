<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Datos ampliados del cliente, uno por cliente (tabla `cliente_perfil`). */
class ClientePerfil extends Model
{
    protected $table = 'cliente_perfil';
    protected $primaryKey = 'cliente_id';
    public $incrementing = false;

    const CREATED_AT = null;
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'fecha_nacimiento', 'estado_civil', 'direccion', 'provincia', 'canton', 'distrito', 'otras_senas',
        'casa_propia', 'anos_en_domicilio', 'vehiculo_propio', 'grado_academico', 'profesion',
        'tipo_ingreso', 'lugar_trabajo', 'actividad_empresa', 'direccion_trabajo',
        'ingreso_bruto', 'ingreso_neto', 'banco_salario', 'recibe_salario_bcr', 'traslada_salario_bcr', 'nota',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento'     => 'date',
            'casa_propia'          => 'boolean',
            'vehiculo_propio'      => 'boolean',
            'recibe_salario_bcr'   => 'boolean',
            'traslada_salario_bcr' => 'boolean',
            'ingreso_bruto'        => 'decimal:2',
            'ingreso_neto'         => 'decimal:2',
        ];
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
}
