<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $table = 'teams';

    protected $fillable = [
        'fpl_code', 'fpl_id', 'name', 'short_name', 'strength',
        'strength_overall_home', 'strength_overall_away',
        'strength_attack_home', 'strength_attack_away',
        'strength_defence_home', 'strength_defence_away',
        'pulse_id', 'elo'
    ];

    protected $casts = [
        'elo' => 'decimal:2',
    ];

    public function players()
    {
        return $this->hasMany(Player::class, 'team_code', 'fpl_code');
    }

    public function homeFixtures()
    {
        return $this->hasMany(Fixture::class, 'home_team', 'fpl_id');
    }

    public function awayFixtures()
    {
        return $this->hasMany(Fixture::class, 'away_team', 'fpl_id');
    }

    public function homeMatches()
    {
        return $this->hasMany(FPLMatch::class, 'home_team', 'fpl_id');
    }

    public function awayMatches()
    {
        return $this->hasMany(FPLMatch::class, 'away_team', 'fpl_id');
    }
}
