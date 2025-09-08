<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registros extends Model
{
    use HasFactory;

    // Definimos los campos que se pueden llenar de manera masiva
    protected $fillable = ['archivista', 'nro_registro', 'descripcion', 'oficina', 'tipo'];
    public $timestamps = true;

    public function personal()
    {
        return $this->belongsTo(Personal::class, 'archivista', 'cedula');
    }

    public function oficina()
    {
        return $this->belongsTo(Job::class, 'oficina', 'id');
    }

    public function tipo()
    {
        return $this->belongsTo(Tipo::class, 'tipo', 'id');
    }

    // Relación con las asistencias
    public function archivo()
    {
        return $this->hasMany(Archivos_Registro::class, 'registro_id', 'cedula');
    }
}
