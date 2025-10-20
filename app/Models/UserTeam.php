<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTeam extends Model
{
    protected $table = 'user_teams';

    protected $fillable = [
        'user_id', 'gameweek_id', 'team_name', 'formation',
        'goalkeeper', 'defenders', 'midfielders', 'forwards',
        'bench', 'captain', 'vice_captain', 'total_cost',
        'points', 'transfers_made', 'hits_taken'
    ];

    protected $casts = [
        'defenders' => 'array',
        'midfielders' => 'array',
        'forwards' => 'array',
        'bench' => 'array',
        'total_cost' => 'decimal:1',
        'points' => 'integer',
        'transfers_made' => 'integer',
        'hits_taken' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gameweek()
    {
        return $this->belongsTo(Gameweek::class, 'gameweek_id', 'gameweek_id');
    }

    public function getGoalkeeperPlayerAttribute()
    {
        return Player::where('fpl_id', $this->goalkeeper)->first();
    }

    public function getCaptainPlayerAttribute()
    {
        return Player::where('fpl_id', $this->captain)->first();
    }

    public function getViceCaptainPlayerAttribute()
    {
        return Player::where('fpl_id', $this->vice_captain)->first();
    }

    public function getAllPlayersAttribute()
    {
        $allPlayerIds = array_merge(
            [$this->goalkeeper],
            $this->defenders ?? [],
            $this->midfielders ?? [],
            $this->forwards ?? [],
            $this->bench ?? []
        );

        return Player::whereIn('fpl_id', $allPlayerIds)->get();
    }

    public function getStartingXIAttribute()
    {
        $startingIds = array_merge(
            [$this->goalkeeper],
            $this->defenders ?? [],
            $this->midfielders ?? [],
            $this->forwards ?? []
        );

        return Player::whereIn('fpl_id', $startingIds)->get();
    }
}
