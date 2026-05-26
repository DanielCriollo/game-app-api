<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('game_sessions', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('user_id')->constrained()->onDelete('cascade');
            $blueprint->string('game_type'); // 'memory_match', 'sequence', 'word_memory'
            $blueprint->integer('level')->default(1);
            $blueprint->integer('score')->default(0);
            $blueprint->integer('successes')->default(0);
            $blueprint->integer('errors')->default(0);
            $blueprint->integer('duration_seconds')->default(0);
            $blueprint->json('metadata')->nullable(); // Para datos específicos de cada juego
            $blueprint->timestamps();
            
            $blueprint->index(['user_id', 'game_type']);
            $blueprint->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_sessions');
    }
};
