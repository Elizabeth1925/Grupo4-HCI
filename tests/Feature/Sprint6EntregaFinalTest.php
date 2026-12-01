<?php

namespace Tests\Feature;

use App\Models\Hallazgo;
use App\Models\Observacion;
use App\Models\Participante;
use App\Models\PruebaUsabilidad;
use App\Models\Sesion;
use App\Models\SprintBacklogHistory;
use App\Models\Tarea;
use App\Models\User;
use Database\Seeders\DemoUsabilidadSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Sprint6EntregaFinalTest extends TestCase
{
    use RefreshDatabase;

    public function test_paginas_publicas_autenticacion_y_error_404_en_espanol()
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Asistente IA y Gestión de Pruebas de Usabilidad');

        $this->get('/login')
            ->assertOk()
            ->assertSee('Iniciar Sesión')
            ->assertSee('Correo Electrónico');

        $this->get('/register')
            ->assertOk()
            ->assertSee('Crear Cuenta de Evaluador');

        $this->get('/ruta-inexistente-sprint6')
            ->assertNotFound()
            ->assertSee('Página no encontrada (404)');
    }

    public function test_registro_asigna_rol_evaluator_por_defecto()
    {
        $response = $this->post('/register', [
            'name' => 'Estudiante Demo',
            'email' => 'estudiante.demo@uta.edu.ec',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/home');
        $user = User::where('email', 'estudiante.demo@uta.edu.ec')->firstOrFail();
        $this->assertEquals('evaluator', $user->role);
        $this->assertTrue($user->isEvaluator());
        $this->assertFalse($user->isAdmin());
    }

    public function test_seeder_demo_es_idempotente_y_todos_los_modulos_responden_200()
    {
        $this->seed(DemoUsabilidadSeeder::class);
        $this->seed(DemoUsabilidadSeeder::class);

        $this->assertEquals(1, PruebaUsabilidad::count());
        $this->assertEquals(3, Tarea::count());
        $this->assertEquals(4, Participante::count());
        $this->assertEquals(12, Sesion::count());
        $this->assertEquals(12, Observacion::count());
        $this->assertEquals(4, Hallazgo::count());
        $this->assertEquals(1, SprintBacklogHistory::count());

        $admin = User::where('email', 'admin@uta.edu.ec')->firstOrFail();
        $this->actingAs($admin);

        $rutas = [
            route('home'),
            route('catalogos.index'),
            route('pruebas.index'),
            route('tareas.index'),
            route('participantes.index'),
            route('sesiones.index'),
            route('observaciones.index'),
            route('hallazgos.index'),
            route('ai.index'),
            route('admin.usuarios.index'),
        ];

        foreach ($rutas as $url) {
            $this->get($url)->assertOk();
        }

        // Análisis rápido de notas en el Asistente IA
        $this->postJson(route('ai.analyze'), [
            'observations' => 'El usuario encontró un error de validación confuso al guardar el formulario.',
        ])->assertOk()
            ->assertJsonStructure(['summary', 'findings']);
    }
}
