<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

/**
 * Cuenta que inicia sesión (tabla `usuarios`). Tres roles: super_admin, socio y ejecutivo.
 * PENDIENTE: todavía no está definido qué puede ver o hacer cada rol; por ahora todos ven todo.
 * Cuando se defina, se aplica con ->middleware('rol:...') en las rutas.
 *
 * Laravel espera "users/email/password"; aquí es "usuarios/correo/password_hash",
 * por eso se indica abajo (ver base-de-datos/CONEXION-LARAVEL.md).
 */
class Usuario extends Authenticatable
{
    protected $table = 'usuarios';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    const ROLES = [
        'super_admin' => 'Super admin',
        'socio'       => 'Socio',
        'ejecutivo'   => 'Ejecutivo',
    ];

    /*
     * Campos que se pueden llenar desde un formulario.
     * OJO: "rol" y "password_hash" NO están aquí a propósito. Así un formulario
     * nunca puede cambiarle el rol a alguien (REQ-003). Para eso se usa
     * Usuario::crearCuenta() o se asigna $usuario->rol = '...' en el código
     * que ya comprobó que quien lo hace es Super admin.
     */
    protected $fillable = ['correo', 'nombre', 'apellidos', 'telefono', 'cedula', 'activo'];

    protected $hidden = ['password_hash'];

    protected function casts(): array
    {
        return [
            'activo'          => 'boolean',
            'bloqueado_hasta' => 'datetime',
            'ultimo_acceso'   => 'datetime',
        ];
    }

    /* ---------- Adaptación para que Laravel inicie sesión con esta tabla ---------- */

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    /** La tabla no tiene columna remember_token, así que no se usa "recordarme". */
    public function getRememberTokenName()
    {
        return '';
    }

    /* ---------- Crear cuentas ---------- */

    /** Crea una cuenta con la contraseña cifrada. Uso: Usuario::crearCuenta([...], 'socio', 'ClaveInicial123') */
    public static function crearCuenta(array $datos, string $rol, string $clave): self
    {
        $usuario = new self($datos);
        $usuario->rol = $rol;
        $usuario->password_hash = Hash::make($clave);
        $usuario->save();

        return $usuario;
    }

    /** El correo se guarda siempre limpio y en minúsculas (la base lo trata como único sin importar mayúsculas). */
    public function setCorreoAttribute(string $valor): void
    {
        $this->attributes['correo'] = mb_strtolower(trim($valor));
    }

    /* ---------- Preguntas de rol (más legible que comparar textos en todos lados) ---------- */

    public function esSuperAdmin(): bool
    {
        return $this->rol === 'super_admin';
    }

    public function esSocio(): bool
    {
        return $this->rol === 'socio';
    }

    public function esEjecutivo(): bool
    {
        return $this->rol === 'ejecutivo';
    }

    public function nombreCompleto(): string
    {
        return trim($this->nombre . ' ' . $this->apellidos);
    }

    public function etiquetaRol(): string
    {
        return self::ROLES[$this->rol] ?? $this->rol;
    }

    /** Mismo formato que usaban las vistas con DatosDemo::usuario(). */
    public function paraVista(): array
    {
        return [
            'nombre' => $this->nombreCompleto(),
            'correo' => $this->correo,
            'rol'    => $this->etiquetaRol(),
        ];
    }

    /* ---------- Relaciones ---------- */

    /** Clientes que tiene asignados (solo asignaciones vigentes). */
    public function asignaciones()
    {
        return $this->hasMany(ClienteColaborador::class, 'usuario_id')->where('activo', true);
    }
}
