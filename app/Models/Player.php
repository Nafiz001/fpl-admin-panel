<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $table = 'players';

    protected $fillable = [
        'fpl_code', 'fpl_id', 'first_name', 'second_name', 'web_name',
        'team_code', 'position', 'element_type'
    ];

    protected $casts = [
        'fpl_code' => 'integer',
        'fpl_id' => 'integer',
        'team_code' => 'integer',
        'element_type' => 'integer',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_code', 'fpl_code');
    }

    public function playerStats()
    {
        return $this->hasMany(PlayerStat::class, 'player_id', 'fpl_id');
    }

    public function gameweekStats()
    {
        return $this->hasMany(PlayerGameweekStat::class, 'player_id', 'fpl_id');
    }

    public function matchStats()
    {
        return $this->hasMany(PlayerMatchStat::class, 'player_id', 'fpl_id');
    }

    public function getPositionNameAttribute()
    {
        $positions = [
            1 => 'Goalkeeper',
            2 => 'Defender',
            3 => 'Midfielder',
            4 => 'Forward'
        ];

        return $positions[$this->element_type] ?? 'Unknown';
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->second_name;
    }
}
