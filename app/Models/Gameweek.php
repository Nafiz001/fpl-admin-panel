<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gameweek extends Model
{
    protected $table = 'gameweeks';

    protected $fillable = [
        'gameweek_id', 'name', 'deadline_time', 'deadline_time_epoch',
        'deadline_time_game_offset', 'average_entry_score', 'highest_score',
        'finished', 'is_previous', 'is_current', 'is_next', 'chip_plays',
        'most_selected', 'most_transferred_in', 'most_captained',
        'most_vice_captained', 'top_element', 'top_element_info', 'transfers_made'
    ];

    protected $casts = [
        'gameweek_id' => 'integer',
        'deadline_time' => 'datetime',
        'deadline_time_epoch' => 'integer',
        'average_entry_score' => 'decimal:2',
        'highest_score' => 'integer',
        'finished' => 'boolean',
        'is_previous' => 'boolean',
        'is_current' => 'boolean',
        'is_next' => 'boolean',
        'chip_plays' => 'array',
        'top_element_info' => 'array',
    ];

    public function fixtures()
    {
        return $this->hasMany(Fixture::class, 'gameweek', 'gameweek_id');
    }

    public function matches()
    {
        return $this->hasMany(FPLMatch::class, 'gameweek', 'gameweek_id');
    }

    public function playerStats()
    {
        return $this->hasMany(PlayerStat::class, 'gameweek', 'gameweek_id');
    }

    public function gameweekStats()
    {
        return $this->hasMany(PlayerGameweekStat::class, 'gameweek', 'gameweek_id');
    }

    public static function getCurrentGameweek()
    {
        return self::where('is_current', true)->first();
    }

    public static function getNextGameweek()
    {
        return self::where('is_next', true)->first();
    }

    public static function getPreviousGameweek()
    {
        return self::where('is_previous', true)->first();
    }
}
