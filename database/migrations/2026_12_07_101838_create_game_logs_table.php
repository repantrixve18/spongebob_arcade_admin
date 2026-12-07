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
    Schema::create('game_logs', function (Blueprint $table) {
        $table->id();
        $table->string('player_name')->default('Guest');
        $table->string('game_name'); // Plankton Heist, Jellyfish Catch, Quiz
        $table->string('character_used')->nullable(); // SpongeBob, Patrick, dll
        $table->integer('score')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_logs');
    }
};
