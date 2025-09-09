<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipo extends Model
{
    use HasFactory;

    // Definimos los campos que se pueden llenar de manera masiva
    protected $fillable = ['nombre'];
    public $timestamps = true;

    public function registro()
    {
        return $this->hasMany(Registros::class, 'tipo', 'id');
    }

}
