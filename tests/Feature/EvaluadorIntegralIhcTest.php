<?php

namespace Tests\Feature;

use App\Models\CatEstadoPrueba;
use App\Models\CatMetodo;
use App\Models\CriterioIhc;
use App\Models\EvaluacionInterfaz;
use App\Models\Hallazgo;
use App\Models\MarcoIhc;
use App\Models\PruebaUsabilidad;
use App\Models\Tarea;
use App\Models\User;
use Database\Seeders\CatalogoSeeder;
use Database\Seeders\MarcoIhcSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EvaluadorIntegralIhcTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogoSeeder::class);
        $this->seed(MarcoIhcSeeder::class);
    }

    public function test_invitados_son_redirigidos_en_evaluador()
    {
        $this->get('/evaluador')->assertRedirect('/login');
        $this->get('/evaluador/crear')->assertRedirect('/login');
    }

    public function test_seeder_de_marcos_ihc_es_idempotente_y_cubre_los_8_metodos()
    {
        $this->seed(MarcoIhcSeeder::class);

        $this->assertEquals(8, MarcoIhc::count());
        $this->assertEquals(35, CriterioIhc::count());

        foreach (['NIELSEN', 'FITTS', 'NORMAN', 'POUR', 'UIUX', 'METAFORAS', 'MANIPULACION', 'ENTORNOS'] as $code) {
            $this->assertDatabaseHas('marcos_ihc', ['codigo' => $code]);
        }
    }

    public function test_flujo_completo_evaluacion_url_matrices_discapacidades_y_prototipo_ia()
    {
        $user = User::factory()->create(['role' => 'evaluator']);
        $this->actingAs($user);

        // Simulamos una página HTML con fallos reales de accesibilidad y usabilidad
        Http::fake([
            'https://portal-ejemplo.edu.ec/*' => Http::response(
                '<!doctype html><html><head><title>Portal Estudiantil Demo</title></head>'
                . '<body><div><nav><a href="#">Inicio</a><a href="#">clic aquí</a><a href="#">Trámites</a></nav>'
                . '<img src="banner.jpg"><form><input type="text" name="cedula"><button></button></form>'
                . '<video src="guia.mp4"></video></div></body></html>',
                200,
                ['Content-Type' => 'text/html']
            ),
        ]);

        // Creamos un plan de prueba con una tarea para vincularlo
        $prueba = PruebaUsabilidad::create([
            'user_id' => $user->id,
            'metodo_id' => CatMetodo::first()->id,
            'estado_id' => CatEstadoPrueba::first()->id,
            'nombre' => 'Plan Portal Estudiantil',
            'producto' => 'Portal Estudiantil Demo',
            'objetivo' => 'Evaluar trámites académicos por tareas.',
        ]);

        $tarea = Tarea::create([
            'prueba_id' => $prueba->id,
            'codigo' => 'T1',
            'nombre' => 'Solicitar certificado académico',
            'escenario' => 'El estudiante ingresa su cédula y solicita un certificado.',
        ]);

        // 1. Ejecutar evaluación de la URL
        $response = $this->post(route('evaluador.store'), [
            'titulo' => 'Auditoría Integral Portal Estudiantil',
            'url_evaluada' => 'https://portal-ejemplo.edu.ec/tramites',
            'prueba_id' => $prueba->id,
            'contexto_usuario' => 'Evaluar para personas con discapacidad visual y motriz.',
            'generar_prototipo' => 1,
        ]);

        $eval = EvaluacionInterfaz::firstOrFail();
        $response->assertRedirect(route('evaluador.show', $eval));

        // 2. Verificar auditoría HTML/DOM real detectada
        $this->assertTrue($eval->resumen_tecnico['reachable']);
        $this->assertEquals(1, $eval->resumen_tecnico['images']['without_alt']);
        $this->assertEquals(1, $eval->resumen_tecnico['forms']['inputs_without_label']);
        $this->assertEquals(1, $eval->resumen_tecnico['interactive']['buttons_without_name']);
        $this->assertFalse($eval->resumen_tecnico['has_skip_link']);
        $this->assertEmpty($eval->resumen_tecnico['lang']);

        // 3. Verificar matriz de 35 criterios, 4 perfiles de discapacidad y prototipo HTML
        $this->assertCount(35, $eval->criteriosEvaluados);
        $this->assertCount(8, $eval->matriz_resultados);
        $this->assertCount(4, $eval->evaluacion_discapacidades);
        $this->assertStringContainsString('<!doctype html>', strtolower($eval->prototipo_html));
        $this->assertStringContainsString('Alto Contraste', $eval->prototipo_html);
        $this->assertStringContainsString('Solicitar certificado', $eval->prototipo_html);

        // 4. Verificar vista show y reporte imprimible
        $this->get(route('evaluador.show', $eval))
            ->assertOk()
            ->assertSee('Auditoría Integral Portal Estudiantil')
            ->assertSee('Discapacidad Visual')
            ->assertSee('Discapacidad Motriz')
            ->assertSee('Discapacidad Auditiva')
            ->assertSee('Discapacidad Cognitiva');

        $this->get(route('evaluador.reporte', $eval))
            ->assertOk()
            ->assertSee('Informe de Evaluación Integral IHC');

        // 5. Editar un criterio de la matriz y recalcular puntajes
        $firstCrit = $eval->criteriosEvaluados()->first();
        $this->patch(route('evaluador.criterios.update', $eval), [
            'criterios' => [
                $firstCrit->id => [
                    'puntaje' => 1,
                    'cumplimiento' => 'No cumple',
                    'tarea_id' => $tarea->id,
                    'evidencia' => 'Evidencia editada por el evaluador.',
                    'mejora_propuesta' => 'Mejora específica validada.',
                ],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('evaluacion_criterios', [
            'id' => $firstCrit->id,
            'puntaje' => 1,
            'cumplimiento' => 'No cumple',
            'tarea_id' => $tarea->id,
        ]);

        // 6. Regenerar prototipo vía JSON y descargar archivo .html
        $this->postJson(route('evaluador.prototipo.generate', $eval), [
            'instrucciones_extra' => 'Priorizar botones grandes y modo lectura fácil.',
        ])
            ->assertOk()
            ->assertJsonStructure(['message', 'html', 'justificacion', 'source']);

        $this->get(route('evaluador.prototipo.download', $eval))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/html; charset=UTF-8');

        // 7. Promover mejoras críticas de la matriz a Hallazgos del Plan
        $this->post(route('evaluador.hallazgos.sync', $eval), [
            'prueba_id' => $prueba->id,
        ])->assertRedirect(route('hallazgos.index', ['prueba_id' => $prueba->id]));

        $this->assertGreaterThan(0, Hallazgo::where('prueba_id', $prueba->id)->whereNotNull('criterio_ihc_id')->count());
    }

    public function test_flujo_guiado_asistido_sugiere_borrador_y_crea_estudio_completo_sin_inventar_participantes()
    {
        $user = User::factory()->create(['role' => 'evaluator']);
        $this->actingAs($user);

        Http::fake([
            'https://biblioteca-demo.uta.edu.ec/*' => Http::response(
                '<!doctype html><html lang="es"><head><title>Biblioteca Digital UTA</title><meta name="viewport" content="width=device-width,initial-scale=1"></head>'
                . '<body><header><nav><a href="/">Inicio</a><a href="/catalogo">Catálogo de Libros</a><a href="/prestamos">Préstamos</a></nav></header>'
                . '<main><h1>Biblioteca Digital</h1><form><input type="search" name="q"><button type="submit">Buscar</button></form></main></body></html>',
                200,
                ['Content-Type' => 'text/html']
            ),
        ]);

        // 1. Pre-inspección: sugiere plan y tareas editables SIN escribir en BD
        $draftRes = $this->postJson(route('evaluador.sugerir-plan'), [
            'url_evaluada' => 'https://biblioteca-demo.uta.edu.ec/',
        ])->assertOk()
          ->assertJsonStructure(['titulo', 'producto', 'objetivo', 'tareas', 'resumen_url']);

        $this->assertEquals(0, PruebaUsabilidad::count());
        $this->assertCount(4, $draftRes->json('tareas'));

        // 2. Confirmar Modo Estudio Completo con tareas editadas por el evaluador
        $storeRes = $this->post(route('evaluador.store'), [
            'modo_evaluacion' => 'estudio_completo',
            'url_evaluada' => 'https://biblioteca-demo.uta.edu.ec/',
            'titulo' => 'Estudio Biblioteca Digital UTA',
            'producto' => 'Biblioteca Digital UTA',
            'objetivo_plan' => 'Evaluar búsqueda y préstamo de libros bajo 8 métodos IHC.',
            'generar_prototipo' => 1,
            'tareas_sugeridas' => [
                ['codigo' => 'T1', 'nombre' => 'Buscar un libro de HCI', 'escenario' => 'Usar el buscador principal.', 'guion_texto' => 'Busca un libro sobre usabilidad.'],
                ['codigo' => 'T2', 'nombre' => 'Reservar préstamo en línea', 'escenario' => 'Completar reserva del ejemplar.', 'guion_texto' => 'Intenta reservar el libro encontrado.'],
            ],
        ]);

        $eval = EvaluacionInterfaz::firstOrFail();
        $storeRes->assertRedirect(route('evaluador.show', $eval));

        // 3. Verifica que se creó el Aplicativo, Plan y exactamente 2 Tareas confirmadas, sin inventar participantes ni sesiones
        $this->assertNotNull($eval->prueba_id);
        $this->assertNotNull($eval->aplicativo_id);
        $this->assertDatabaseHas('cat_aplicativos', [
            'id' => $eval->aplicativo_id,
            'url' => 'https://biblioteca-demo.uta.edu.ec/',
        ]);
        $this->assertEquals(2, $eval->prueba->tareas()->count());
        $this->assertEquals(0, $eval->prueba->participantes()->count());
        $this->assertEquals(0, $eval->prueba->sesiones()->count());

        // 4. La vista muestra la Ruta Unificada del Estudio y Comparar Antes vs. Después
        $this->get(route('evaluador.show', $eval))
            ->assertOk()
            ->assertSee('Ruta Unificada del Estudio para esta Página')
            ->assertSee('Comparar Antes vs. Después')
            ->assertSee('2 tarea(s)')
            ->assertSee('Buscar un libro de HCI');

        // 5. Exportaciones CSV (Excel) de la matriz IHC y la matriz Participante x Tarea
        $this->get(route('evaluador.exportar-csv', $eval))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $this->get(route('home.matriz-csv', ['prueba_id' => $eval->prueba_id]))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_detecta_aplicacion_spa_y_permite_evaluar_html_renderizado_autenticado()
    {
        $user = User::factory()->create(['role' => 'evaluator']);
        $this->actingAs($user);

        // 1. Simular un cascarón SPA vacío (como React/Angular/Vue)
        Http::fake([
            'https://autosolucion-demo.herokuapp.com/*' => Http::response(
                '<!doctype html><html lang="es"><head><title>IA AutoSolución</title></head><body><div id="root"></div><script src="/app.js"></script></body></html>',
                200,
                ['Content-Type' => 'text/html']
            ),
        ]);

        $spaRes = $this->postJson(route('evaluador.sugerir-plan'), [
            'url_evaluada' => 'https://autosolucion-demo.herokuapp.com/inicio',
        ])->assertOk();

        $this->assertTrue($spaRes->json('resumen_url.is_spa_shell'));
        $this->assertNotEmpty($spaRes->json('resumen_url.spa_notice'));

        // 2. Enviar HTML renderizado de la pantalla interna tras iniciar sesión
        $renderedHtml = '<!doctype html><html lang="es"><head><title>IA AutoSolución - Panel Mecánica</title></head>'
            . '<body><header><nav><a href="/inicio">Inicio</a><a href="/diagnostico">Diagnóstico IA</a><a href="/citas">Agendar Cita</a></nav></header>'
            . '<main><h1>Panel de Diagnóstico Mecánico</h1><img src="/motor.png"><form><input type="text" name="placa"><button type="submit">Consultar</button></form></main></body></html>';

        $this->post(route('evaluador.store'), [
            'modo_evaluacion' => 'rapido',
            'url_evaluada' => 'https://autosolucion-demo.herokuapp.com/inicio',
            'titulo' => 'Evaluación Pantalla Interna IA AutoSolución',
            'html_renderizado' => $renderedHtml,
            'generar_prototipo' => 1,
        ])->assertRedirect();

        $eval = EvaluacionInterfaz::latest('id')->firstOrFail();
        $this->assertEquals('html_renderizado', $eval->resumen_tecnico['source_mode']);
        $this->assertFalse($eval->resumen_tecnico['is_spa_shell']);
        $this->assertEquals(1, $eval->resumen_tecnico['images']['without_alt']);
        $this->assertEquals(1, $eval->resumen_tecnico['forms']['inputs_without_label']);
        $this->assertContains('Diagnóstico IA', $eval->resumen_tecnico['navigation_items']);

        $this->get(route('evaluador.show', $eval))
            ->assertOk()
            ->assertSee('HTML Renderizado / Pantalla Autenticada');
    }

    public function test_evaluacion_multi_pantalla_con_capturas_visuales_y_comparador_antes_despues()
    {
        $user = User::factory()->create(['role' => 'evaluator']);
        $this->actingAs($user);

        // PNG 1x1 válido en base64 (simula captura pegada con Ctrl + V)
        $tinyPng = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8/5+hHgAHggJ/PchI7wAAAABJRU5ErkJggg==';

        $this->post(route('evaluador.store'), [
            'modo_evaluacion' => 'rapido',
            'alcance_evaluacion' => 'principales',
            'url_evaluada' => 'https://autosolucion-mecanica-a8194d62bbbf.herokuapp.com/inicio',
            'titulo' => 'Evaluación Multi-Pantalla IA AutoSolución',
            'generar_prototipo' => 1,
            'pantallas' => [
                [
                    'nombre' => 'Login AutoSolución',
                    'url' => 'https://autosolucion-mecanica-a8194d62bbbf.herokuapp.com/login',
                    'screenshot_data' => $tinyPng,
                    'html' => '<!doctype html><html lang="es"><head><title>Login</title></head><body><form><input type="email" name="email"><input type="password" name="pass"><button>Entrar</button></form></body></html>',
                    'notas' => 'Pantalla inicial de acceso con correo de prueba.',
                ],
                [
                    'nombre' => 'Inicio Diagnóstico',
                    'url' => 'https://autosolucion-mecanica-a8194d62bbbf.herokuapp.com/inicio',
                    'html' => '<!doctype html><html lang="es"><head><title>Inicio</title></head><body><main><h1>Panel Mecánico</h1><img src="/auto.png"><button>Nuevo Diagnóstico</button></main></body></html>',
                    'notas' => 'Pantalla principal interna tras login.',
                ],
            ],
        ])->assertRedirect();

        $eval = EvaluacionInterfaz::latest('id')->firstOrFail();
        $this->assertEquals('principales', $eval->alcance_evaluacion);
        $this->assertEquals('multi_pantalla', $eval->resumen_tecnico['source_mode']);
        $this->assertEquals(2, $eval->resumen_tecnico['screens_count']);
        $this->assertCount(2, $eval->pantallas_capturadas);

        $savedShot = $eval->pantallas_capturadas[0]['screenshot_file'];
        $this->assertNotEmpty($savedShot);

        // Verificar que la captura visual se sirve con HTTP 200
        $this->get(route('evaluador.captura-imagen', $savedShot))->assertOk();

        // Verificar prototipo multi-pantalla y vista de desglose
        $this->assertStringContainsString('Login AutoSolución', $eval->prototipo_html);
        $this->assertStringContainsString('Inicio Diagnóstico', $eval->prototipo_html);

        $this->get(route('evaluador.show', $eval))
            ->assertOk()
            ->assertSee('Multi-Pantalla Capturada (2 pantallas)')
            ->assertSee('Desglose Técnico por Pantalla Capturada (2)')
            ->assertSee('Login AutoSolución')
            ->assertSee('Inicio Diagnóstico');

        // Limpiar imagen temporal de prueba
        @unlink(storage_path('app/capturas/' . basename($savedShot)));
    }
}
