<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ArchivosRegistro extends Model
{
    use HasFactory;
    
    protected $table = 'archivos_registro';

    protected $fillable = [
        'registro_id', 
        'archivo_id', 
        'nombre_original', 
        'fecha_documento',
        'estado'
    ];

    public $timestamps = true;

    protected $casts = [
        'fecha_documento' => 'date',
    ];

    protected $appends = [
        'fecha_documento_formateada',
        'fecha_registro_formateada',
    ];

    public function registro()
    {
        return $this->belongsTo(Registros::class, 'registro_id', 'id');
    }

    /**
     * Fecha en que se creó/emitió el documento específico.
     */
    public function getFechaDocumentoFormateadaAttribute(): string
    {
        if ($this->fecha_documento) {
            return Carbon::parse($this->fecha_documento)->format('d/m/Y');
        }
        return $this->created_at ? $this->created_at->format('d/m/Y') : 'N/A';
    }

    /**
     * Fecha en que el archivo fue subido al sistema.
     */
    public function getFechaRegistroFormateadaAttribute(): string
    {
        return $this->created_at ? $this->created_at->format('d/m/Y H:i') : 'N/A';
    }
}
