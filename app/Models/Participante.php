<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participante extends Model
{
    use HasFactory;

    protected $table = 'participantes';

    protected $fillable = [
        'prueba_id',
        'codigo',
        'perfil',
        'experiencia',
        'edad',
    ];

    protected $casts = [
        'edad' => 'integer',
    ];

    public function prueba()
    {
        return $this->belongsTo(PruebaUsabilidad::class, 'prueba_id');
    }

    public function sesiones()
    {
        return $this->hasMany(Sesion::class, 'participante_id');
    }
}
