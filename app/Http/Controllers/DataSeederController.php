<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Services\SQLExecutorService;

class DataSeederController extends Controller
{
    protected $sqlExecutor;

    public function __construct(SQLExecutorService $sqlExecutor)
    {
        $this->sqlExecutor = $sqlExecutor;
    }

    public function seedDatabase()
    {
        try {
            $this->logQuery("Starting database seeding process");

            // Clear existing data
            $this->clearTables();

            // Seed teams
            $this->seedTeams();

            // Seed players
            $this->seedPlayers();

            // Seed gameweeks
            $this->seedGameweeks();

            // Seed player stats
            $this->seedPlayerStats();

            return response()->json([
                'success' => true,
                'message' => 'Database seeded successfully with sample FPL data!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error seeding database: ' . $e->getMessage()
            ], 500);
        }
    }

    private function clearTables()
    {
        $queries = [
            "SET FOREIGN_KEY_CHECKS = 0",
            "TRUNCATE TABLE player_stats",
            "TRUNCATE TABLE player_gameweek_stats",
            "TRUNCATE TABLE player_match_stats",
            "TRUNCATE TABLE matches",
            "TRUNCATE TABLE fixtures",
            "TRUNCATE TABLE gameweeks",
            "TRUNCATE TABLE players",
            "TRUNCATE TABLE teams",
            "TRUNCATE TABLE user_teams",
            "SET FOREIGN_KEY_CHECKS = 1"
        ];

        foreach ($queries as $query) {
            $this->logQuery($query);
            DB::statement($query);
        }
    }

    private function seedTeams()
    {
        $teams = [
            ['id' => 1, 'fpl_code' => 3, 'fpl_id' => 1, 'name' => 'Arsenal', 'short_name' => 'ARS', 'strength' => 4, 'elo' => 1850.0],
            ['id' => 2, 'fpl_code' => 7, 'fpl_id' => 2, 'name' => 'Aston Villa', 'short_name' => 'AVL', 'strength' => 3, 'elo' => 1650.0],
            ['id' => 3, 'fpl_code' => 91, 'fpl_id' => 3, 'name' => 'Bournemouth', 'short_name' => 'BOU', 'strength' => 2, 'elo' => 1450.0],
            ['id' => 4, 'fpl_code' => 94, 'fpl_id' => 4, 'name' => 'Brentford', 'short_name' => 'BRE', 'strength' => 2, 'elo' => 1500.0],
            ['id' => 5, 'fpl_code' => 36, 'fpl_id' => 5, 'name' => 'Brighton', 'short_name' => 'BHA', 'strength' => 3, 'elo' => 1600.0],
            ['id' => 6, 'fpl_code' => 90, 'fpl_id' => 6, 'name' => 'Burnley', 'short_name' => 'BUR', 'strength' => 2, 'elo' => 1400.0],
            ['id' => 7, 'fpl_code' => 8, 'fpl_id' => 7, 'name' => 'Chelsea', 'short_name' => 'CHE', 'strength' => 4, 'elo' => 1750.0],
            ['id' => 8, 'fpl_code' => 31, 'fpl_id' => 8, 'name' => 'Crystal Palace', 'short_name' => 'CRY', 'strength' => 3, 'elo' => 1550.0],
            ['id' => 9, 'fpl_code' => 11, 'fpl_id' => 9, 'name' => 'Everton', 'short_name' => 'EVE', 'strength' => 2, 'elo' => 1500.0],
            ['id' => 10, 'fpl_code' => 54, 'fpl_id' => 10, 'name' => 'Fulham', 'short_name' => 'FUL', 'strength' => 3, 'elo' => 1550.0],
            ['id' => 11, 'fpl_code' => 2, 'fpl_id' => 11, 'name' => 'Ipswich', 'short_name' => 'IPS', 'strength' => 2, 'elo' => 1350.0],
            ['id' => 12, 'fpl_code' => 13, 'fpl_id' => 12, 'name' => 'Leicester', 'short_name' => 'LEI', 'strength' => 2, 'elo' => 1450.0],
            ['id' => 13, 'fpl_code' => 14, 'fpl_id' => 13, 'name' => 'Liverpool', 'short_name' => 'LIV', 'strength' => 5, 'elo' => 1950.0],
            ['id' => 14, 'fpl_code' => 43, 'fpl_id' => 14, 'name' => 'Manchester City', 'short_name' => 'MCI', 'strength' => 5, 'elo' => 2000.0],
            ['id' => 15, 'fpl_code' => 1, 'fpl_id' => 15, 'name' => 'Manchester Utd', 'short_name' => 'MUN', 'strength' => 4, 'elo' => 1700.0],
            ['id' => 16, 'fpl_code' => 4, 'fpl_id' => 16, 'name' => 'Newcastle', 'short_name' => 'NEW', 'strength' => 4, 'elo' => 1750.0],
            ['id' => 17, 'fpl_code' => 17, 'fpl_id' => 17, 'name' => 'Nott\'m Forest', 'short_name' => 'NFO', 'strength' => 2, 'elo' => 1500.0],
            ['id' => 18, 'fpl_code' => 20, 'fpl_id' => 18, 'name' => 'Southampton', 'short_name' => 'SOU', 'strength' => 2, 'elo' => 1400.0],
            ['id' => 19, 'fpl_code' => 6, 'fpl_id' => 19, 'name' => 'Spurs', 'short_name' => 'TOT', 'strength' => 4, 'elo' => 1800.0],
            ['id' => 20, 'fpl_code' => 21, 'fpl_id' => 20, 'name' => 'West Ham', 'short_name' => 'WHU', 'strength' => 3, 'elo' => 1550.0],
            ['id' => 21, 'fpl_code' => 39, 'fpl_id' => 21, 'name' => 'Wolves', 'short_name' => 'WOL', 'strength' => 2, 'elo' => 1500.0]
        ];

        foreach ($teams as $team) {
            $query = "INSERT INTO teams (id, fpl_code, fpl_id, name, short_name, strength, strength_overall_home, strength_overall_away, strength_attack_home, strength_attack_away, strength_defence_home, strength_defence_away, elo, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

            $params = [
                $team['id'], $team['fpl_code'], $team['fpl_id'], $team['name'], $team['short_name'],
                $team['strength'], $team['strength'], $team['strength'], $team['strength'], $team['strength'],
                $team['strength'], $team['strength'], $team['elo']
            ];

            $this->logQuery($query . " [params: " . implode(', ', $params) . "]");
            DB::insert($query, $params);
        }
    }

    private function seedPlayers()
    {
        // Sample players for each team and position
        $players = [
            // Arsenal players
            ['fpl_code' => 1, 'fpl_id' => 1, 'first_name' => 'David', 'second_name' => 'Raya', 'web_name' => 'Raya', 'team_code' => 3, 'position' => 'GKP', 'element_type' => 1],
            ['fpl_code' => 2, 'fpl_id' => 2, 'first_name' => 'William', 'second_name' => 'Saliba', 'web_name' => 'Saliba', 'team_code' => 3, 'position' => 'DEF', 'element_type' => 2],
            ['fpl_code' => 3, 'fpl_id' => 3, 'first_name' => 'Gabriel', 'second_name' => 'dos Santos', 'web_name' => 'Gabriel', 'team_code' => 3, 'position' => 'DEF', 'element_type' => 2],
            ['fpl_code' => 4, 'fpl_id' => 4, 'first_name' => 'Martin', 'second_name' => 'Ødegaard', 'web_name' => 'Ødegaard', 'team_code' => 3, 'position' => 'MID', 'element_type' => 3],
            ['fpl_code' => 5, 'fpl_id' => 5, 'first_name' => 'Bukayo', 'second_name' => 'Saka', 'web_name' => 'Saka', 'team_code' => 3, 'position' => 'MID', 'element_type' => 3],
            ['fpl_code' => 6, 'fpl_id' => 6, 'first_name' => 'Kai', 'second_name' => 'Havertz', 'web_name' => 'Havertz', 'team_code' => 3, 'position' => 'FWD', 'element_type' => 4],

            // Liverpool players
            ['fpl_code' => 7, 'fpl_id' => 7, 'first_name' => 'Alisson', 'second_name' => 'Ramses Becker', 'web_name' => 'Alisson', 'team_code' => 14, 'position' => 'GKP', 'element_type' => 1],
            ['fpl_code' => 8, 'fpl_id' => 8, 'first_name' => 'Virgil', 'second_name' => 'van Dijk', 'web_name' => 'van Dijk', 'team_code' => 14, 'position' => 'DEF', 'element_type' => 2],
            ['fpl_code' => 9, 'fpl_id' => 9, 'first_name' => 'Andrew', 'second_name' => 'Robertson', 'web_name' => 'Robertson', 'team_code' => 14, 'position' => 'DEF', 'element_type' => 2],
            ['fpl_code' => 10, 'fpl_id' => 10, 'first_name' => 'Mohamed', 'second_name' => 'Salah', 'web_name' => 'Salah', 'team_code' => 14, 'position' => 'MID', 'element_type' => 3],
            ['fpl_code' => 11, 'fpl_id' => 11, 'first_name' => 'Luis', 'second_name' => 'Díaz', 'web_name' => 'Luis Díaz', 'team_code' => 14, 'position' => 'MID', 'element_type' => 3],
            ['fpl_code' => 12, 'fpl_id' => 12, 'first_name' => 'Darwin', 'second_name' => 'Núñez', 'web_name' => 'Darwin Núñez', 'team_code' => 14, 'position' => 'FWD', 'element_type' => 4],

            // Manchester City players
            ['fpl_code' => 13, 'fpl_id' => 13, 'first_name' => 'Ederson', 'second_name' => 'Santana de Moraes', 'web_name' => 'Ederson', 'team_code' => 43, 'position' => 'GKP', 'element_type' => 1],
            ['fpl_code' => 14, 'fpl_id' => 14, 'first_name' => 'John', 'second_name' => 'Stones', 'web_name' => 'Stones', 'team_code' => 43, 'position' => 'DEF', 'element_type' => 2],
            ['fpl_code' => 15, 'fpl_id' => 15, 'first_name' => 'Kyle', 'second_name' => 'Walker', 'web_name' => 'Walker', 'team_code' => 43, 'position' => 'DEF', 'element_type' => 2],
            ['fpl_code' => 16, 'fpl_id' => 16, 'first_name' => 'Kevin', 'second_name' => 'De Bruyne', 'web_name' => 'De Bruyne', 'team_code' => 43, 'position' => 'MID', 'element_type' => 3],
            ['fpl_code' => 17, 'fpl_id' => 17, 'first_name' => 'Phil', 'second_name' => 'Foden', 'web_name' => 'Foden', 'team_code' => 43, 'position' => 'MID', 'element_type' => 3],
            ['fpl_code' => 18, 'fpl_id' => 18, 'first_name' => 'Erling', 'second_name' => 'Haaland', 'web_name' => 'Haaland', 'team_code' => 43, 'position' => 'FWD', 'element_type' => 4],
        ];

        foreach ($players as $player) {
            $query = "INSERT INTO players (fpl_code, fpl_id, first_name, second_name, web_name, team_code, position, element_type, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

            $params = [
                $player['fpl_code'], $player['fpl_id'], $player['first_name'], $player['second_name'],
                $player['web_name'], $player['team_code'], $player['position'], $player['element_type']
            ];

            $this->logQuery($query . " [params: " . implode(', ', $params) . "]");
            DB::insert($query, $params);
        }
    }

    private function seedGameweeks()
    {
        for ($i = 1; $i <= 38; $i++) {
            $query = "INSERT INTO gameweeks (gameweek_id, name, deadline_time, deadline_time_epoch, deadline_time_game_offset, finished, is_previous, is_current, is_next, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

            $params = [
                $i,
                "Gameweek {$i}",
                date('Y-m-d H:i:s', strtotime("2024-08-16 +{$i} weeks")),
                strtotime("2024-08-16 +{$i} weeks"),
                0,
                $i < 20 ? 1 : 0, // First 19 gameweeks are finished
                $i == 19 ? 1 : 0, // GW 19 is previous
                $i == 20 ? 1 : 0, // GW 20 is current
                $i == 21 ? 1 : 0  // GW 21 is next
            ];

            $this->logQuery($query . " [params: " . implode(', ', $params) . "]");
            DB::insert($query, $params);
        }
    }

    private function seedPlayerStats()
    {
        // Sample player stats for gameweek 20
        $playerStats = [
            // Haaland - top scorer
            ['player_id' => 18, 'gameweek' => 20, 'first_name' => 'Erling', 'second_name' => 'Haaland', 'web_name' => 'Haaland', 'now_cost' => 150, 'total_points' => 195, 'event_points' => 12, 'points_per_game' => 10.3, 'form' => 8.5, 'selected_by_percent' => 68.5, 'minutes' => 1710, 'goals_scored' => 21, 'assists' => 8, 'clean_sheets' => 0, 'bonus' => 18, 'bps' => 445],

            // Salah
            ['player_id' => 10, 'gameweek' => 20, 'first_name' => 'Mohamed', 'second_name' => 'Salah', 'web_name' => 'Salah', 'now_cost' => 135, 'total_points' => 178, 'event_points' => 8, 'points_per_game' => 9.4, 'form' => 7.8, 'selected_by_percent' => 45.2, 'minutes' => 1650, 'goals_scored' => 15, 'assists' => 12, 'clean_sheets' => 0, 'bonus' => 15, 'bps' => 389],

            // Saka
            ['player_id' => 5, 'gameweek' => 20, 'first_name' => 'Bukayo', 'second_name' => 'Saka', 'web_name' => 'Saka', 'now_cost' => 108, 'total_points' => 156, 'event_points' => 6, 'points_per_game' => 8.2, 'form' => 6.5, 'selected_by_percent' => 32.1, 'minutes' => 1580, 'goals_scored' => 8, 'assists' => 15, 'clean_sheets' => 0, 'bonus' => 12, 'bps' => 334],

            // De Bruyne
            ['player_id' => 16, 'gameweek' => 20, 'first_name' => 'Kevin', 'second_name' => 'De Bruyne', 'web_name' => 'De Bruyne', 'now_cost' => 95, 'total_points' => 142, 'event_points' => 4, 'points_per_game' => 7.5, 'form' => 5.8, 'selected_by_percent' => 28.7, 'minutes' => 1420, 'goals_scored' => 6, 'assists' => 18, 'clean_sheets' => 0, 'bonus' => 8, 'bps' => 298],

            // van Dijk
            ['player_id' => 8, 'gameweek' => 20, 'first_name' => 'Virgil', 'second_name' => 'van Dijk', 'web_name' => 'van Dijk', 'now_cost' => 65, 'total_points' => 125, 'event_points' => 6, 'points_per_game' => 6.6, 'form' => 6.2, 'selected_by_percent' => 22.4, 'minutes' => 1710, 'goals_scored' => 3, 'assists' => 2, 'clean_sheets' => 11, 'bonus' => 8, 'bps' => 287],

            // Saliba
            ['player_id' => 2, 'gameweek' => 20, 'first_name' => 'William', 'second_name' => 'Saliba', 'web_name' => 'Saliba', 'now_cost' => 60, 'total_points' => 118, 'event_points' => 2, 'points_per_game' => 6.2, 'form' => 5.8, 'selected_by_percent' => 18.9, 'minutes' => 1680, 'goals_scored' => 2, 'assists' => 1, 'clean_sheets' => 9, 'bonus' => 6, 'bps' => 245],

            // Alisson
            ['player_id' => 7, 'gameweek' => 20, 'first_name' => 'Alisson', 'second_name' => 'Ramses Becker', 'web_name' => 'Alisson', 'now_cost' => 55, 'total_points' => 105, 'event_points' => 1, 'points_per_game' => 5.5, 'form' => 4.8, 'selected_by_percent' => 15.6, 'minutes' => 1710, 'goals_scored' => 0, 'assists' => 0, 'clean_sheets' => 11, 'saves' => 45, 'bonus' => 3, 'bps' => 189],
        ];

        foreach ($playerStats as $stat) {
            $query = "INSERT INTO player_stats (player_id, gameweek, first_name, second_name, web_name, now_cost, total_points, event_points, points_per_game, form, selected_by_percent, minutes, goals_scored, assists, clean_sheets, saves, bonus, bps, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

            $params = [
                $stat['player_id'], $stat['gameweek'], $stat['first_name'], $stat['second_name'],
                $stat['web_name'], $stat['now_cost'], $stat['total_points'], $stat['event_points'],
                $stat['points_per_game'], $stat['form'], $stat['selected_by_percent'], $stat['minutes'],
                $stat['goals_scored'], $stat['assists'], $stat['clean_sheets'],
                $stat['saves'] ?? 0, $stat['bonus'], $stat['bps']
            ];

            $this->logQuery($query . " [params: " . implode(', ', $params) . "]");
            DB::insert($query, $params);
        }
    }

    private function logQuery($query)
    {
        // Log to SQL history
        $this->sqlExecutor->logQuery($query, 'Database Seeding');
    }
}
