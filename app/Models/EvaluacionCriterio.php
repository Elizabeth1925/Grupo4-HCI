<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluacionCriterio extends Model
{
    use HasFactory;

    protected $table = 'evaluacion_criterios';

    protected $fillable = [
        'evaluacion_id',
        'criterio_ihc_id',
        'tarea_id',
        'puntaje',
        'cumplimiento',
        'evidencia',
        'mejora_propuesta',
        'aplica_discapacidad',
    ];

    protected $casts = [
        'puntaje' => 'integer',
        'aplica_discapacidad' => 'boolean',
    ];

    public function evaluacion()
    {
        return $this->belongsTo(EvaluacionInterfaz::class, 'evaluacion_id');
    }

    public function criterio()
    {
        return $this->belongsTo(CriterioIhc::class, 'criterio_ihc_id');
    }

    public function tarea()
    {
        return $this->belongsTo(Tarea::class, 'tarea_id');
    }
}
