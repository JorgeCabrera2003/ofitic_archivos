<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registros extends Model
{
    use HasFactory;

    // Definimos los campos que se pueden llenar de manera masiva
    protected $fillable = ['archivista', 'nro_registro', 'descripcion','observacion','oficina', 'tipo'];
    public $timestamps = true;

    public function personal()
    {
        return $this->belongsTo(Personal::class, 'archivista', 'cedula');
    }

    public function ubicacion()
    {
        return $this->belongsTo(Job::class, 'oficina', 'id');
    }

    public function tipo_archivo()
    {
        return $this->belongsTo(Tipo::class, 'tipo', 'id');
    }

    // Relación con los archivos adjuntos (ordenados por ID correlativo)
    public function archivos()
    {
        return $this->hasMany(ArchivosRegistro::class, 'registro_id', 'id')->orderBy('id', 'asc');
    }
}
