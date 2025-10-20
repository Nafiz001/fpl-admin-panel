<?php

/**
 * FPL Database Update Script
 *
 * This script updates the fpl_admin_panel database with the latest data
 * from the FPL-Elo-Insights folder.
 *
 * Usage: php update_fpl_database.php [options]
 * Options:
 *   --fresh        Clear all existing data and do a fresh import
 *   --gameweek=X   Update only specific gameweek (e.g., --gameweek=5)
 *   --teams        Update only teams data
 *   --players      Update only players data
 *   --stats        Update only player stats data
 *   --fixtures     Update only fixtures data
 *   --all          Update everything (default)
 */

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

class FPLDatabaseUpdater
{
    private $dataPath;
    private $currentSeason;

    public function __construct()
    {
        $this->dataPath = __DIR__ . '/FPL-Elo-Insights/data';
        $this->currentSeason = '2025-2026';
    }

    public function updateAll($fresh = false)
    {
        echo "🚀 Starting FPL Database Update...\n\n";

        if ($fresh) {
            $this->clearExistingData();
        }

        $this->updateTeams();
        $this->updatePlayers();
        $this->updateGameweeks();
        $this->updatePlayerStats();
        $this->updateFixtures();
        $this->updateMatches();

        echo "\n✅ Database update completed successfully!\n";
        $this->showUpdateSummary();
    }

    public function updateTeams()
    {
        echo "📋 Updating teams data...\n";

        $teamsFile = $this->dataPath . "/{$this->currentSeason}/teams.csv";
        if (!file_exists($teamsFile)) {
            echo "❌ Teams file not found: $teamsFile\n";
            return;
        }

        $handle = fopen($teamsFile, 'r');
        $header = fgetcsv($handle);
        $updated = 0;

        while (($data = fgetcsv($handle)) !== false) {
            $teamData = array_combine($header, $data);

            DB::table('teams')->updateOrInsert(
                ['fpl_code' => $teamData['code']],
                [
                    'fpl_id' => $teamData['id'] ?? 0,
                    'fpl_code' => $teamData['code'],
                    'name' => $teamData['name'],
                    'short_name' => $teamData['short_name'] ?? $teamData['name'],
                    'strength' => $teamData['strength'] ?? 3,
                    'strength_overall_home' => $teamData['strength_overall_home'] ?? 1200,
                    'strength_overall_away' => $teamData['strength_overall_away'] ?? 1200,
                    'strength_attack_home' => $teamData['strength_attack_home'] ?? 1200,
                    'strength_attack_away' => $teamData['strength_attack_away'] ?? 1200,
                    'strength_defence_home' => $teamData['strength_defence_home'] ?? 1200,
                    'strength_defence_away' => $teamData['strength_defence_away'] ?? 1200,
                    'pulse_id' => $teamData['pulse_id'] ?? 0,
                    'elo' => $teamData['elo'] ?? 1500.00,
                    'updated_at' => now()
                ]
            );
            $updated++;
        }

        fclose($handle);
        echo "✓ Updated $updated teams\n";
    }

    public function updatePlayers()
    {
        echo "⚽ Updating players data...\n";

        $playersFile = $this->dataPath . "/{$this->currentSeason}/players.csv";
        if (!file_exists($playersFile)) {
            echo "❌ Players file not found: $playersFile\n";
            return;
        }

        $handle = fopen($playersFile, 'r');
        $header = fgetcsv($handle);
        $updated = 0;

        while (($data = fgetcsv($handle)) !== false) {
            $playerData = array_combine($header, $data);

            DB::table('players')->updateOrInsert(
                ['fpl_id' => $playerData['player_id']],
                [
                    'fpl_code' => $playerData['player_code'] ?? 0,
                    'fpl_id' => $playerData['player_id'],
                    'first_name' => $playerData['first_name'] ?? '',
                    'second_name' => $playerData['second_name'] ?? '',
                    'web_name' => $playerData['web_name'] ?? $playerData['second_name'] ?? '',
                    'team_code' => $playerData['team_code'] ?? $playerData['team'] ?? 0,
                    'position' => $playerData['position'] ?? $this->getPositionFromElementType($playerData['element_type'] ?? 1),
                    'element_type' => $this->getElementTypeFromPosition($playerData['position'] ?? 'Unknown'),
                    'updated_at' => now()
                ]
            );
            $updated++;
        }

        fclose($handle);
        echo "✓ Updated $updated players\n";
    }

    public function updateGameweeks()
    {
        echo "📅 Updating gameweeks data...\n";

        $gameweekSummariesFile = $this->dataPath . "/{$this->currentSeason}/gameweek_summaries.csv";
        if (!file_exists($gameweekSummariesFile)) {
            echo "❌ Gameweek summaries file not found\n";
            return;
        }

        $handle = fopen($gameweekSummariesFile, 'r');
        $header = fgetcsv($handle);
        $updated = 0;

        while (($data = fgetcsv($handle)) !== false) {
            $gwData = array_combine($header, $data);

            DB::table('gameweeks')->updateOrInsert(
                ['gameweek_id' => $gwData['id']],
                [
                    'gameweek_id' => $gwData['id'],
                    'name' => $gwData['name'] ?? "Gameweek " . $gwData['id'],
                    'deadline_time' => !empty($gwData['deadline_time']) ? date('Y-m-d H:i:s', strtotime($gwData['deadline_time'])) : null,
                    'average_entry_score' => $gwData['average_entry_score'] ?? 0,
                    'finished' => isset($gwData['finished']) ? ($gwData['finished'] === 'True' || $gwData['finished'] === '1') : false,
                    'highest_score' => !empty($gwData['highest_score']) ? (int)$gwData['highest_score'] : null,
                    'is_current' => isset($gwData['is_current']) ? ($gwData['is_current'] === 'True' || $gwData['is_current'] === '1') : false,
                    'is_next' => isset($gwData['is_next']) ? ($gwData['is_next'] === 'True' || $gwData['is_next'] === '1') : false,
                    'most_captained' => !empty($gwData['most_captained']) ? (int)$gwData['most_captained'] : null,
                    'most_vice_captained' => !empty($gwData['most_vice_captained']) ? (int)$gwData['most_vice_captained'] : null,
                    'most_transferred_in' => !empty($gwData['most_transferred_in']) ? (int)$gwData['most_transferred_in'] : null,
                    'top_element' => !empty($gwData['top_element']) ? (int)$gwData['top_element'] : null,
                    'transfers_made' => $gwData['transfers_made'] ?? 0,
                    'updated_at' => now()
                ]
            );
            $updated++;
        }

        fclose($handle);
        echo "✓ Updated $updated gameweeks\n";
    }

    public function updatePlayerStats($specificGameweek = null)
    {
        echo "📊 Updating player stats data...\n";

        $gameweekDirs = glob($this->dataPath . "/{$this->currentSeason}/By Gameweek/GW*", GLOB_ONLYDIR);
        $totalUpdated = 0;

        foreach ($gameweekDirs as $gwDir) {
            $gameweek = (int)str_replace('GW', '', basename($gwDir));

            // Skip gameweek 0 as it seems to contain accumulated data
            if ($gameweek == 0) {
                continue;
            }

            if ($specificGameweek && $gameweek != $specificGameweek) {
                continue;
            }

            $gwStatsFile = $gwDir . '/player_gameweek_stats.csv';
            if (!file_exists($gwStatsFile)) {
                continue;
            }

            echo "  → Processing Gameweek $gameweek...\n";

            $handle = fopen($gwStatsFile, 'r');
            $header = fgetcsv($handle);
            $gwUpdated = 0;

            while (($data = fgetcsv($handle)) !== false) {
                $statsData = array_combine($header, $data);

                // Insert gameweek stats
                DB::table('player_gameweek_stats')->updateOrInsert(
                    [
                        'player_id' => $statsData['id'],
                        'gameweek' => $gameweek
                    ],
                    [
                        'player_id' => $statsData['id'],
                        'gameweek' => $gameweek,
                        'element_type' => $statsData['element_type'] ?? 1,
                        'first_name' => $statsData['first_name'] ?? '',
                        'second_name' => $statsData['second_name'] ?? '',
                        'web_name' => $statsData['web_name'] ?? '',
                        'status' => $statsData['status'] ?? 'a',
                        'now_cost' => $statsData['now_cost'] ?? 0,
                        'total_points' => $statsData['total_points'] ?? 0,
                        'event_points' => $statsData['event_points'] ?? 0,
                        'minutes' => is_numeric($statsData['minutes'] ?? 0) ? $statsData['minutes'] : 0,
                        'goals_scored' => $statsData['goals_scored'] ?? 0,
                        'assists' => $statsData['assists'] ?? 0,
                        'clean_sheets' => $statsData['clean_sheets'] ?? 0,
                        'goals_conceded' => $statsData['goals_conceded'] ?? 0,
                        'saves' => $statsData['saves'] ?? 0,
                        'yellow_cards' => $statsData['yellow_cards'] ?? 0,
                        'red_cards' => $statsData['red_cards'] ?? 0,
                        'penalties_saved' => $statsData['penalties_saved'] ?? 0,
                        'penalties_missed' => $statsData['penalties_missed'] ?? 0,
                        'own_goals' => $statsData['own_goals'] ?? 0,
                        'bonus' => $statsData['bonus'] ?? 0,
                        'bps' => $statsData['bps'] ?? 0,
                        'influence' => $statsData['influence'] ?? 0,
                        'creativity' => $statsData['creativity'] ?? 0,
                        'threat' => $statsData['threat'] ?? 0,
                        'ict_index' => $statsData['ict_index'] ?? 0,
                        'value' => $statsData['value'] ?? 0,
                        'transfers_balance' => $statsData['transfers_balance'] ?? 0,
                        'selected' => $statsData['selected'] ?? 0,
                        'transfers_in' => $statsData['transfers_in'] ?? 0,
                        'transfers_out' => $statsData['transfers_out'] ?? 0,
                        'updated_at' => now()
                    ]
                );

                // Also update season stats (cumulative up to this gameweek)
                $this->updateSeasonStats($statsData['id'], $gameweek);

                $gwUpdated++;
            }

            fclose($handle);
            $totalUpdated += $gwUpdated;
            echo "    ✓ $gwUpdated player stats updated for GW$gameweek\n";
        }

        echo "✓ Total player stats updated: $totalUpdated\n";
    }

    private function updateSeasonStats($playerId, $upToGameweek)
    {
        // Aggregate all gameweek stats up to the current gameweek
        $aggregatedStats = DB::select("
            SELECT
                player_id,
                MAX(gameweek) as gameweek,
                MAX(first_name) as first_name,
                MAX(second_name) as second_name,
                MAX(web_name) as web_name,
                MAX(element_type) as element_type,
                MAX(status) as status,
                MAX(now_cost) as now_cost,
                SUM(total_points) as total_points,
                MAX(event_points) as event_points,
                SUM(minutes) as minutes,
                SUM(goals_scored) as goals_scored,
                SUM(assists) as assists,
                SUM(clean_sheets) as clean_sheets,
                SUM(goals_conceded) as goals_conceded,
                SUM(saves) as saves,
                SUM(yellow_cards) as yellow_cards,
                SUM(red_cards) as red_cards,
                SUM(penalties_saved) as penalties_saved,
                SUM(penalties_missed) as penalties_missed,
                SUM(own_goals) as own_goals,
                SUM(bonus) as bonus,
                SUM(bps) as bps,
                MAX(influence) as influence,
                MAX(creativity) as creativity,
                MAX(threat) as threat,
                MAX(ict_index) as ict_index,
                MAX(value) as value,
                SUM(transfers_balance) as transfers_balance,
                MAX(selected) as selected,
                SUM(transfers_in) as transfers_in,
                SUM(transfers_out) as transfers_out
            FROM player_gameweek_stats
            WHERE player_id = ? AND gameweek <= ?
            GROUP BY player_id
        ", [$playerId, $upToGameweek]);

        if (!empty($aggregatedStats)) {
            $stats = $aggregatedStats[0];

            // Calculate additional metrics
            $gamesPlayed = DB::select("SELECT COUNT(*) as games FROM player_gameweek_stats WHERE player_id = ? AND gameweek <= ? AND minutes > 0", [$playerId, $upToGameweek])[0]->games;
            $pointsPerGame = $gamesPlayed > 0 ? round($stats->total_points / $gamesPlayed, 2) : 0;

            // Calculate form (average of last 5 gameweeks if available)
            $formGameweeks = DB::select("SELECT total_points FROM player_gameweek_stats WHERE player_id = ? AND gameweek <= ? ORDER BY gameweek DESC LIMIT 5", [$playerId, $upToGameweek]);
            $form = 0;
            if (count($formGameweeks) >= 1) {
                $formTotal = 0;
                foreach ($formGameweeks as $gw) {
                    $formTotal += $gw->total_points;
                }
                $form = round(min($formTotal / count($formGameweeks), 99.9), 1); // Cap at 99.9 for database
            }

            // Calculate selected_by_percent (this might need adjustment based on actual FPL data)
            $selectedByPercent = 0; // Placeholder - would need actual selection data

            DB::table('player_stats')->updateOrInsert(
                [
                    'player_id' => $stats->player_id,
                    'gameweek' => $upToGameweek
                ],
                [
                    'player_id' => $stats->player_id,
                    'gameweek' => $upToGameweek,
                    'first_name' => $stats->first_name,
                    'second_name' => $stats->second_name,
                    'web_name' => $stats->web_name,
                    'status' => $stats->status,
                    'now_cost' => $stats->now_cost * 10, // Convert to FPL format (multiply by 10)
                    'total_points' => $stats->total_points,
                    'event_points' => $stats->event_points,
                    'points_per_game' => $pointsPerGame,
                    'minutes' => $stats->minutes,
                    'goals_scored' => $stats->goals_scored,
                    'assists' => $stats->assists,
                    'clean_sheets' => $stats->clean_sheets,
                    'goals_conceded' => $stats->goals_conceded,
                    'saves' => $stats->saves,
                    'yellow_cards' => $stats->yellow_cards,
                    'red_cards' => $stats->red_cards,
                    'penalties_saved' => $stats->penalties_saved,
                    'penalties_missed' => $stats->penalties_missed,
                    'own_goals' => $stats->own_goals,
                    'bonus' => $stats->bonus,
                    'bps' => $stats->bps,
                    'form' => $form,
                    'influence' => $stats->influence,
                    'creativity' => $stats->creativity,
                    'threat' => $stats->threat,
                    'ict_index' => $stats->ict_index,
                    'transfers_in' => $stats->transfers_in,
                    'transfers_out' => $stats->transfers_out,
                    'selected_by_percent' => $selectedByPercent,
                    'updated_at' => now()
                ]
            );
        }
    }    public function updateFixtures()
    {
        echo "🏆 Updating fixtures data...\n";

        $gameweekDirs = glob($this->dataPath . "/{$this->currentSeason}/By Gameweek/GW*", GLOB_ONLYDIR);
        $totalUpdated = 0;

        foreach ($gameweekDirs as $gwDir) {
            $gameweek = (int)str_replace('GW', '', basename($gwDir));
            $fixturesFile = $gwDir . '/fixtures.csv';

            if (!file_exists($fixturesFile)) {
                continue;
            }

            $handle = fopen($fixturesFile, 'r');
            $header = fgetcsv($handle);
            $gwUpdated = 0;

            while (($data = fgetcsv($handle)) !== false) {
                $fixtureData = array_combine($header, $data);

                // Skip invalid records where teams are missing
                if (empty($fixtureData['home_team']) || empty($fixtureData['away_team'])) {
                    continue;
                }

                DB::table('fixtures')->updateOrInsert(
                    ['match_id' => $fixtureData['match_id']],
                    [
                        'fixture_id' => !empty($fixtureData['fotmob_id']) ? (int)$fixtureData['fotmob_id'] : 0,
                        'match_id' => $fixtureData['match_id'],
                        'gameweek' => $gameweek,
                        'home_team' => !empty($fixtureData['home_team']) ? (int)$fixtureData['home_team'] : 0,
                        'away_team' => !empty($fixtureData['away_team']) ? (int)$fixtureData['away_team'] : 0,
                        'home_team_elo' => !empty($fixtureData['home_team_elo']) ? (float)$fixtureData['home_team_elo'] : null,
                        'away_team_elo' => !empty($fixtureData['away_team_elo']) ? (float)$fixtureData['away_team_elo'] : null,
                        'home_score' => !empty($fixtureData['home_score']) ? (int)$fixtureData['home_score'] : null,
                        'away_score' => !empty($fixtureData['away_score']) ? (int)$fixtureData['away_score'] : null,
                        'kickoff_time' => isset($fixtureData['kickoff_time']) && !empty($fixtureData['kickoff_time']) ? date('Y-m-d H:i:s', strtotime($fixtureData['kickoff_time'])) : null,
                        'finished' => isset($fixtureData['finished']) ? ($fixtureData['finished'] === 'True' || $fixtureData['finished'] === '1') : false,
                        'tournament' => $fixtureData['tournament'] ?? 'prem',
                        'tournament' => $fixtureData['tournament'] ?? 'prem',
                        'updated_at' => now()
                    ]
                );
                $gwUpdated++;
            }

            fclose($handle);
            $totalUpdated += $gwUpdated;
        }

        echo "✓ Updated $totalUpdated fixtures\n";
    }

    public function updateMatches()
    {
        echo "⚽ Updating matches data...\n";

        $gameweekDirs = glob($this->dataPath . "/{$this->currentSeason}/By Gameweek/GW*", GLOB_ONLYDIR);
        $totalUpdated = 0;

        foreach ($gameweekDirs as $gwDir) {
            $gameweek = (int)str_replace('GW', '', basename($gwDir));
            $matchesFile = $gwDir . '/matches.csv';

            if (!file_exists($matchesFile)) {
                continue;
            }

            $handle = fopen($matchesFile, 'r');
            $header = fgetcsv($handle);
            $gwUpdated = 0;

            while (($data = fgetcsv($handle)) !== false) {
                $matchData = array_combine($header, $data);

                DB::table('matches')->updateOrInsert(
                    ['fpl_id' => $matchData['id']],
                    [
                        'fpl_id' => $matchData['id'],
                        'gameweek' => $gameweek,
                        'team_h' => $matchData['team_h'] ?? 0,
                        'team_a' => $matchData['team_a'] ?? 0,
                        'team_h_score' => $matchData['team_h_score'] ?? 0,
                        'team_a_score' => $matchData['team_a_score'] ?? 0,
                        'kickoff_time' => isset($matchData['kickoff_time']) ? date('Y-m-d H:i:s', strtotime($matchData['kickoff_time'])) : null,
                        'finished' => isset($matchData['finished']) ? (bool)$matchData['finished'] : true,
                        'started' => isset($matchData['started']) ? (bool)$matchData['started'] : true,
                        'updated_at' => now()
                    ]
                );
                $gwUpdated++;
            }

            fclose($handle);
            $totalUpdated += $gwUpdated;
        }

        echo "✓ Updated $totalUpdated matches\n";
    }

    public function clearExistingData()
    {
        echo "🗑️ Clearing existing data for fresh import...\n";

        DB::table('player_gameweek_stats')->truncate();
        DB::table('player_match_stats')->truncate();
        DB::table('fixtures')->truncate();
        DB::table('matches')->truncate();
        DB::table('gameweeks')->truncate();

        echo "✓ Existing data cleared\n";
    }

    public function showUpdateSummary()
    {
        echo "\n📊 DATABASE UPDATE SUMMARY:\n";
        echo "════════════════════════════════════════\n";

        $tables = [
            'teams' => '🏆 Teams',
            'players' => '⚽ Players',
            'gameweeks' => '📅 Gameweeks',
            'player_gameweek_stats' => '📊 Player Stats',
            'fixtures' => '🏆 Fixtures',
            'matches' => '⚽ Matches'
        ];

        foreach ($tables as $table => $label) {
            $count = DB::table($table)->count();
            echo sprintf("%-20s: %s records\n", $label, number_format($count));
        }

        echo "\n🚀 Your FPL Admin Panel is now up to date!\n";
        echo "📱 View at: http://127.0.0.1:8000\n";
    }

    private function getPositionFromElementType($elementType)
    {
        $positions = [1 => 'Goalkeeper', 2 => 'Defender', 3 => 'Midfielder', 4 => 'Forward'];
        return $positions[$elementType] ?? 'Unknown';
    }

    private function getElementTypeFromPosition($position)
    {
        $elementTypes = [
            'Goalkeeper' => 1,
            'Defender' => 2,
            'Midfielder' => 3,
            'Forward' => 4
        ];
        return $elementTypes[$position] ?? 1;
    }
}

// Parse command line arguments
$options = getopt('', ['fresh', 'gameweek:', 'teams', 'players', 'stats', 'fixtures', 'all']);

$updater = new FPLDatabaseUpdater();

// Determine what to update based on arguments
if (isset($options['fresh'])) {
    $updater->updateAll(true);
} elseif (isset($options['teams'])) {
    $updater->updateTeams();
} elseif (isset($options['players'])) {
    $updater->updatePlayers();
} elseif (isset($options['stats'])) {
    $gameweek = isset($options['gameweek']) ? (int)$options['gameweek'] : null;
    $updater->updatePlayerStats($gameweek);
} elseif (isset($options['fixtures'])) {
    $updater->updateFixtures();
} elseif (isset($options['gameweek'])) {
    $gameweek = (int)$options['gameweek'];
    echo "🎯 Updating data for Gameweek $gameweek only...\n\n";
    $updater->updatePlayerStats($gameweek);
} else {
    // Default: update everything
    $updater->updateAll();
}
