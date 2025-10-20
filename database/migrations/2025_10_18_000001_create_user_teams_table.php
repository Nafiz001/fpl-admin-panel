<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->default(1); // Default user for demo
            $table->integer('gameweek_id');
            $table->string('team_name')->default('My Team');
            $table->string('formation')->default('3-5-2');

            // Starting XI
            $table->integer('goalkeeper');
            $table->json('defenders'); // Array of player IDs
            $table->json('midfielders'); // Array of player IDs
            $table->json('forwards'); // Array of player IDs

            // Bench (4 players)
            $table->json('bench'); // Array of player IDs

            // Captain and Vice Captain
            $table->integer('captain');
            $table->integer('vice_captain');

            // Team stats
            $table->decimal('total_cost', 5, 1)->default(0); // In millions
            $table->integer('points')->default(0);
            $table->integer('transfers_made')->default(0);
            $table->integer('hits_taken')->default(0);

            $table->timestamps();

            // Indexes
            $table->index(['user_id', 'gameweek_id']);
            $table->unique(['user_id', 'gameweek_id']); // One team per user per gameweek
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_teams');
    }
};
