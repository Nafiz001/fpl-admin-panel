<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Deleting GW0 data from all tables...\n";

// Delete from fixtures
$fixturesDeleted = DB::delete('DELETE FROM fixtures WHERE gameweek = 0');
echo "Deleted $fixturesDeleted fixtures from GW0\n";

// Delete from player_gameweek_stats
$gwStatsDeleted = DB::delete('DELETE FROM player_gameweek_stats WHERE gameweek = 0');
echo "Deleted $gwStatsDeleted player gameweek stats from GW0\n";

// Delete from player_stats (if any)
$statsDeleted = DB::delete('DELETE FROM player_stats WHERE gameweek = 0');
echo "Deleted $statsDeleted player stats from GW0\n";

// Delete from gameweeks table
$gameweeksDeleted = DB::delete('DELETE FROM gameweeks WHERE gameweek_id = 0');
echo "Deleted $gameweeksDeleted gameweek records for GW0\n";

echo "GW0 data deletion completed.\n";
?>
