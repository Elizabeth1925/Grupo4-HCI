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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Sprint5IntegracionAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogoSeeder::class);
    }

    public function test_control_de_acceso_por_rol_y_gestion_administrativa_de_usuarios()
    {
        $evaluator = User::factory()->create(['role' => 'evaluator']);
        $admin = User::factory()->create(['role' => 'admin']);

        // Evaluador recibe 403 en administración
        $this->actingAs($evaluator)
            ->get(route('admin.usuarios.index'))
            ->assertForbidden();

        // Admin accede correctamente y gestiona usuarios
        $this->actingAs($admin)
            ->get(route('admin.usuarios.index'))
            ->assertOk()
            ->assertSee('Administración de Usuarios y Roles');

        // Crear nuevo usuario
        $this->post(route('admin.usuarios.store'), [
            'name' => 'Nuevo Integrante QA',
            'email' => 'qa.sprint5@uta.edu.ec',
            'role' => 'evaluator',
            'password' => 'segura1234',
            'password_confirmation' => 'segura1234',
        ])->assertRedirect(route('admin.usuarios.index'));

        $nuevo = User::where('email', 'qa.sprint5@uta.edu.ec')->firstOrFail();

        // Cambio de rol inline
        $this->patch(route('admin.usuarios.cambiar-rol', $nuevo), ['role' => 'admin'])
            ->assertRedirect();
        $this->assertEquals('admin', $nuevo->fresh()->role);

        // Admin no puede quitarse su propio rol ni auto-eliminarse
        $this->patch(route('admin.usuarios.cambiar-rol', $admin), ['role' => 'evaluator'])
            ->assertSessionHas('error');
        $this->assertEquals('admin', $admin->fresh()->role);

        $this->delete(route('admin.usuarios.destroy', $admin))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Eliminar otro usuario sin pruebas asociadas
        $this->delete(route('admin.usuarios.destroy', $nuevo))
            ->assertRedirect(route('admin.usuarios.index'));
        $this->assertDatabaseMissing('users', ['id' => $nuevo->id]);
    }

    public function test_dashboard_analitico_y_asistente_ia_conectado_a_bd_historial_y_exportacion()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $metodo = CatMetodo::first();
        $estado = CatEstadoPrueba::first();
        $app = CatAplicativo::first();
        $sev = CatSeveridad::where('nombre', 'Crítica')->first();
        $pri = CatPrioridad::where('nombre', 'Alta')->first();
        $estHallazgo = CatEstadoHallazgo::where('nombre', 'Abierto')->first();

        $prueba = PruebaUsabilidad::create([
            'user_id' => $admin->id,
            'metodo_id' => $metodo->id,
            'estado_id' => $estado->id,
            'nombre' => 'Evaluación Integrada Sprint 5',
            'producto' => 'Sistema Tutorías UTA',
            'modulo' => 'Agenda Web',
            'objetivo' => 'Validar analítica y generación de Sprint Backlog desde BD.',
        ]);

        $tarea = Tarea::create([
            'prueba_id' => $prueba->id,
            'codigo' => 'T1',
            'nombre' => 'Reservar tutoría',
            'escenario' => 'Seleccionar horario y confirmar reserva.',
        ]);

        $part = Participante::create([
            'prueba_id' => $prueba->id,
            'codigo' => 'P1',
            'perfil' => 'Estudiante',
            'edad' => 22,
        ]);

        $sesion = Sesion::create([
            'prueba_id' => $prueba->id,
            'participante_id' => $part->id,
            'tarea_id' => $tarea->id,
            'aplicativo_id' => $app->id,
            'fecha_sesion' => now(),
            'moderador' => $admin->name,
        ]);

        Observacion::create([
            'sesion_id' => $sesion->id,
            'severidad_id' => $sev->id,
            'exito' => 'Sí, sin ayuda',
            'eficacia' => 3,
            'eficiencia' => 4,
            'satisfaccion' => 4.5,
            'tiempo_seg' => 42,
            'errores' => 1,
        ]);

        Hallazgo::create([
            'prueba_id' => $prueba->id,
            'severidad_id' => $sev->id,
            'prioridad_id' => $pri->id,
            'estado_id' => $estHallazgo->id,
            'problema' => 'Falta confirmación visual al enviar formulario de tutoría',
            'evidencia' => 'Reportado en sesión P1/T1',
            'frecuencia' => '5/6 usuarios',
            'recomendacion' => 'Agregar alerta toast y resumen de confirmación tras reservar',
        ]);

        // 1. Dashboard analítico renderiza gráficos y matriz con filtro por plan
        $this->get(route('home', ['prueba_id' => $prueba->id]))
            ->assertOk()
            ->assertSee('Panel Analítico de Usabilidad')
            ->assertSee('Matriz de Resultados por Participante')
            ->assertSee('Evaluación Integrada Sprint 5');

        // 2. Vista del Asistente IA
        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Sprint Backlog Global (Desde BD)');

        // 3. Generar Sprint Backlog desde la BD real (usa fallback determinista si no hay API key)
        $gen = $this->postJson(route('ai.backlog.generate'), [
            'aplicativo_id' => $app->id,
            'prueba_id' => $prueba->id,
        ])->assertOk()
            ->assertJsonStructure(['aplicativo', 'pruebas_count', 'markdown', 'synthesis', 'items', 'source']);

        $markdown = $gen->json('markdown');
        $items = $gen->json('items');
        $this->assertStringContainsString('DASHBOARD ESTRATÉGICO', $markdown);
        $this->assertNotEmpty($items);

        // 4. Guardar versión en sprint_backlog_history y cargarla
        $saved = $this->postJson(route('ai.backlog.history.store'), [
            'aplicativo_id' => $app->id,
            'content' => $markdown,
            'version_name' => 'Sprint 5 RC1',
            'synthesis' => $gen->json('synthesis'),
            'json_data' => $items,
        ])->assertCreated();

        $historyId = $saved->json('history.id');
        $this->assertDatabaseHas('sprint_backlog_history', [
            'id' => $historyId,
            'version_name' => 'Sprint 5 RC1',
        ]);

        $this->getJson(route('ai.backlog.history.show', $historyId))
            ->assertOk()
            ->assertJsonPath('version_name', 'Sprint 5 RC1');

        // 5. Exportar .MD y vista previa PDF
        $this->post(route('ai.backlog.export-md'), [
            'aplicativo_id' => $app->id,
            'content' => $markdown,
        ])->assertOk()
            ->assertHeader('Content-Type', 'text/markdown; charset=UTF-8');

        $this->post(route('ai.backlog.preview-pdf'), [
            'aplicativo_id' => $app->id,
            'content' => $markdown,
        ])->assertOk()
            ->assertSee('Sprint Backlog — Informe UX')
            ->assertSee($app->nombre);

        // 6. Monday sin credenciales devuelve 422 informativo (no error 500)
        $this->postJson(route('ai.backlog.monday'), [
            'aplicativo_id' => $app->id,
            'items' => $items,
        ])->assertStatus(422);

        // 7. Eliminar versión de historial
        $this->delete(route('ai.backlog.history.destroy', $historyId))
            ->assertRedirect(route('ai.index'));
        $this->assertDatabaseMissing('sprint_backlog_history', ['id' => $historyId]);
    }
}
