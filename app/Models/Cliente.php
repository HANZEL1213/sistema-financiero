<?php

namespace App\Models;

use App\Models\Scopes\ClienteVisibleScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Cliente del asesor (tabla `clientes`).
 *
 * - La lista normal NO incluye a las solicitudes (por revisar o con corrección pedida)
 *   ni a los desactivados: eso lo hace ClienteVisibleScope. Para verlos (bandeja
 *   de Solicitudes) se usa Cliente::sinFiltroVisible().
 * - `codigo` (CL-0001) y `version` los calcula la base de datos: no se escriben.
 */
class Cliente extends Model
{
    protected $table = 'clientes';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    /* Clasificación por defecto (id fijo en la base) */
    const ESTADO_SIN_DEFINIR = 1;

    /* Valores de la columna `registro`: en qué paso va el cliente */
    const POR_REVISAR       = 'por_revisar';
    const CORRECCION_PEDIDA = 'correccion_pedida';
    const APROBADO          = 'aprobado';
    const RECHAZADO         = 'rechazado';

    protected $fillable = [
        'nombre', 'apellidos', 'cedula', 'correo', 'estado_id', 'registro', 'activo',
        'referidor_usuario_id', 'referidor_cliente_id', 'referidor_externo_id',
        'origen', 'creado_por',
    ];

    protected function casts(): array
    {
        return [
            'activo'       => 'boolean',
            'estado_desde' => 'datetime',
            'registro_desde' => 'datetime',
            'version'      => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new ClienteVisibleScope());
    }

    /** Todos los clientes, incluidos los que están en revisión o desactivados. */
    public static function sinFiltroVisible(): Builder
    {
        return static::withoutGlobalScope(ClienteVisibleScope::class);
    }

    /* ---------- Búsqueda ---------- */

    /**
     * Búsqueda por nombre, apellidos, cédula o teléfono (sin importar tildes ni mayúsculas).
     * PENDIENTE (cuando se defina qué ve cada rol): el socio no debe encontrar clientes por teléfono (REQ-004).
     */
    public function scopeBuscar(Builder $consulta, string $texto): Builder
    {
        $texto = trim($texto);
        if ($texto === '') {
            return $consulta;
        }

        return $consulta->where(function ($q) use ($texto) {
            $q->whereRaw("f_unaccent(lower(nombre || ' ' || coalesce(apellidos, ''))) like f_unaccent(lower(?))", ['%' . $texto . '%'])
              ->orWhere('cedula', 'like', '%' . $texto . '%');

            $digitos = preg_replace('/\D/', '', $texto);
            if ($digitos !== '') {
                $q->orWhereHas('telefonos', fn ($t) => $t->where('numero', 'like', '%' . $digitos . '%'));
            }
        });
    }

    public function nombreCompleto(): string
    {
        return trim($this->nombre . ' ' . $this->apellidos);
    }

    /** Quién lo refirió: devuelve el usuario, cliente o persona externa (o null si nadie). */
    public function getReferidorAttribute()
    {
        return $this->referidorUsuario ?? $this->referidorCliente ?? $this->referidorExterno;
    }

    /* ---------- Relaciones ---------- */

    public function estado()
    {
        return $this->belongsTo(EstadoCliente::class, 'estado_id');
    }

    public function perfil()
    {
        return $this->hasOne(ClientePerfil::class, 'cliente_id');
    }

    public function telefonos()
    {
        return $this->hasMany(ClienteTelefono::class, 'cliente_id');
    }

    public function buro()
    {
        return $this->hasOne(ClienteBuro::class, 'cliente_id');
    }

    public function colaboradores()
    {
        return $this->hasMany(ClienteColaborador::class, 'cliente_id');
    }

    public function carpetas()
    {
        return $this->hasMany(ClienteCarpeta::class, 'cliente_id');
    }

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'cliente_id');
    }

    public function comisiones()
    {
        return $this->hasMany(Comision::class, 'cliente_id');
    }

    public function enlaces()
    {
        return $this->hasMany(EnlaceRegistro::class, 'cliente_id');
    }

    public function referidorUsuario()
    {
        return $this->belongsTo(Usuario::class, 'referidor_usuario_id');
    }

    public function referidorCliente()
    {
        return $this->belongsTo(Cliente::class, 'referidor_cliente_id');
    }

    public function referidorExterno()
    {
        return $this->belongsTo(ReferidorExterno::class, 'referidor_externo_id');
    }
}
