<?php

namespace Database\Seeders;

use App\Models\CriterioIhc;
use App\Models\MarcoIhc;
use Illuminate\Database\Seeder;

class MarcoIhcSeeder extends Seeder
{
    public function run()
    {
        $marcos = [
            [
                'codigo' => 'NIELSEN',
                'nombre' => 'Heurísticas de Nielsen',
                'descripcion' => 'Los 10 principios heurísticos de Jakob Nielsen para la evaluación de usabilidad de interfaces.',
                'icono' => 'bi-list-check',
                'color' => '#2563EB',
                'orden' => 1,
                'criterios' => [
                    ['N1', 'Visibilidad del estado del sistema', 'El sistema informa oportunamente al usuario qué está ocurriendo mediante retroalimentación clara.', 'Verificar estados de carga, barras de progreso, confirmaciones y sección activa visible.', 'Cognitiva / Visual'],
                    ['N2', 'Correspondencia entre el sistema y el mundo real', 'Usa lenguaje, conceptos y convenciones familiares para el usuario en lugar de jerga técnica.', 'Revisar etiquetas, mensajes, formatos de fecha/moneda y tono amigable en español.', 'Cognitiva / Lectura fácil'],
                    ['N3', 'Control y libertad del usuario', 'Ofrece salidas claras de emergencia (deshacer, cancelar, volver) ante acciones accidentales.', 'Comprobar botones de cancelar/volver, confirmación en acciones destructivas y navegación sin callejones.', 'Cognitiva / Motriz'],
                    ['N4', 'Consistencia y estándares', 'Mantiene patrones visuales, etiquetas y ubicaciones coherentes siguiendo estándares web.', 'Comprobar uniformidad de botones, menús, enlaces, colores de acción y terminología.', 'Cognitiva'],
                    ['N5', 'Prevención de errores', 'Diseña la interfaz para evitar que ocurran errores antes de que el usuario envíe datos.', 'Validar campos obligatorios marcados, placeholders útiles, formatos claros y restricciones preventivas.', 'Cognitiva / Motriz'],
                    ['N6', 'Reconocimiento antes que recuerdo', 'Minimiza la carga de memoria haciendo visibles opciones, instrucciones y acciones relevantes.', 'Verificar ayudas visibles, etiquetas persistentes (no solo placeholders) y migas de pan.', 'Cognitiva / Adulto mayor'],
                    ['N7', 'Flexibilidad y eficiencia de uso', 'Acelera la interacción para usuarios frecuentes sin entorpecer a usuarios novatos.', 'Comprobar atajos de teclado, búsqueda rápida, autocompletado y flujos directos.', 'Motriz / Teclado'],
                    ['N8', 'Diseño estético y minimalista', 'Presenta solo la información necesaria, evitando ruido visual que compita con la tarea principal.', 'Revisar densidad visual, espacios en blanco, foco en tareas clave y limpieza de formularios.', 'Cognitiva / Baja visión'],
                    ['N9', 'Ayuda a reconocer, diagnosticar y recuperar errores', 'Los mensajes de error se expresan en lenguaje sencillo indicando el problema y cómo resolverlo.', 'Verificar alertas descriptivas, ubicación cerca del campo con error y sugerencias de solución.', 'Cognitiva / Visual'],
                    ['N10', 'Ayuda y documentación accesible', 'Provee guías contextuales, tooltips o soporte fácil de buscar orientado a tareas del usuario.', 'Comprobar existencia de ayudas contextuales, preguntas frecuentes o guías paso a paso.', 'Todas / Inclusión universal'],
                ],
            ],
            [
                'codigo' => 'FITTS',
                'nombre' => 'Ley de Fitts',
                'descripcion' => 'Evalúa el tiempo de adquisición de objetivos según el tamaño de los controles interactivos y la distancia de recorrido.',
                'icono' => 'bi-bullseye',
                'color' => '#0D9488',
                'orden' => 2,
                'criterios' => [
                    ['F1', 'Tamaño adecuado de objetivos táctiles y clicables', 'Botones, enlaces y controles tienen área suficiente (mínimo 44×44 px recomendado) para ser pulsados sin precisión extrema.', 'Inspeccionar altura de botones, enlaces en listas y separación entre elementos clicables.', 'Motriz / Temblor / Táctil'],
                    ['F2', 'Proximidad entre acciones relacionadas', 'Las acciones secuenciales (ej. llenar formulario y enviar) se ubican cerca para reducir recorridos largos del cursor.', 'Revisar distancia entre campos, botones primarios y menús de contexto.', 'Motriz'],
                    ['F3', 'Separación preventiva de acciones destructivas', 'Botones de eliminar o cancelar están claramente separados de la acción principal para evitar clics accidentales.', 'Comprobar espaciado y jerarquía entre Guardar/Confirmar y Eliminar/Cancelar.', 'Motriz / Cognitiva'],
                ],
            ],
            [
                'codigo' => 'NORMAN',
                'nombre' => 'Principios de Don Norman',
                'descripcion' => 'Evalúa visibilidad, affordances, signifiers, mapeo natural, restricciones, feedback y modelo conceptual.',
                'icono' => 'bi-lightbulb',
                'color' => '#D97706',
                'orden' => 3,
                'criterios' => [
                    ['DN1', 'Affordances (Posibilidades de acción)', 'Los elementos interactivos sugieren intuitivamente cómo deben usarse (botones, tarjetas, campos, sliders).', 'Evaluar si los controles interactivos se distinguen claramente del texto estático.', 'Cognitiva / Visual'],
                    ['DN2', 'Signifiers (Señaladores claros)', 'Existen pistas visuales y textuales explícitas (etiquetas, íconos, subrayados, estados hover/focus) que guían dónde actuar.', 'Verificar presencia de labels, indicadores de foco visible e íconos acompañados de texto.', 'Visual / Cognitiva'],
                    ['DN3', 'Feedback inmediato y comprensible', 'Cada acción del usuario produce una respuesta inmediata, visible y accesible (incluyendo lectores de pantalla).', 'Comprobar confirmaciones, estados aria-live, animaciones sutiles y cambios visuales tras clic.', 'Visual / Auditiva / Cognitiva'],
                    ['DN4', 'Mapeo natural y modelo conceptual', 'La organización de controles y menús corresponde lógicamente al flujo mental de la tarea del usuario.', 'Evaluar el orden de pasos, agrupaciones y correspondencia entre controles y resultados.', 'Cognitiva'],
                    ['DN5', 'Restricciones (Constraints)', 'Limita opciones inválidas (fechas pasadas, botones deshabilitados cuando falta info) para guiar hacia el éxito.', 'Revisar selectores controlados, validaciones HTML5 y prevención de estados imposibles.', 'Cognitiva / Motriz'],
                ],
            ],
            [
                'codigo' => 'POUR',
                'nombre' => 'Accesibilidad POUR (WCAG 2.1) e Inclusión',
                'descripcion' => 'Principios de accesibilidad universal (Perceptible, Operable, Comprensible y Robusto) para personas con discapacidad visual, auditiva, motriz y cognitiva.',
                'icono' => 'bi-universal-access-circle',
                'color' => '#7C3AED',
                'orden' => 4,
                'criterios' => [
                    ['P1', 'Perceptible (Visual y Auditivo)', 'Alternativas textuales (alt) en imágenes, subtítulos/transcripciones en multimedia y contraste mínimo 4.5:1.', 'Auditar atributos alt, etiquetas multimedia (<track>), contraste de texto y no depender solo del color.', 'Visual / Baja visión / Daltonismo / Auditiva'],
                    ['P2', 'Operable (Teclado, Foco y Tiempo)', 'Toda la interfaz es operable solo con teclado, incluye enlace "Saltar al contenido", foco visible y sin trampas de teclado.', 'Probar navegación con Tab/Enter/Esc, skip-link, orden lógico de foco y sin límites de tiempo agresivos.', 'Motriz / Teclado / Ceguera'],
                    ['P3', 'Comprensible (Lectura fácil y Predictibilidad)', 'Idioma declarado (lang), lenguaje claro, etiquetas explícitas en formularios, navegación predecible y ayuda ante errores.', 'Verificar atributo lang en <html>, labels asociados por for/id, instrucciones simples y ayudas de error.', 'Cognitiva / Dislexia / Adulto mayor'],
                    ['P4', 'Robusto (Semántica HTML5 y ARIA)', 'Uso correcto de landmarks (header, nav, main, footer), jerarquía de encabezados (H1-H6) y roles ARIA para lectores de pantalla.', 'Revisar estructura semántica, un H1 claro, roles ARIA válidos y compatibilidad con NVDA/JAWS/VoiceOver.', 'Visual (Lector de pantalla) / Tecnologías asistivas'],
                ],
            ],
            [
                'codigo' => 'UIUX',
                'nombre' => 'Diseño UI / UX y Arquitectura de Información',
                'descripcion' => 'Evalúa jerarquía visual, tipografía, arquitectura de navegación, carga cognitiva y experiencia responsiva.',
                'icono' => 'bi-palette2',
                'color' => '#E11D48',
                'orden' => 5,
                'criterios' => [
                    ['UX1', 'Jerarquía visual y legibilidad tipográfica', 'Títulos, subtítulos, cuerpo y llamados a la acción tienen escala clara y buena legibilidad.', 'Verificar tamaños de fuente (>=16px base), interlineado y contraste de encabezados.', 'Visual / Baja visión'],
                    ['UX2', 'Arquitectura de información y encontrabilidad', 'Los menús, categorías y buscadores permiten encontrar cualquier función en máximo 3 clics.', 'Evaluar claridad de la navegación principal, agrupación lógica y rutas de retorno.', 'Cognitiva'],
                    ['UX3', 'Diseño responsivo y multi-dispositivo', 'La interfaz se adapta correctamente a móvil, tablet y escritorio sin desbordamientos horizontales.', 'Verificar etiqueta meta viewport, grillas flexibles y legibilidad en pantallas pequeñas.', 'Motriz / Baja visión (Zoom 200%)'],
                    ['UX4', 'Amigabilidad, tono humano y baja carga cognitiva', 'El flujo acompaña amablemente al usuario con pasos cortos, lenguaje cercano y sin saturación.', 'Revisar longitud de formularios, microcopy empático y uso de tarjetas/secciones claras.', 'Cognitiva / Novatos'],
                ],
            ],
            [
                'codigo' => 'METAFORAS',
                'nombre' => 'Metáforas de Interfaz',
                'descripcion' => 'Evalúa si las metáforas visuales e iconográficas conectan con experiencias reales del usuario sin generar ambigüedad.',
                'icono' => 'bi-compass',
                'color' => '#0284C7',
                'orden' => 6,
                'criterios' => [
                    ['M1', 'Claridad y familiaridad de metáforas visuales', 'Los conceptos de la interfaz (carrito, carpeta, calendario, tablero, lupa) reflejan objetos conocidos.', 'Evaluar si el usuario comprende el propósito de cada sección a primera vista.', 'Cognitiva / Cultural'],
                    ['M2', 'Iconografía acompañada de etiquetas textuales', 'Los íconos no dependen solo de interpretación abstracta; incluyen texto o tooltip accesible.', 'Verificar botones icónicos sin texto visible o sin aria-label.', 'Cognitiva / Visual'],
                    ['M3', 'Coherencia de la metáfora en todo el flujo', 'La metáfora se sostiene consistentemente sin mezclar modelos contradictorios entre pantallas.', 'Comprobar continuidad de nombres, símbolos y acciones a lo largo del recorrido.', 'Cognitiva'],
                ],
            ],
            [
                'codigo' => 'MANIPULACION',
                'nombre' => 'Manipulación Directa',
                'descripcion' => 'Principios de Ben Shneiderman: representación continua de objetos, acciones físicas directas y operaciones rápidas/reversibles.',
                'icono' => 'bi-hand-index-thumb',
                'color' => '#16A34A',
                'orden' => 7,
                'criterios' => [
                    ['MD1', 'Representación continua de objetos de interés', 'Los elementos que el usuario edita o consulta permanecen visibles mientras se operan.', 'Verificar vista previa inmediata, filtros en vivo y estado visible de selecciones.', 'Cognitiva'],
                    ['MD2', 'Acciones directas en lugar de sintaxis compleja', 'Permite interactuar mediante controles visuales directos (filtros, toggles, selectores) en vez de comandos crípticos.', 'Revisar facilidad para filtrar, ordenar, editar o seleccionar sin escribir códigos.', 'Cognitiva / Motriz'],
                    ['MD3', 'Operaciones rápidas, incrementales y reversibles', 'Los cambios reflejan resultados de inmediato y se pueden deshacer o ajustar con alternativa accesible por teclado.', 'Comprobar que acciones drag/hover tengan también botones o controles accesibles por teclado.', 'Motriz / Teclado'],
                ],
            ],
            [
                'codigo' => 'ENTORNOS',
                'nombre' => 'Entornos Virtuales, Espaciales y Multimodales',
                'descripcion' => 'Evalúa orientación espacial, navegación inmersiva o guiada, confort visual y soporte multimodal (voz, teclado, táctil, visual).',
                'icono' => 'bi-globe2',
                'color' => '#4F46E5',
                'orden' => 8,
                'criterios' => [
                    ['EV1', 'Orientación espacial y sentido de ubicación', 'El usuario siempre sabe dónde está, de dónde viene y hacia dónde puede moverse en el entorno.', 'Comprobar breadcrumbs, indicadores de paso, mapas de sitio o brújula de navegación.', 'Cognitiva / Visual'],
                    ['EV2', 'Confort visual y reducción de movimiento', 'Evita animaciones bruscas o parpadeos que causen fatiga, mareo o convulsiones (respeta prefers-reduced-motion).', 'Revisar carruseles automáticos, animaciones excesivas y contraste descansado.', 'Vestibular / Cognitiva / Fotosensibilidad'],
                    ['EV3', 'Interacción multimodal y adaptativa', 'Permite operar mediante múltiples canales (ratón, teclado, táctil, lectura de pantalla, audio/texto alternativo).', 'Evaluar si el entorno funciona sin depender exclusivamente de un único sentido o dispositivo.', 'Todas / Inclusión universal'],
                ],
            ],
        ];

        foreach ($marcos as $marcoData) {
            $criterios = $marcoData['criterios'];
            unset($marcoData['criterios']);

            $marco = MarcoIhc::updateOrCreate(
                ['codigo' => $marcoData['codigo']],
                $marcoData
            );

            $orden = 1;
            foreach ($criterios as [$codigo, $nombre, $descripcion, $guia, $discapacidad]) {
                CriterioIhc::updateOrCreate(
                    ['codigo' => $codigo],
                    [
                        'marco_ihc_id' => $marco->id,
                        'nombre' => $nombre,
                        'descripcion' => $descripcion,
                        'guia_evaluacion' => $guia,
                        'discapacidad_impactada' => $discapacidad,
                        'orden' => $orden++,
                    ]
                );
            }
        }
    }
}
