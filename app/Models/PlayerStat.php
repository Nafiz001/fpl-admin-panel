<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerStat extends Model
{
    protected $table = 'player_stats';

    protected $fillable = [
        'player_id', 'gameweek', 'first_name', 'second_name', 'web_name',
        'status', 'news', 'news_added', 'chance_of_playing_next_round',
        'chance_of_playing_this_round', 'now_cost', 'now_cost_rank',
        'now_cost_rank_type', 'cost_change_event', 'cost_change_event_fall',
        'cost_change_start', 'cost_change_start_fall', 'selected_by_percent',
        'selected_rank', 'selected_rank_type', 'total_points', 'event_points',
        'points_per_game', 'points_per_game_rank', 'points_per_game_rank_type',
        'minutes', 'goals_scored', 'assists', 'clean_sheets', 'goals_conceded',
        'own_goals', 'penalties_saved', 'penalties_missed', 'yellow_cards',
        'red_cards', 'saves', 'starts', 'bonus', 'bps', 'form', 'form_rank',
        'form_rank_type', 'value_form', 'value_season', 'dreamteam_count',
        'transfers_in', 'transfers_in_event', 'transfers_out', 'transfers_out_event',
        'ep_next', 'ep_this', 'expected_goals', 'expected_assists',
        'expected_goal_involvements', 'expected_goals_conceded',
        'expected_goals_per_90', 'expected_assists_per_90',
        'expected_goal_involvements_per_90', 'expected_goals_conceded_per_90',
        'influence', 'creativity', 'threat', 'ict_index', 'influence_rank',
        'influence_rank_type', 'creativity_rank', 'creativity_rank_type',
        'threat_rank', 'threat_rank_type', 'ict_index_rank', 'ict_index_rank_type',
        'corners_and_indirect_freekicks_order', 'direct_freekicks_order',
        'penalties_order'
    ];

    protected $casts = [
        'player_id' => 'integer',
        'gameweek' => 'integer',
        'news_added' => 'datetime',
        'now_cost' => 'integer',
        'total_points' => 'integer',
        'event_points' => 'integer',
        'points_per_game' => 'decimal:2',
        'selected_by_percent' => 'decimal:2',
        'form' => 'decimal:1',
        'value_form' => 'decimal:2',
        'value_season' => 'decimal:2',
        'expected_goals' => 'decimal:2',
        'expected_assists' => 'decimal:2',
        'expected_goal_involvements' => 'decimal:2',
        'expected_goals_conceded' => 'decimal:2',
        'influence' => 'decimal:1',
        'creativity' => 'decimal:1',
        'threat' => 'decimal:1',
        'ict_index' => 'decimal:1',
    ];

    public function player()
    {
        return $this->belongsTo(Player::class, 'player_id', 'fpl_id');
    }

    public function gameweekData()
    {
        return $this->belongsTo(Gameweek::class, 'gameweek', 'gameweek_id');
    }

    public function getCostInPoundsAttribute()
    {
        return $this->now_cost / 10;
    }

    public function getValueAttribute()
    {
        return $this->total_points > 0 ? round($this->total_points / $this->getCostInPoundsAttribute(), 2) : 0;
    }
}
