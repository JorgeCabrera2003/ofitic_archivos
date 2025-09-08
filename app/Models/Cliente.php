<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    // Definimos los campos que se pueden llenar de manera masiva
    protected $fillable = ['cedula', 'nombre', 'apellido', 'gender','nac','fecnac'];
}
