<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Observacion extends Model
{
    use HasFactory;

    protected $table = 'observaciones';

    protected $fillable = [
        'sesion_id',
        'severidad_id',
        'exito',
        'eficacia',
        'eficiencia',
        'satisfaccion',
        'tiempo_seg',
        'errores',
        'comentarios',
        'problema_detectado',
        'mejora_propuesta',
    ];

    protected $casts = [
        'eficacia' => 'integer',
        'eficiencia' => 'integer',
        'satisfaccion' => 'decimal:1',
        'tiempo_seg' => 'integer',
        'errores' => 'integer',
    ];

    public function sesion()
    {
        return $this->belongsTo(Sesion::class, 'sesion_id');
    }

    public function severidad()
    {
        return $this->belongsTo(CatSeveridad::class, 'severidad_id');
    }
}
