<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Teléfonos del cliente (tabla `cliente_telefonos`). Van aparte para poder ocultarlos al Socio. */
class ClienteTelefono extends Model
{
    protected $table = 'cliente_telefonos';
    public $timestamps = false;

    protected $fillable = ['cliente_id', 'tipo', 'numero'];

    /** Se guarda solo con dígitos; al mostrarlo se le da formato. */
    public function setNumeroAttribute(string $valor): void
    {
        $this->attributes['numero'] = preg_replace('/\D/', '', $valor);
    }

    /** 88888888 → 8888-8888 */
    public function formateado(): string
    {
        return strlen($this->numero) === 8 ? substr($this->numero, 0, 4) . '-' . substr($this->numero, 4) : $this->numero;
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
}
