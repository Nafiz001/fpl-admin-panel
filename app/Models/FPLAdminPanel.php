<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FPLAdminPanel extends Model
{
    protected $table = 'fpl_admin_panel';
    
    protected $fillable = [
        'player_name',
        'team_name', 
        'position',
        'price',
        'total_points',
        'goals_scored',
        'assists',
        'clean_sheets',
        'goals_conceded',
        'yellow_cards',
        'red_cards',
        'saves',
        'bonus_points',
        'minutes_played',
        'gameweek',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:1',
        'is_active' => 'boolean',
    ];

    // Scope for active players
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope for specific gameweek
    public function scopeGameweek($query, $gameweek)
    {
        return $query->where('gameweek', $gameweek);
    }

    // Scope for specific position
    public function scopePosition($query, $position)
    {
        return $query->where('position', $position);
    }

    // Scope for specific team
    public function scopeTeam($query, $team)
    {
        return $query->where('team_name', $team);
    }
}
