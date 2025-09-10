<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tipo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['nombre'];
    public $timestamps = true;

    // Relación con los registros
    public function registros()
    {
        return $this->hasMany(Registros::class, 'tipo', 'id');
    }
}