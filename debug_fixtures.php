<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Current date/time: " . now() . "\n\n";

echo "Checking fixtures with future kickoff times:\n";
$futureFixtures = DB::select("SELECT gameweek, home_team, away_team, kickoff_time, finished FROM fixtures WHERE kickoff_time > NOW() ORDER BY kickoff_time LIMIT 10");
foreach ($futureFixtures as $fixture) {
    echo "GW{$fixture->gameweek}: {$fixture->home_team} vs {$fixture->away_team} - {$fixture->kickoff_time} - Finished: " . ($fixture->finished ? 'Yes' : 'No') . "\n";
}

echo "\nChecking fixtures by gameweek (next upcoming per gameweek):\n";
$upcomingByGameweek = DB::select("
    SELECT f.gameweek, MIN(f.kickoff_time) as earliest_kickoff, COUNT(*) as total_fixtures
    FROM fixtures f
    WHERE f.kickoff_time > NOW() AND f.finished = 0
    GROUP BY f.gameweek
    ORDER BY f.gameweek
    LIMIT 10
");
foreach ($upcomingByGameweek as $gw) {
    echo "GW{$gw->gameweek}: {$gw->total_fixtures} fixtures, earliest: {$gw->earliest_kickoff}\n";
}

echo "\nChecking if there are any fixtures at all with future dates:\n";
$count = DB::select("SELECT COUNT(*) as count FROM fixtures WHERE kickoff_time > NOW()")[0]->count;
echo "Future fixtures: $count\n";

echo "\nChecking sample fixture data:\n";
$sample = DB::select("SELECT gameweek, kickoff_time, finished FROM fixtures ORDER BY gameweek, kickoff_time LIMIT 20");
foreach ($sample as $fixture) {
    echo "GW{$fixture->gameweek}: {$fixture->kickoff_time} - Finished: " . ($fixture->finished ? 'Yes' : 'No') . "\n";
}
