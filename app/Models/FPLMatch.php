<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FPLMatch extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'match_id', 'gameweek', 'kickoff_time', 'home_team', 'away_team',
        'home_team_elo', 'away_team_elo', 'home_score', 'away_score',
        'finished', 'tournament', 'home_possession', 'away_possession',
        'home_expected_goals_xg', 'away_expected_goals_xg', 'home_total_shots',
        'away_total_shots', 'home_shots_on_target', 'away_shots_on_target',
        'home_big_chances', 'away_big_chances', 'home_big_chances_missed',
        'away_big_chances_missed', 'home_accurate_passes', 'away_accurate_passes',
        'home_accurate_passes_pct', 'away_accurate_passes_pct', 'home_fouls_committed',
        'away_fouls_committed', 'home_corners', 'away_corners', 'home_xg_open_play',
        'away_xg_open_play', 'home_xg_set_play', 'away_xg_set_play',
        'home_yellow_cards', 'away_yellow_cards', 'home_red_cards', 'away_red_cards',
        'home_tackles_won', 'away_tackles_won', 'home_interceptions', 'away_interceptions',
        'home_blocks', 'away_blocks', 'home_clearances', 'away_clearances',
        'home_keeper_saves', 'away_keeper_saves', 'stats_processed', 'player_stats_processed'
    ];

    protected $casts = [
        'kickoff_time' => 'datetime',
        'home_team_elo' => 'decimal:2',
        'away_team_elo' => 'decimal:2',
        'finished' => 'boolean',
        'home_possession' => 'decimal:2',
        'away_possession' => 'decimal:2',
        'home_expected_goals_xg' => 'decimal:2',
        'away_expected_goals_xg' => 'decimal:2',
        'home_accurate_passes_pct' => 'decimal:2',
        'away_accurate_passes_pct' => 'decimal:2',
        'home_xg_open_play' => 'decimal:2',
        'away_xg_open_play' => 'decimal:2',
        'home_xg_set_play' => 'decimal:2',
        'away_xg_set_play' => 'decimal:2',
        'stats_processed' => 'boolean',
        'player_stats_processed' => 'boolean',
    ];

    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team', 'fpl_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team', 'fpl_id');
    }

    public function gameweekData()
    {
        return $this->belongsTo(Gameweek::class, 'gameweek', 'gameweek_id');
    }

    public function getResultAttribute()
    {
        if (!$this->finished) {
            return 'Not Played';
        }

        return $this->home_score . ' - ' . $this->away_score;
    }

    public function getWinnerAttribute()
    {
        if (!$this->finished) {
            return null;
        }

        if ($this->home_score > $this->away_score) {
            return 'home';
        } elseif ($this->away_score > $this->home_score) {
            return 'away';
        } else {
            return 'draw';
        }
    }
}
