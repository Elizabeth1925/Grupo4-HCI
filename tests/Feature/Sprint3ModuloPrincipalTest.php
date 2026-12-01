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
use App\Models\SprintBacklogHistory;
use App\Models\Tarea;
use App\Models\User;
use Database\Seeders\CatalogoSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Sprint3ModuloPrincipalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogoSeeder::class);
    }

    public function test_invitados_son_redirigidos_al_login_en_rutas_protegidas()
    {
        $this->get('/home')->assertRedirect('/login');
        $this->get('/catalogos')->assertRedirect('/login');
        $this->get('/pruebas')->assertRedirect('/login');
        $this->get('/tareas')->assertRedirect('/login');
        $this->get('/participantes')->assertRedirect('/login');
    }

    public function test_seeders_de_catalogos_y_usuarios_son_idempotentes()
    {
        $this->seed(CatalogoSeeder::class);
        $this->seed(UserSeeder::class);
        $this->seed(UserSeeder::class);

        $this->assertEquals(5, CatMetodo::count());
        $this->assertEquals(4, CatEstadoPrueba::count());
        $this->assertEquals(4, CatSeveridad::count());
        $this->assertEquals(4, CatPrioridad::count());
        $this->assertEquals(5, CatEstadoHallazgo::count());
        $this->assertEquals(2, User::count());
        $this->assertTrue(User::where('email', 'admin@uta.edu.ec')->first()->isAdmin());
        $this->assertTrue(User::where('email', 'evaluador@uta.edu.ec')->first()->isEvaluator());
    }

    public function test_flujo_completo_de_catalogos_pruebas_tareas_y_participantes()
    {
        $user = User::factory()->create(['role' => 'evaluator']);
        $this->actingAs($user);

        // 1. Catálogos: crear aplicativo con URL
        $this->post(route('catalogos.store', 'aplicativos'), [
            'nombre' => 'App Banca Web UTA',
            'url' => 'https://banca.example.com',
        ])->assertRedirect(route('catalogos.index', ['tab' => 'aplicativos']));

        $this->assertDatabaseHas('cat_aplicativos', [
            'nombre' => 'App Banca Web UTA',
            'url' => 'https://banca.example.com',
        ]);

        // 2. Crear plan de prueba de usabilidad
        $metodo = CatMetodo::first();
        $estado = CatEstadoPrueba::where('nombre', 'Planificada')->first();

        $response = $this->post(route('pruebas.store'), [
            'metodo_id' => $metodo->id,
            'estado_id' => $estado->id,
            'nombre' => 'Evaluación Comparativa Sprint 3',
            'producto' => 'Portal Tutorías UTA',
            'modulo' => 'Reserva de Tutorías',
            'objetivo' => 'Evaluar la facilidad de agendar una tutoría en menos de 2 minutos.',
            'perfil_usuarios' => 'Estudiantes de quinto nivel',
            'fecha' => '2026-10-20',
            'lugar' => 'Laboratorio FISEI',
            'duracion' => '30 min',
        ]);

        $prueba = PruebaUsabilidad::firstOrFail();
        $response->assertRedirect(route('pruebas.show', $prueba));

        // 3. No permite eliminar un método que ya está en uso por una prueba
        $this->delete(route('catalogos.destroy', ['metodos', $metodo->id]))
            ->assertRedirect(route('catalogos.index', ['tab' => 'metodos']))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('cat_metodos', ['id' => $metodo->id]);

        // 4. Crear tarea vinculada a la prueba y validar código único por prueba
        $this->post(route('tareas.store'), [
            'prueba_id' => $prueba->id,
            'codigo' => 'T1',
            'nombre' => 'Agendar tutoría académica',
            'escenario' => 'El estudiante debe reservar una tutoría con el docente de HCI.',
            'resultado_esperado' => 'Confirmación visible en pantalla.',
            'metrica_principal' => 'Tiempo y errores',
            'criterio_exito' => 'Menor a 60 segundos',
            'guion_texto' => 'Por favor intenta reservar una cita de tutoría para mañana.',
            'pregunta_seguimiento' => '¿Te resultó claro el calendario?',
            'redirect_to_prueba' => 1,
        ])->assertRedirect(route('pruebas.show', $prueba));

        // Código T1 duplicado en la misma prueba debe fallar validación
        $this->post(route('tareas.store'), [
            'prueba_id' => $prueba->id,
            'codigo' => 'T1',
            'nombre' => 'Tarea repetida',
            'escenario' => 'Escenario duplicado',
        ])->assertSessionHasErrors('codigo');

        // 5. Crear participante vinculado a la prueba y validar código único + edad
        $this->post(route('participantes.store'), [
            'prueba_id' => $prueba->id,
            'codigo' => 'P1',
            'perfil' => 'Estudiante 5to Semestre',
            'experiencia' => 'Uso intermedio de sistemas web',
            'edad' => 21,
            'redirect_to_prueba' => 1,
        ])->assertRedirect(route('pruebas.show', $prueba));

        $this->post(route('participantes.store'), [
            'prueba_id' => $prueba->id,
            'codigo' => 'P2',
            'perfil' => 'Inválido por edad',
            'edad' => 5,
        ])->assertSessionHasErrors('edad');

        // 6. Verificar vistas renderizan correctamente con los datos persistidos
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Evaluación Comparativa Sprint 3');

        $this->get(route('pruebas.show', $prueba))
            ->assertOk()
            ->assertSee('Agendar tutoría académica')
            ->assertSee('Estudiante 5to Semestre');

        $tarea = Tarea::firstOrFail();
        $this->get(route('tareas.show', $tarea))
            ->assertOk()
            ->assertSee('Por favor intenta reservar una cita de tutoría para mañana.');

        $this->get(route('participantes.index', ['prueba_id' => $prueba->id]))
            ->assertOk()
            ->assertSee('P1');

        // 7. Actualizar prueba
        $estadoCurso = CatEstadoPrueba::where('nombre', 'En curso')->first();
        $this->put(route('pruebas.update', $prueba), [
            'metodo_id' => $metodo->id,
            'estado_id' => $estadoCurso->id,
            'nombre' => 'Evaluación Comparativa Actualizada',
            'producto' => 'Portal Tutorías UTA',
            'objetivo' => 'Evaluar la eficacia y eficiencia tras mejoras UX.',
        ])->assertRedirect(route('pruebas.show', $prueba));

        $this->assertDatabaseHas('pruebas_usabilidad', [
            'id' => $prueba->id,
            'nombre' => 'Evaluación Comparativa Actualizada',
            'estado_id' => $estadoCurso->id,
        ]);
    }

    public function test_integridad_relacional_de_todos_los_modelos_principales()
    {
        $user = User::factory()->create();
        $metodo = CatMetodo::first();
        $estadoPrueba = CatEstadoPrueba::first();
        $aplicativo = CatAplicativo::first();
        $severidad = CatSeveridad::where('nombre', 'Alta')->first();
        $prioridad = CatPrioridad::where('nombre', 'Alta')->first();
        $estadoHallazgo = CatEstadoHallazgo::where('nombre', 'Abierto')->first();

        $prueba = PruebaUsabilidad::create([
            'user_id' => $user->id,
            'metodo_id' => $metodo->id,
            'estado_id' => $estadoPrueba->id,
            'nombre' => 'Plan Relacional Completo',
            'producto' => 'Sistema HCI',
            'objetivo' => 'Validar todas las relaciones Eloquent del dominio.',
        ]);

        $tarea = Tarea::create([
            'prueba_id' => $prueba->id,
            'codigo' => 'T1',
            'nombre' => 'Buscar reporte',
            'escenario' => 'Encontrar el reporte mensual.',
        ]);

        $participante = Participante::create([
            'prueba_id' => $prueba->id,
            'codigo' => 'P1',
            'perfil' => 'Docente',
            'edad' => 35,
        ]);

        $sesion = Sesion::create([
            'prueba_id' => $prueba->id,
            'participante_id' => $participante->id,
            'tarea_id' => $tarea->id,
            'aplicativo_id' => $aplicativo->id,
            'moderador' => 'Elizabeth De la Cruz',
        ]);

        $observacion = Observacion::create([
            'sesion_id' => $sesion->id,
            'severidad_id' => $severidad->id,
            'exito' => 'Sí, con poca ayuda',
            'eficacia' => 2,
            'eficiencia' => 3,
            'satisfaccion' => 4.2,
            'tiempo_seg' => 48,
            'errores' => 1,
            'problema_detectado' => 'Botón poco visible',
        ]);

        $hallazgo = Hallazgo::create([
            'prueba_id' => $prueba->id,
            'severidad_id' => $severidad->id,
            'prioridad_id' => $prioridad->id,
            'estado_id' => $estadoHallazgo->id,
            'problema' => 'Contraste insuficiente en botón secundario',
            'frecuencia' => '4/5 usuarios',
            'recomendacion' => 'Aumentar contraste a nivel WCAG AA',
        ]);

        $history = SprintBacklogHistory::create([
            'aplicativo_id' => $aplicativo->id,
            'content' => '## Sprint Backlog',
            'json_data' => [['type' => 'User Story', 'title' => 'Mejorar contraste']],
            'synthesis' => 'Priorizar correcciones de contraste.',
            'version_name' => 'Backlog v1',
        ]);

        $this->assertEquals($user->id, $prueba->user->id);
        $this->assertCount(1, $user->pruebasUsabilidad);
        $this->assertCount(1, $prueba->tareas);
        $this->assertCount(1, $prueba->participantes);
        $this->assertCount(1, $prueba->sesiones);
        $this->assertCount(1, $prueba->hallazgos);
        $this->assertEquals($observacion->id, $sesion->observacion->id);
        $this->assertEquals('Alta', $hallazgo->severidad->nombre);
        $this->assertEquals($aplicativo->id, $history->aplicativo->id);
        $this->assertIsArray($history->fresh()->json_data);
    }
}
