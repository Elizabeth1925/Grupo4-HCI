<?php

namespace Tests\Feature;

use App\Models\CatAplicativo;
use App\Models\CatEstadoHallazgo;
use App\Models\CatEstadoPrueba;
use App\Models\CatMetodo;
use App\Models\CatPrioridad;
use App\Models\CatSeveridad;
use App\Models\Hallazgo;
use App\Models\Observacion;
use App\Models\Participante;
use App\Models\PruebaUsabilidad;
use App\Models\Sesion;
use App\Models\Tarea;
use App\Models\User;
use Database\Seeders\CatalogoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Sprint4FlujoPrincipalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogoSeeder::class);
    }

    public function test_invitados_son_redirigidos_en_rutas_de_sprint_4()
    {
        $this->get('/sesiones')->assertRedirect('/login');
        $this->get('/observaciones')->assertRedirect('/login');
        $this->get('/hallazgos')->assertRedirect('/login');
    }

    public function test_validaciones_de_flujo_principal_en_sesiones_y_endpoint_dependencias()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $metodo = CatMetodo::first();
        $estado = CatEstadoPrueba::first();
        $app = CatAplicativo::first();

        $pruebaA = PruebaUsabilidad::create([
            'user_id' => $user->id,
            'metodo_id' => $metodo->id,
            'estado_id' => $estado->id,
            'nombre' => 'Plan A',
            'producto' => 'Sistema A',
            'objetivo' => 'Evaluar el flujo principal del sistema A.',
        ]);

        $pruebaB = PruebaUsabilidad::create([
            'user_id' => $user->id,
            'metodo_id' => $metodo->id,
            'estado_id' => $estado->id,
            'nombre' => 'Plan B',
            'producto' => 'Sistema B',
            'objetivo' => 'Evaluar el flujo principal del sistema B.',
        ]);

        $partA = Participante::create(['prueba_id' => $pruebaA->id, 'codigo' => 'P1', 'perfil' => 'Estudiante']);
        $tareaA = Tarea::create(['prueba_id' => $pruebaA->id, 'codigo' => 'T1', 'nombre' => 'Login', 'escenario' => 'Iniciar sesión']);
        $tareaB = Tarea::create(['prueba_id' => $pruebaB->id, 'codigo' => 'T1', 'nombre' => 'Otro', 'escenario' => 'Otra tarea']);

        // Endpoint JSON de dependencias
        $this->getJson(route('pruebas.dependencias', $pruebaA))
            ->assertOk()
            ->assertJsonCount(1, 'participantes')
            ->assertJsonCount(1, 'tareas')
            ->assertJsonPath('participantes.0.codigo', 'P1')
            ->assertJsonPath('tareas.0.codigo', 'T1');

        // Rechaza cruzar tarea del Plan B dentro de una sesión del Plan A
        $this->post(route('sesiones.store'), [
            'prueba_id' => $pruebaA->id,
            'participante_id' => $partA->id,
            'tarea_id' => $tareaB->id,
            'aplicativo_id' => $app->id,
            'fecha_sesion' => '2026-10-28 10:00:00',
        ])->assertSessionHasErrors('tarea_id');

        // Crea sesión válida y redirige a capturar observación cuando se solicita
        $this->post(route('sesiones.store'), [
            'prueba_id' => $pruebaA->id,
            'participante_id' => $partA->id,
            'tarea_id' => $tareaA->id,
            'aplicativo_id' => $app->id,
            'fecha_sesion' => '2026-10-28 10:00:00',
            'redirect_to_observacion' => 1,
        ])->assertRedirect(route('observaciones.create', ['sesion_id' => Sesion::firstOrFail()->id]));

        // Rechaza duplicar la combinación (participante + tarea + aplicativo)
        $this->post(route('sesiones.store'), [
            'prueba_id' => $pruebaA->id,
            'participante_id' => $partA->id,
            'tarea_id' => $tareaA->id,
            'aplicativo_id' => $app->id,
            'fecha_sesion' => '2026-10-28 11:00:00',
        ])->assertSessionHasErrors('tarea_id');
    }

    public function test_flujo_completo_de_observaciones_hallazgos_filtros_y_cambios_de_estado()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $metodo = CatMetodo::first();
        $estadoPlanificada = CatEstadoPrueba::where('nombre', 'Planificada')->first();
        $estadoCompletada = CatEstadoPrueba::where('nombre', 'Completada')->first();
        $app = CatAplicativo::first();
        $sevAlta = CatSeveridad::where('nombre', 'Alta')->first();
        $priCritica = CatPrioridad::where('nombre', 'Crítica')->first();
        $estAbierto = CatEstadoHallazgo::where('nombre', 'Abierto')->first();
        $estResuelto = CatEstadoHallazgo::where('nombre', 'Resuelto')->first();

        $prueba = PruebaUsabilidad::create([
            'user_id' => $user->id,
            'metodo_id' => $metodo->id,
            'estado_id' => $estadoPlanificada->id,
            'nombre' => 'Evaluación Integral Sprint 4',
            'producto' => 'Plataforma UTA',
            'objetivo' => 'Validar sesiones, observaciones, hallazgos y cambios de estado.',
        ]);

        $part = Participante::create(['prueba_id' => $prueba->id, 'codigo' => 'P1', 'perfil' => 'Docente', 'edad' => 34]);
        $tarea = Tarea::create(['prueba_id' => $prueba->id, 'codigo' => 'T1', 'nombre' => 'Descargar certificado', 'escenario' => 'Descargar certificado en PDF']);

        $sesion = Sesion::create([
            'prueba_id' => $prueba->id,
            'participante_id' => $part->id,
            'tarea_id' => $tarea->id,
            'aplicativo_id' => $app->id,
            'fecha_sesion' => now(),
            'moderador' => $user->name,
        ]);

        // Validación de rangos en Observación
        $this->post(route('observaciones.store'), [
            'sesion_id' => $sesion->id,
            'exito' => 'Sí, con poca ayuda',
            'eficacia' => 9,
            'eficiencia' => 8,
            'satisfaccion' => 7.5,
            'errores' => 1,
        ])->assertSessionHasErrors(['eficacia', 'eficiencia', 'satisfaccion']);

        // Crear Observación válida
        $this->post(route('observaciones.store'), [
            'sesion_id' => $sesion->id,
            'severidad_id' => $sevAlta->id,
            'exito' => 'Sí, con poca ayuda',
            'eficacia' => 2,
            'eficiencia' => 3,
            'satisfaccion' => 3.5,
            'tiempo_seg' => 75,
            'errores' => 2,
            'comentarios' => 'Duda sobre qué botón descarga el archivo.',
            'problema_detectado' => 'Etiqueta ambigua en botón de descarga',
            'mejora_propuesta' => 'Renombrar a Descargar PDF con icono claro',
        ])->assertRedirect(route('observaciones.show', Observacion::firstOrFail()));

        $obs = Observacion::firstOrFail();

        // No permite una segunda observación para la misma sesión (1:1)
        $this->post(route('observaciones.store'), [
            'sesion_id' => $sesion->id,
            'exito' => 'Sí, sin ayuda',
            'eficacia' => 3,
            'errores' => 0,
        ])->assertSessionHasErrors('sesion_id');

        // Promover observación a hallazgo (prellena problema y recomendación)
        $this->get(route('hallazgos.create', ['observacion_id' => $obs->id]))
            ->assertOk()
            ->assertSee('Etiqueta ambigua en botón de descarga')
            ->assertSee('Renombrar a Descargar PDF con icono claro');

        // Crear Hallazgo
        $this->post(route('hallazgos.store'), [
            'prueba_id' => $prueba->id,
            'severidad_id' => $sevAlta->id,
            'prioridad_id' => $priCritica->id,
            'estado_id' => $estAbierto->id,
            'problema' => 'Etiqueta ambigua en botón de descarga',
            'evidencia' => '2 clics erróneos en sesión P1/T1',
            'frecuencia' => '4/5 usuarios',
            'recomendacion' => 'Renombrar a Descargar PDF con icono visible',
        ])->assertRedirect(route('hallazgos.show', Hallazgo::firstOrFail()));

        $hallazgo = Hallazgo::firstOrFail();

        // Cambio rápido de estado en Prueba y Hallazgo (HU18)
        $this->patch(route('pruebas.cambiar-estado', $prueba), [
            'estado_id' => $estadoCompletada->id,
        ])->assertRedirect();
        $this->assertEquals($estadoCompletada->id, $prueba->fresh()->estado_id);

        $this->patch(route('hallazgos.cambiar-estado', $hallazgo), [
            'estado_id' => $estResuelto->id,
        ])->assertRedirect();
        $this->assertEquals($estResuelto->id, $hallazgo->fresh()->estado_id);

        // Filtros y vistas integradas
        $this->get(route('sesiones.index', ['estado_obs' => 'con', 'prueba_id' => $prueba->id]))
            ->assertOk()
            ->assertSee('Sí, con poca ayuda');

        $this->get(route('observaciones.index', ['severidad_id' => $sevAlta->id, 'exito' => 'Sí, con poca ayuda']))
            ->assertOk()
            ->assertSee('75');

        $this->get(route('hallazgos.index', ['estado_id' => $estResuelto->id, 'q' => 'ambigua']))
            ->assertOk()
            ->assertSee('Etiqueta ambigua en botón de descarga');

        $this->get(route('pruebas.show', $prueba))
            ->assertOk()
            ->assertSee('Sesiones y Observaciones (1)')
            ->assertSee('Hallazgos Consolidados (1)');
    }
}
