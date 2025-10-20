<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Latest gameweek data:\n";
$latest = DB::select('SELECT player_id, gameweek, total_points, now_cost, selected_by_percent, form FROM player_stats WHERE gameweek = (SELECT MAX(gameweek) FROM player_stats) ORDER BY total_points DESC LIMIT 10');
foreach ($latest as $player) {
    echo "Player {$player->player_id} - GW{$player->gameweek} - {$player->total_points}pts - £" . ($player->now_cost/10) . "m - {$player->selected_by_percent}% - Form: {$player->form}\n";
}

echo "\nTop players by total points:\n";
$topPlayers = DB::select('
    SELECT p.web_name, t.short_name, ps.total_points, ps.now_cost, ps.selected_by_percent, ps.form
    FROM player_stats ps
    JOIN players p ON ps.player_id = p.fpl_id
    JOIN teams t ON p.team_code = t.fpl_code
    WHERE ps.gameweek = (SELECT MAX(gameweek) FROM player_stats)
    ORDER BY ps.total_points DESC
    LIMIT 10
');
foreach ($topPlayers as $player) {
    echo "{$player->web_name} ({$player->short_name}) - {$player->total_points}pts - £" . ($player->now_cost/10) . "m - {$player->selected_by_percent}% - Form: {$player->form}\n";
}
