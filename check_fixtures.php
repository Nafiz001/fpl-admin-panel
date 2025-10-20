<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Checking fixtures in database:\n";
$count = DB::select('SELECT COUNT(*) as count FROM fixtures')[0]->count;
echo "Total fixtures: $count\n";

if ($count > 0) {
    echo "Sample fixtures:\n";
    $fixtures = DB::select('SELECT gameweek, home_team, away_team, finished, kickoff_time FROM fixtures LIMIT 10');
    foreach ($fixtures as $fixture) {
        echo "GW{$fixture->gameweek}: {$fixture->home_team} vs {$fixture->away_team} - Finished: " . ($fixture->finished ? 'Yes' : 'No') . " - Time: {$fixture->kickoff_time}\n";
    }

    echo "\nChecking upcoming fixtures:\n";
    $upcoming = DB::select('SELECT COUNT(*) as count FROM fixtures WHERE finished = 0')[0]->count;
    echo "Upcoming fixtures: $upcoming\n";

    if ($upcoming > 0) {
        $upcomingFixtures = DB::select('SELECT gameweek, home_team, away_team, kickoff_time FROM fixtures WHERE finished = 0 ORDER BY kickoff_time LIMIT 5');
        foreach ($upcomingFixtures as $fixture) {
            echo "GW{$fixture->gameweek}: {$fixture->home_team} vs {$fixture->away_team} - {$fixture->kickoff_time}\n";
        }
    }
} else {
    echo "No fixtures found in database\n";
}

echo "\nChecking FPL-Elo-Insights fixtures data:\n";
$dataPath = __DIR__ . '/FPL-Elo-Insights/data/2025-2026';
$gameweekDirs = glob($dataPath . '/By Gameweek/GW*', GLOB_ONLYDIR);

foreach ($gameweekDirs as $gwDir) {
    $gameweek = basename($gwDir);
    $fixturesFile = $gwDir . '/fixtures.csv';
    if (file_exists($fixturesFile)) {
        $lines = file($fixturesFile);
        $fixtureCount = count($lines) - 1; // Subtract header
        echo "$gameweek: $fixtureCount fixtures\n";
    } else {
        echo "$gameweek: No fixtures.csv found\n";
    }
}
