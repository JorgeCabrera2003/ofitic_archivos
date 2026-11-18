<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Personal extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'cedula',
        'nombre',
        'apellido',
        'fecnac',
        'gender',
        'telefono',
        'contacto_emergencia',
        'email',
        'ubicacion_fisica',
        'estatus',
        'verified',
        'photo',
        'username',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function setVerificadoAttribute($value)
    {
        $this->attributes['verified'] = $value;

        if ($value == 1) {
            $this->attributes['dia'] = 30;
        } elseif ($value == 0) {
            $this->attributes['dia'] = 0;
        }
    }
    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = strtoupper($value);
    }

    public function setApellidoAttribute($value)
    {
        $this->attributes['apellido'] = strtoupper($value);
    }

    public function setUbicacionFisicaAttribute($value)
    {
        $this->attributes['ubicacion_fisica'] = strtoupper($value);
    }
    // Relación con los pagos
    public function payments()
    {
        return $this->hasMany(Payment::class, 'personal_id', 'cedula');
    }

    // Relación con las asistencias
    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'id_user', 'cedula');
    }

    public function registro()
    {
        return $this->hasMany(Registro::class, 'archivista', 'id');
    }

    /**
     * Obtiene únicamente el primer nombre y el primer apellido.
     */
    public function getNombreCortoAttribute(): string
    {
        $primerNombre = !empty($this->nombre) ? explode(' ', trim($this->nombre))[0] : '';
        $primerApellido = !empty($this->apellido) ? explode(' ', trim($this->apellido))[0] : '';

        return trim("{$primerNombre} {$primerApellido}");
    }

    public function getPrimerNombreAttribute(): string
    {
        return !empty($this->nombre) ? explode(' ', trim($this->nombre))[0] : '';
    }

    public function getPrimerApellidoAttribute(): string
    {
        return !empty($this->apellido) ? explode(' ', trim($this->apellido))[0] : '';
    }
}