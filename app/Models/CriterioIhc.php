<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CriterioIhc extends Model
{
    use HasFactory;

    protected $table = 'criterios_ihc';

    protected $fillable = [
        'marco_ihc_id',
        'codigo',
        'nombre',
        'descripcion',
        'guia_evaluacion',
        'discapacidad_impactada',
        'orden',
    ];

    public function marco()
    {
        return $this->belongsTo(MarcoIhc::class, 'marco_ihc_id');
    }

    public function evaluacionCriterios()
    {
        return $this->hasMany(EvaluacionCriterio::class, 'criterio_ihc_id');
    }

    public function hallazgos()
    {
        return $this->hasMany(Hallazgo::class, 'criterio_ihc_id');
    }
}
