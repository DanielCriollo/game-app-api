<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GameSession;
use App\Models\User;
use Carbon\Carbon;

class GameSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            $this->command->error('No hay usuarios para sembrar sesiones.');
            return;
        }

        $games = [
            'memory_match', 'sequence', 'word_memory', 
            'shopping_list', 'clock_match', 'odd_one_out', 
            'daily_route', 'face_recognition', 'sayings'
        ];
        $now = Carbon::now();

        // Sembrar datos de los últimos 90 días
        for ($i = 90; $i >= 0; $i--) {
            $date = (clone $now)->subDays($i);
            
            // 80% de probabilidad de haber jugado ese día
            if (rand(1, 100) > 20) {
                // Entre 1 y 4 sesiones por día
                $sessionsCount = rand(1, 4);
                
                for ($j = 0; $j < $sessionsCount; $j++) {
                    $gameType = $games[array_rand($games)];
                    
                    // Simular mejora progresiva: días más recientes tienen niveles más altos
                    $progressionFactor = (90 - $i) / 90; // 0.0 al inicio, 1.0 al final
                    
                    $maxLevel = $gameType == 'sequence' ? 12 : 3;
                    $level = rand(1, max(1, (int)($maxLevel * $progressionFactor) + 1));
                    
                    // Ajustar a los límites reales
                    $level = min($level, $maxLevel);
                    
                    $successes = $level * rand(2, 5);
                    $errors = rand(0, max(0, 5 - (int)(5 * $progressionFactor)));
                    $score = ($level * 100) + ($successes * 10) - ($errors * 5);

                    GameSession::create([
                        'user_id' => $user->id,
                        'game_type' => $gameType,
                        'level' => $level,
                        'score' => max(10, $score),
                        'successes' => $successes,
                        'errors' => $errors,
                        'duration_seconds' => rand(30, 180),
                        'created_at' => $date->copy()->addHours(rand(8, 20)),
                        'updated_at' => $date,
                    ]);
                }
            }
        }

        $this->command->info('¡Historial de 3 meses sembrado correctamente para ' . $user->name . '!');
    }
}
