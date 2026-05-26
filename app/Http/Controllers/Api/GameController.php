<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GameSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    /**
     * Guardar una sesión de juego
     */
    public function storeSession(Request $request)
    {
        $validated = $request->validate([
            'game_type' => 'required|string|in:memory_match,sequence,word_memory,shopping_list,clock_match,odd_one_out,daily_route,face_recognition,sayings',
            'level' => 'required|integer',
            'score' => 'required|integer',
            'successes' => 'required|integer',
            'errors' => 'required|integer',
            'duration_seconds' => 'required|integer',
            'metadata' => 'nullable|array',
        ]);

        $session = GameSession::create([
            'user_id' => Auth::id(),
            'game_type' => $validated['game_type'],
            'level' => $validated['level'],
            'score' => $validated['score'],
            'successes' => $validated['successes'],
            'errors' => $validated['errors'],
            'duration_seconds' => $validated['duration_seconds'],
            'metadata' => $validated['metadata'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sesión guardada correctamente',
            'data' => $session
        ]);
    }

    /**
     * Obtener progreso del usuario para gráficas
     */
    public function getProgress(Request $request)
    {
        $userId = Auth::id();
        $days = $request->get('days', 7);

        // Obtener historial de puntajes por día
        $history = GameSession::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays($days))
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(score) as total_score'),
                DB::raw('AVG(level) as avg_level'),
                DB::raw('COUNT(*) as sessions_count')
            )
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        // Obtener estadísticas por tipo de juego en el periodo seleccionado
        $statsByGame = GameSession::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays($days))
            ->select(
                'game_type',
                DB::raw('MAX(level) as max_level'),
                DB::raw('AVG(score) as avg_score'),
                DB::raw('SUM(successes) as total_successes'),
                DB::raw('SUM(errors) as total_errors'),
                DB::raw('COUNT(*) as total_played')
            )
            ->groupBy('game_type')
            ->get();

        return response()->json([
            'success' => true,
            'history' => $history,
            'stats_by_game' => $statsByGame
        ]);
    }
}
