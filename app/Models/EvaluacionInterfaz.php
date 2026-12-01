<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluacionInterfaz extends Model
{
    use HasFactory;

    protected $table = 'evaluaciones_interfaz';

    protected $fillable = [
        'user_id',
        'prueba_id',
        'aplicativo_id',
        'titulo',
        'url_evaluada',
        'alcance_evaluacion',
        'contexto_usuario',
        'resumen_tecnico',
        'pantallas_capturadas',
        'puntaje_global',
        'puntaje_accesibilidad',
        'evaluacion_discapacidades',
        'matriz_resultados',
        'resumen_ejecutivo',
        'plan_mejoras',
        'prototipo_html',
        'prototipo_justificacion',
        'fuente_ia',
    ];

    protected $casts = [
        'resumen_tecnico' => 'array',
        'pantallas_capturadas' => 'array',
        'evaluacion_discapacidades' => 'array',
        'matriz_resultados' => 'array',
        'prototipo_justificacion' => 'array',
        'puntaje_global' => 'float',
        'puntaje_accesibilidad' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function prueba()
    {
        return $this->belongsTo(PruebaUsabilidad::class, 'prueba_id');
    }

    public function aplicativo()
    {
        return $this->belongsTo(CatAplicativo::class, 'aplicativo_id');
    }

    public function criteriosEvaluados()
    {
        return $this->hasMany(EvaluacionCriterio::class, 'evaluacion_id');
    }
}
