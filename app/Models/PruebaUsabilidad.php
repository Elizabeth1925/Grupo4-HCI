<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PruebaUsabilidad extends Model
{
    use HasFactory;

    protected $table = 'pruebas_usabilidad';

    protected $fillable = [
        'user_id',
        'metodo_id',
        'estado_id',
        'nombre',
        'producto',
        'modulo',
        'objetivo',
        'perfil_usuarios',
        'fecha',
        'lugar',
        'duracion',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function metodo()
    {
        return $this->belongsTo(CatMetodo::class, 'metodo_id');
    }

    public function estado()
    {
        return $this->belongsTo(CatEstadoPrueba::class, 'estado_id');
    }

    public function tareas()
    {
        return $this->hasMany(Tarea::class, 'prueba_id');
    }

    public function participantes()
    {
        return $this->hasMany(Participante::class, 'prueba_id');
    }

    public function sesiones()
    {
        return $this->hasMany(Sesion::class, 'prueba_id');
    }

    public function hallazgos()
    {
        return $this->hasMany(Hallazgo::class, 'prueba_id');
    }
}
