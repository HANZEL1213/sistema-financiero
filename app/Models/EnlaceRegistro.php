<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Enlace de un solo uso para que el cliente llene su formulario sin iniciar sesión
 * (tabla `enlaces_registro`).
 *
 * SEGURIDAD: el enlace completo nunca se guarda, solo su "hash" (huella). Si alguien
 * leyera la base de datos no podría armar enlaces válidos.
 *   [$token, $hash] = EnlaceRegistro::nuevoToken();   // $token va en el enlace; $hash en la base
 *   $enlace = EnlaceRegistro::porToken($tokenDeLaUrl); // null si no existe
 */
class EnlaceRegistro extends Model
{
    protected $table = 'enlaces_registro';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = null;

    protected $fillable = [
        'cliente_id', 'token_hash', 'para_quien', 'whatsapp', 'generado_por',
        'estado', 'vence_en', 'abierto_en', 'paso_actual', 'enviado_en',
        'secciones_a_corregir', 'mensaje_correccion',
    ];

    protected function casts(): array
    {
        return [
            'vence_en'   => 'datetime',
            'abierto_en' => 'datetime',
            'enviado_en' => 'datetime',
        ];
    }

    /** Token aleatorio de 64 caracteres (256 bits) imposible de adivinar, y su huella. */
    public static function nuevoToken(): array
    {
        $token = bin2hex(random_bytes(32));

        return [$token, self::huella($token)];
    }

    public static function huella(string $token): string
    {
        return hash('sha256', $token);
    }

    public static function porToken(string $token): ?self
    {
        return static::where('token_hash', self::huella($token))->first();
    }

    public function vencido(): bool
    {
        return $this->vence_en->isPast();
    }

    /** true si todavía se puede usar: activo, no vencido y sin enviar. */
    public function disponible(): bool
    {
        return $this->estado === 'activo' && ! $this->vencido() && $this->enviado_en === null;
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function generadoPor()
    {
        return $this->belongsTo(Usuario::class, 'generado_por');
    }
}
