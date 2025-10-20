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
        Schema::create('fpl_admin_panel', function (Blueprint $table) {
            $table->id();
            $table->string('player_name');
            $table->string('team_name');
            $table->string('position');
            $table->decimal('price', 4, 1);
            $table->integer('total_points')->default(0);
            $table->integer('goals_scored')->default(0);
            $table->integer('assists')->default(0);
            $table->integer('clean_sheets')->default(0);
            $table->integer('goals_conceded')->default(0);
            $table->integer('yellow_cards')->default(0);
            $table->integer('red_cards')->default(0);
            $table->integer('saves')->default(0);
            $table->integer('bonus_points')->default(0);
            $table->integer('minutes_played')->default(0);
            $table->integer('gameweek')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Add indexes for better performance
            $table->index(['team_name']);
            $table->index(['position']);
            $table->index(['gameweek']);
            $table->index(['total_points']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fpl_admin_panel');
    }
};
