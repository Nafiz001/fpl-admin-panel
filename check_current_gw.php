<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Available gameweeks:\n";
$gameweeks = DB::select('SELECT gameweek_id, name FROM gameweeks ORDER BY gameweek_id');
foreach ($gameweeks as $gw) {
    echo "GW{$gw->gameweek_id}: {$gw->name}\n";
}

echo "\nCurrent date: " . now() . "\n";

// Find the current gameweek (the latest one that should be active)
// Since we're in October 2025 and the season started in August, let's assume GW8 is current
$currentGW = 8;
echo "Using current gameweek: $currentGW\n";

echo "\nFixtures for GW$currentGW:\n";
$fixtures = DB::select("
    SELECT f.*, ht.short_name as home_team, at.short_name as away_team
    FROM fixtures f
    JOIN teams ht ON f.home_team = ht.fpl_id
    JOIN teams at ON f.away_team = at.fpl_id
    WHERE f.gameweek = ?
    ORDER BY f.kickoff_time
", [$currentGW]);

echo "Found " . count($fixtures) . " fixtures for GW$currentGW\n";
foreach ($fixtures as $fixture) {
    echo "{$fixture->home_team} vs {$fixture->away_team} - {$fixture->kickoff_time}\n";
}
