<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArchivosRegistro extends Model
{
    use HasFactory;
    
    protected $table = 'archivos_registro'; // ← ESTA LÍNEA ES CRUCIAL

    // Definimos los campos que se pueden llenar de manera masiva
    protected $fillable = ['registro_id', 'archivo_id', 'nombre_original', 'estado'];
    public $timestamps = true;

    public function registro()
    {
        return $this->belongsTo(Registros::class, 'registro_id', 'id');
    }
}
