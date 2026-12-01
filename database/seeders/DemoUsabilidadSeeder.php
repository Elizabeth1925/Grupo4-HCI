<?php

namespace Database\Seeders;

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
use App\Services\GeminiService;
use Illuminate\Database\Seeder;

class DemoUsabilidadSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            CatalogoSeeder::class,
            UserSeeder::class,
        ]);

        $evaluador = User::where('email', 'evaluador@uta.edu.ec')->first() ?? User::first();
        $metodo = CatMetodo::where('nombre', 'Prueba de usabilidad moderada')->first() ?? CatMetodo::first();
        $estado = CatEstadoPrueba::where('nombre', 'Completada')->first() ?? CatEstadoPrueba::first();

        $appAntes = CatAplicativo::firstOrCreate(['nombre' => 'Sistema Base (Antes)']);
        $appDespues = CatAplicativo::firstOrCreate(['nombre' => 'Prototipo Rediseñado (Después)']);

        $sevBaja = CatSeveridad::where('nombre', 'Baja')->first();
        $sevMedia = CatSeveridad::where('nombre', 'Media')->first();
        $sevAlta = CatSeveridad::where('nombre', 'Alta')->first();
        $sevCritica = CatSeveridad::where('nombre', 'Crítica')->first();

        $priBaja = CatPrioridad::where('nombre', 'Baja')->first();
        $priMedia = CatPrioridad::where('nombre', 'Media')->first();
        $priAlta = CatPrioridad::where('nombre', 'Alta')->first();
        $priCritica = CatPrioridad::where('nombre', 'Crítica')->first();

        $estAbierto = CatEstadoHallazgo::where('nombre', 'Abierto')->first();
        $estProgreso = CatEstadoHallazgo::where('nombre', 'En progreso')->first();
        $estRevision = CatEstadoHallazgo::where('nombre', 'En revisión')->first();
        $estResuelto = CatEstadoHallazgo::where('nombre', 'Resuelto')->first();

        $prueba = PruebaUsabilidad::firstOrCreate(
            ['nombre' => 'Evaluación Comparativa UX — Tutorías UTA (Antes vs Después)'],
            [
                'user_id' => $evaluador->id,
                'metodo_id' => $metodo->id,
                'estado_id' => $estado->id,
                'producto' => 'Plataforma Tutorías UTA',
                'modulo' => 'Agenda y Seguimiento Académico',
                'objetivo' => 'Comparar eficacia, eficiencia, errores y satisfacción entre el flujo base y el rediseño centrado en el usuario.',
                'perfil_usuarios' => 'Estudiantes y docentes de la FISEI (19 a 38 años).',
                'fecha' => '2026-11-18',
                'lugar' => 'Laboratorio HCI — FISEI UTA',
                'duracion' => '25-30 min por participante',
            ]
        );

        $tareasData = [
            [
                'codigo' => 'T1',
                'nombre' => 'Agendar tutoría académica',
                'escenario' => 'Encuentra un horario disponible con el docente de HCI y reserva una tutoría para esta semana.',
                'resultado_esperado' => 'Cita confirmada con mensaje claro en pantalla.',
                'metrica_principal' => 'Tasa de éxito, tiempo y errores',
                'criterio_exito' => 'Completar en menos de 60 segundos sin ayuda',
                'guion_texto' => 'Imagina que necesitas una tutoría de HCI para revisar el avance del proyecto. Por favor agenda un horario disponible.',
                'pregunta_seguimiento' => '¿Qué tan claro te resultó identificar los horarios disponibles?',
            ],
            [
                'codigo' => 'T2',
                'nombre' => 'Consultar historial de observaciones',
                'escenario' => 'Localiza las notas dejadas por tu docente en la última tutoría realizada.',
                'resultado_esperado' => 'Visualización del detalle de la tutoría anterior.',
                'metrica_principal' => 'Tiempo de localización y clics fallidos',
                'criterio_exito' => 'Encontrar el historial en menos de 45 segundos',
                'guion_texto' => 'Ahora busca las observaciones que registró el docente en tu sesión previa.',
                'pregunta_seguimiento' => '¿La navegación del historial fue intuitiva?',
            ],
            [
                'codigo' => 'T3',
                'nombre' => 'Reprogramar una cita existente',
                'escenario' => 'Cambia la hora de una tutoría previamente reservada sin cancelarla por completo.',
                'resultado_esperado' => 'Nuevo horario guardado con confirmación inmediata.',
                'metrica_principal' => 'Errores de validación y satisfacción',
                'criterio_exito' => 'Cero errores críticos y satisfacción >= 4.0',
                'guion_texto' => 'Surgió un cruce de horario; por favor cambia tu reserva actual a otro horario disponible.',
                'pregunta_seguimiento' => '¿Sentiste seguridad de que el cambio se guardó correctamente?',
            ],
        ];

        $tareas = [];
        foreach ($tareasData as $td) {
            $tareas[$td['codigo']] = Tarea::firstOrCreate(
                ['prueba_id' => $prueba->id, 'codigo' => $td['codigo']],
                $td
            );
        }

        $participantesData = [
            ['codigo' => 'P1', 'perfil' => 'Estudiante 5to Semestre', 'experiencia' => 'Uso intermedio', 'edad' => 21],
            ['codigo' => 'P2', 'perfil' => 'Estudiante 6to Semestre', 'experiencia' => 'Uso frecuente', 'edad' => 22],
            ['codigo' => 'P3', 'perfil' => 'Estudiante Nuevo Ingreso', 'experiencia' => 'Sin experiencia previa', 'edad' => 19],
            ['codigo' => 'P4', 'perfil' => 'Docente Tutor', 'experiencia' => 'Uso avanzado', 'edad' => 36],
        ];

        $participantes = [];
        foreach ($participantesData as $pd) {
            $participantes[$pd['codigo']] = Participante::firstOrCreate(
                ['prueba_id' => $prueba->id, 'codigo' => $pd['codigo']],
                $pd
            );
        }

        // Sesiones y Observaciones comparativas (Sistema Base vs Prototipo Rediseñado)
        $matrizDemo = [
            // [part, tarea, app, exito, eficacia, eficiencia, satisf, tiempo, errores, sev, problema, mejora]
            ['P1', 'T1', $appAntes, 'Sí, con poca ayuda', 2, 2, 2.8, 92, 4, $sevAlta, 'Calendario confuso sin contraste en días disponibles', 'Resaltar días disponibles con contraste WCAG AA'],
            ['P1', 'T1', $appDespues, 'Sí, sin ayuda', 3, 4, 4.6, 38, 0, $sevBaja, null, null],

            ['P2', 'T1', $appAntes, 'Sí, sin ayuda', 3, 3, 3.4, 68, 2, $sevMedia, 'Botón de confirmación poco visible al final del formulario', 'Fijar botón primario visible'],
            ['P2', 'T1', $appDespues, 'Sí, sin ayuda', 3, 4, 4.8, 32, 0, $sevBaja, null, null],

            ['P3', 'T1', $appAntes, 'No completó', 0, 1, 1.8, 135, 6, $sevCritica, 'Error de validación genérico sin indicar el campo faltante', 'Mostrar validación inline bajo cada campo'],
            ['P3', 'T1', $appDespues, 'Sí, con poca ayuda', 2, 3, 4.2, 52, 1, $sevBaja, 'Dudó brevemente sobre la duración de la cita', 'Agregar etiqueta con duración estándar'],

            ['P4', 'T2', $appAntes, 'Sí, con mucha ayuda', 1, 2, 2.5, 88, 3, $sevAlta, 'Historial oculto bajo submenú poco descriptivo', 'Colocar acceso directo en la barra superior'],
            ['P4', 'T2', $appDespues, 'Sí, sin ayuda', 3, 4, 4.7, 29, 0, $sevBaja, null, null],

            ['P1', 'T2', $appAntes, 'Sí, con poca ayuda', 2, 2, 3.0, 74, 3, $sevMedia, 'Tabla saturada de columnas sin filtro rápido', 'Añadir filtro por materia y estado'],
            ['P1', 'T2', $appDespues, 'Sí, sin ayuda', 3, 4, 4.5, 31, 0, $sevBaja, null, null],

            ['P2', 'T3', $appAntes, 'No completó', 0, 1, 2.0, 118, 5, $sevCritica, 'No existe opción clara de reprogramación sin borrar la cita', 'Agregar botón directo de Reprogramar con confirmación'],
            ['P2', 'T3', $appDespues, 'Sí, sin ayuda', 3, 4, 4.9, 36, 1, $sevBaja, null, null],
        ];

        foreach ($matrizDemo as $idx => $row) {
            [$pCod, $tCod, $app, $exito, $efica, $efici, $sat, $tiempo, $err, $sev, $prob, $mej] = $row;

            $sesion = Sesion::firstOrCreate(
                [
                    'participante_id' => $participantes[$pCod]->id,
                    'tarea_id' => $tareas[$tCod]->id,
                    'aplicativo_id' => $app->id,
                ],
                [
                    'prueba_id' => $prueba->id,
                    'fecha_sesion' => now()->subDays(5)->addMinutes($idx * 25),
                    'moderador' => $evaluador->name,
                ]
            );

            Observacion::firstOrCreate(
                ['sesion_id' => $sesion->id],
                [
                    'severidad_id' => $sev->id,
                    'exito' => $exito,
                    'eficacia' => $efica,
                    'eficiencia' => $efici,
                    'satisfaccion' => $sat,
                    'tiempo_seg' => $tiempo,
                    'errores' => $err,
                    'comentarios' => 'Sesión comparativa registrada durante pruebas de usabilidad.',
                    'problema_detectado' => $prob,
                    'mejora_propuesta' => $mej,
                ]
            );
        }

        $hallazgosDemo = [
            [
                'severidad_id' => $sevCritica->id,
                'prioridad_id' => $priCritica->id,
                'estado_id' => $estAbierto->id,
                'problema' => 'Mensajes de validación genéricos impiden completar la reserva en usuarios nuevos',
                'evidencia' => 'P3 no completó T1 tras 6 errores y 135s en el sistema base.',
                'frecuencia' => '3/4 usuarios',
                'recomendacion' => 'Implementar validación inline accesible con borde rojo y texto descriptivo bajo cada campo (Heurística H5).',
            ],
            [
                'severidad_id' => $sevAlta->id,
                'prioridad_id' => $priAlta->id,
                'estado_id' => $estProgreso->id,
                'problema' => 'Ausencia de flujo guiado para reprogramar citas sin eliminarlas',
                'evidencia' => 'P2 falló T3 en el sistema base con 5 clics erróneos.',
                'frecuencia' => '2/4 usuarios',
                'recomendacion' => 'Añadir acción directa de Reprogramar con confirmación visual inmediata (Heurística H1 y H3).',
            ],
            [
                'severidad_id' => $sevMedia->id,
                'prioridad_id' => $priMedia->id,
                'estado_id' => $estRevision->id,
                'problema' => 'Bajo contraste en indicadores de disponibilidad del calendario',
                'evidencia' => 'Relación de contraste inferior a 3:1 reportada en T1.',
                'frecuencia' => '3/4 usuarios',
                'recomendacion' => 'Aplicar paleta institucional #193566 / #2B5A96 cumpliendo WCAG 2.1 nivel AA (>= 4.5:1).',
            ],
            [
                'severidad_id' => $sevBaja->id,
                'prioridad_id' => $priBaja->id,
                'estado_id' => $estResuelto->id,
                'problema' => 'Etiqueta de duración estimada ausente en el selector de horarios',
                'evidencia' => 'Comentario menor en P3 durante T1 en el prototipo rediseñado.',
                'frecuencia' => '1/4 usuarios',
                'recomendacion' => 'Mostrar badge con la duración estándar de 30 minutos junto a cada franja horaria.',
            ],
        ];

        foreach ($hallazgosDemo as $hd) {
            Hallazgo::firstOrCreate(
                ['prueba_id' => $prueba->id, 'problema' => $hd['problema']],
                $hd
            );
        }

        // Generar una versión inicial en sprint_backlog_history si no existe
        if (!SprintBacklogHistory::where('version_name', 'Sprint Backlog Demo — Tutorías UTA')->exists()) {
            $prueba->load(['tareas', 'hallazgos.severidad', 'hallazgos.prioridad']);
            $gemini = app(GeminiService::class);
            $generated = $gemini->generateSprintBacklog(
                new \Illuminate\Database\Eloquent\Collection([$prueba]),
                $appAntes->nombre
            );

            SprintBacklogHistory::create([
                'aplicativo_id' => $appAntes->id,
                'content' => $generated['markdown'],
                'json_data' => $generated['items'],
                'synthesis' => $generated['synthesis'],
                'version_name' => 'Sprint Backlog Demo — Tutorías UTA',
            ]);
        }
    }
}
