<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['nombre', 'es_gobernacion'];
    public $timestamps = true;

    protected $casts = [
        'es_gobernacion' => 'boolean',
    ];

    // Relación con los registros
    public function registros()
    {
        return $this->hasMany(Registros::class, 'job', 'id');
    }
}