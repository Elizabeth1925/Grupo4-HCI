<?php

namespace Database\Seeders;

use App\Models\CatAplicativo;
use App\Models\CatEstadoHallazgo;
use App\Models\CatEstadoPrueba;
use App\Models\CatMetodo;
use App\Models\CatPrioridad;
use App\Models\CatSeveridad;
use Illuminate\Database\Seeder;

class CatalogoSeeder extends Seeder
{
    public function run()
    {
        $metodos = [
            'Prueba de usabilidad moderada',
            'Prueba de usabilidad no moderada',
            'Evaluación heurística',
            'Think-Aloud (Pensar en voz alta)',
            'Test A/B',
        ];
        foreach ($metodos as $nombre) {
            CatMetodo::firstOrCreate(['nombre' => $nombre]);
        }

        $estadosPrueba = [
            'Planificada',
            'En curso',
            'Completada',
            'Cancelada',
        ];
        foreach ($estadosPrueba as $nombre) {
            CatEstadoPrueba::firstOrCreate(['nombre' => $nombre]);
        }

        $aplicativos = [
            ['nombre' => 'Sistema Base (Antes)', 'url' => null],
            ['nombre' => 'Prototipo Rediseñado (Después)', 'url' => null],
        ];
        foreach ($aplicativos as $app) {
            CatAplicativo::firstOrCreate(['nombre' => $app['nombre']], ['url' => $app['url']]);
        }

        $severidades = [
            'Baja',
            'Media',
            'Alta',
            'Crítica',
        ];
        foreach ($severidades as $nombre) {
            CatSeveridad::firstOrCreate(['nombre' => $nombre]);
        }

        $prioridades = [
            'Baja',
            'Media',
            'Alta',
            'Crítica',
        ];
        foreach ($prioridades as $nombre) {
            CatPrioridad::firstOrCreate(['nombre' => $nombre]);
        }

        $estadosHallazgo = [
            'Abierto',
            'En progreso',
            'En revisión',
            'Resuelto',
            'Descartado',
        ];
        foreach ($estadosHallazgo as $nombre) {
            CatEstadoHallazgo::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
