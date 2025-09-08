<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archivos_Registro extends Model
{
    use HasFactory;

    // Definimos los campos que se pueden llenar de manera masiva
    protected $fillable = ['registro_id', 'archivo_id', 'estado'];
    public $timestamps = true;

    public function registro()
    {
        return $this->belongsTo(Registros::class, 'registro_id', 'id');
    }
}
