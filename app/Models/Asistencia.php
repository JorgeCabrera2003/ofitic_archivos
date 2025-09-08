<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $table = 'asistencias';
    protected $fillable = [
        'id_user',
        'tipo_registro',
        'time_in',
        'time_out',
        'dia',
    ];
    public $timestamps = true;
    public function personal()
    {
        return $this->belongsTo(Personal::class, 'id_user', 'cedula');
    }
}
