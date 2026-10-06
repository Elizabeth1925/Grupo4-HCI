<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GeminiService;

class AiController extends Controller
{
    protected $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->middleware('auth');
        $this->geminiService = $geminiService;
    }

    public function index()
    {
        return view('ai.assistant');
    }

    public function analyze(Request $request)
    {
        $request->validate([
            'observations' => 'required|string|min:10'
        ]);

        $result = $this->geminiService->analyzeObservations($request->observations);

        return response()->json($result);
    }
}
