<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected $apiKey;
    protected $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    public function analyzeObservations($text)
    {
        // Fallback QA test: If no API key, return mock data deterministically
        if (empty($this->apiKey) || $this->apiKey === 'tu_clave_aqui') {
            return $this->getMockResponse($text);
        }

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $this->buildPrompt($text)]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'response_mime_type' => 'application/json',
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $jsonString = $data['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
                
                // QA: Clean malformed JSON if needed
                $jsonString = trim($jsonString, " `\n\r");
                if (str_starts_with($jsonString, 'json')) {
                    $jsonString = substr($jsonString, 4);
                }
                
                return json_decode($jsonString, true);
            }

            Log::error('Gemini API Error: ' . $response->body());
            return $this->getMockResponse($text); // Fallback on 500 error

        } catch (\Exception $e) {
            Log::error('Gemini Exception: ' . $e->getMessage());
            return $this->getMockResponse($text); // Fallback on network timeout
        }
    }

    private function buildPrompt($text)
    {
        return "Eres un asistente analítico experto en UX/UI y metodologías SCRUM. Analiza estas observaciones de pruebas de usabilidad y devuelve un JSON estricto con el siguiente formato, sin texto adicional:\n"
            . "{\n"
            . "  \"summary\": \"Resumen ejecutivo breve\",\n"
            . "  \"findings\": [\n"
            . "    {\n"
            . "      \"category\": \"Categoría del problema\",\n"
            . "      \"severity\": \"CRITICAL | MAJOR | MINOR\",\n"
            . "      \"description\": \"Descripción breve\",\n"
            . "      \"heuristic\": \"Heurística de Nielsen infringida\",\n"
            . "      \"suggestedUserStory\": {\n"
            . "        \"title\": \"Título de la historia\",\n"
            . "        \"asA\": \"evaluador / usuario\",\n"
            . "        \"iWant\": \"quiero hacer esto\",\n"
            . "        \"soThat\": \"para lograr esto\",\n"
            . "        \"acceptanceCriteria\": [\"Criterio 1\", \"Criterio 2\"]\n"
            . "      }\n"
            . "    }\n"
            . "  ]\n"
            . "}\n\n"
            . "Observaciones a analizar:\n" . $text;
    }

    private function getMockResponse($text)
    {
        // Simple keyword heuristic synthesizer for fallback
        $severity = str_contains(strtolower($text), 'error') || str_contains(strtolower($text), 'roto') ? 'CRITICAL' : 'MAJOR';
        
        return [
            'summary' => 'Resumen generado por Fallback Local (Modo Mock). Se detectaron fricciones en la interacción basándonos en palabras clave.',
            'findings' => [
                [
                    'category' => 'Navegación / Formularios',
                    'severity' => $severity,
                    'description' => 'Fricción recurrente durante la tarea reportada.',
                    'heuristic' => 'H5: Prevención de errores',
                    'suggestedUserStory' => [
                        'title' => 'Simplificar flujo o validación',
                        'asA' => 'usuario final',
                        'iWant' => 'tener instrucciones claras',
                        'soThat' => 'pueda completar la tarea sin errores',
                        'acceptanceCriteria' => [
                            'Mostrar mensajes de error en rojo',
                            'Añadir tooltip de ayuda'
                        ]
                    ]
                ]
            ]
        ];
    }
}
