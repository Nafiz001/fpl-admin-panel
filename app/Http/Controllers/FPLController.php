<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Player;
use App\Models\PlayerStat;
use App\Models\Gameweek;
use App\Models\FPLMatch;
use App\Models\UserTeam;
use App\Services\SQLExecutorService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FPLController extends Controller
{
    protected $sqlExecutor;

    public function __construct(SQLExecutorService $sqlExecutor)
    {
        $this->sqlExecutor = $sqlExecutor;
    }

    public function dashboard()
    {
        // Count basic statistics
        $teamsCount = Team::count();
        $playersCount = Player::count();
        $gameweeksCount = Gameweek::count();
        $currentGameweek = Gameweek::getCurrentGameweek();

        // Get top scorers - simplified query
        $topScorersQuery = "SELECT p.web_name, p.first_name, p.second_name, t.short_name as team,
                           COALESCE(ps.total_points, 0) as total_points,
                           COALESCE(ps.now_cost, 50) as now_cost,
                           COALESCE(ps.selected_by_percent, 0) as selected_by_percent,
                           COALESCE(ps.form, 0) as form,
                           p.fpl_id as player_id
                           FROM players p
                           LEFT JOIN player_stats ps ON p.fpl_id = ps.player_id
                           AND ps.gameweek = (SELECT MAX(gameweek) FROM player_stats WHERE gameweek IS NOT NULL)
                           JOIN teams t ON p.team_code = t.fpl_code
                           ORDER BY COALESCE(ps.total_points, 0) DESC LIMIT 10";

        $this->logQuery($topScorersQuery);
        $topScorers = DB::select($topScorersQuery);

        // Get most expensive players
        $mostExpensiveQuery = "SELECT p.web_name, p.first_name, p.second_name, t.short_name as team,
                              COALESCE(ps.now_cost, 50) as now_cost,
                              COALESCE(ps.total_points, 0) as total_points,
                              COALESCE(ps.selected_by_percent, 0) as selected_by_percent,
                              p.fpl_id as player_id
                              FROM players p
                              LEFT JOIN player_stats ps ON p.fpl_id = ps.player_id
                              AND ps.gameweek = (SELECT MAX(gameweek) FROM player_stats WHERE gameweek IS NOT NULL)
                              JOIN teams t ON p.team_code = t.fpl_code
                              ORDER BY COALESCE(ps.now_cost, 50) DESC LIMIT 10";

        $this->logQuery($mostExpensiveQuery);
        $mostExpensive = DB::select($mostExpensiveQuery);

        return view('fpl.dashboard', compact('teamsCount', 'playersCount', 'gameweeksCount', 'currentGameweek', 'topScorers', 'mostExpensive'));
    }

    public function players(Request $request)
    {
        $position = $request->get('position');
        $team = $request->get('team');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        $sortBy = $request->get('sort_by', 'total_points');
        $sortOrder = $request->get('sort_order', 'desc');

        // Build the query with logging
        $query = "SELECT p.*,
                  COALESCE(ps.now_cost, 50) as now_cost,
                  COALESCE(ps.total_points, 0) as total_points,
                  COALESCE(ps.selected_by_percent, 0) as selected_by_percent,
                  COALESCE(ps.points_per_game, 0) as points_per_game,
                  COALESCE(ps.form, 0) as form,
                  ps.gameweek, ps.first_name, ps.second_name, ps.web_name,
                  t.name as team_name, t.short_name as team_short
                  FROM players p
                  LEFT JOIN player_stats ps ON p.fpl_id = ps.player_id
                  AND ps.gameweek = (SELECT MAX(gameweek) FROM player_stats WHERE gameweek IS NOT NULL)
                  JOIN teams t ON p.team_code = t.fpl_code
                  WHERE 1=1";

        $params = [];

        if ($position) {
            $query .= " AND p.element_type = ?";
            $params[] = $position;
        }

        if ($team) {
            $query .= " AND p.team_code = ?";
            $params[] = $team;
        }

        if ($minPrice) {
            $query .= " AND COALESCE(ps.now_cost, 50) >= ?";
            $params[] = $minPrice * 10; // Convert to tenths
        }

        if ($maxPrice) {
            $query .= " AND COALESCE(ps.now_cost, 50) <= ?";
            $params[] = $maxPrice * 10; // Convert to tenths
        }

        $query .= " ORDER BY " . ($sortBy === 'total_points' ? 'COALESCE(ps.total_points, 0)' :
                   ($sortBy === 'now_cost' ? 'COALESCE(ps.now_cost, 50)' :
                   ($sortBy === 'selected_by_percent' ? 'COALESCE(ps.selected_by_percent, 0)' :
                   ($sortBy === 'form' ? 'COALESCE(ps.form, 0)' :
                   ($sortBy === 'points_per_game' ? 'COALESCE(ps.points_per_game, 0)' : 'ps.' . $sortBy))))) . " {$sortOrder}";

        $this->logQuery($query . " [params: " . implode(', ', $params) . "]");

        $players = DB::select($query, $params);

        // Get teams for filter
        $teamsQuery = "SELECT fpl_code, name, short_name FROM teams ORDER BY name";
        $this->logQuery($teamsQuery);
        $teams = DB::select($teamsQuery);

        return view('fpl.players', compact('players', 'teams', 'position', 'team', 'minPrice', 'maxPrice', 'sortBy', 'sortOrder'));
    }

    public function playerDetail($id)
    {
        // Validate ID
        if (!$id || $id <= 0) {
            abort(404, 'Invalid player ID');
        }

        $playerQuery = "SELECT p.*, t.name as team_name, t.short_name as team_short
                        FROM players p
                        JOIN teams t ON p.team_code = t.fpl_code
                        WHERE p.fpl_id = ?";

        $this->logQuery($playerQuery . " [params: {$id}]");
        $player = DB::select($playerQuery, [$id]);

        if (empty($player)) {
            abort(404, 'Player not found');
        }

        $player = $player[0];

        // Get player stats history
        $statsQuery = "SELECT * FROM player_stats WHERE player_id = ? ORDER BY gameweek DESC LIMIT 10";
        $this->logQuery($statsQuery . " [params: {$id}]");
        $stats = DB::select($statsQuery, [$id]);

        // Get gameweek stats if available
        $gameweekStatsQuery = "SELECT pgs.*, g.name as gameweek_name
                               FROM player_gameweek_stats pgs
                               JOIN gameweeks g ON pgs.gameweek = g.gameweek_id
                               WHERE pgs.player_id = ?
                               ORDER BY pgs.gameweek DESC LIMIT 10";
        $this->logQuery($gameweekStatsQuery . " [params: {$id}]");
        $gameweekStats = DB::select($gameweekStatsQuery, [$id]);

        return view('fpl.player-detail', compact('player', 'stats', 'gameweekStats'));
    }

    public function teams()
    {
        $teamsQuery = "SELECT t.id, t.fpl_code, t.fpl_id, t.name, t.short_name, t.strength,
                       t.strength_overall_home, t.strength_overall_away,
                       t.strength_attack_home, t.strength_attack_away,
                       t.strength_defence_home, t.strength_defence_away,
                       t.pulse_id, t.elo, t.created_at, t.updated_at,
                       COUNT(p.id) as player_count,
                       AVG(ps.total_points) as avg_points,
                       AVG(ps.now_cost) as avg_cost
                       FROM teams t
                       LEFT JOIN players p ON t.fpl_code = p.team_code
                       LEFT JOIN player_stats ps ON p.fpl_id = ps.player_id
                       AND ps.gameweek = (SELECT MAX(gameweek) FROM player_stats WHERE gameweek IS NOT NULL)
                       GROUP BY t.id, t.fpl_code, t.fpl_id, t.name, t.short_name, t.strength,
                                t.strength_overall_home, t.strength_overall_away,
                                t.strength_attack_home, t.strength_attack_away,
                                t.strength_defence_home, t.strength_defence_away,
                                t.pulse_id, t.elo, t.created_at, t.updated_at
                       ORDER BY t.name";

        $this->logQuery($teamsQuery);
        $teams = DB::select($teamsQuery);

        return view('fpl.teams', compact('teams'));
    }

    public function teamDetail($id)
    {
        $teamQuery = "SELECT * FROM teams WHERE fpl_id = ?";
        $this->logQuery($teamQuery . " [params: {$id}]");
        $team = DB::select($teamQuery, [$id]);

        if (empty($team)) {
            abort(404);
        }

        $team = $team[0];

        // Get team players with current stats
        $playersQuery = "SELECT p.*, ps.total_points, ps.now_cost, ps.selected_by_percent, ps.form
                         FROM players p
                         JOIN player_stats ps ON p.fpl_id = ps.player_id
                         WHERE p.team_code = ?
                         AND ps.gameweek = (SELECT MAX(gameweek) FROM player_stats)
                         ORDER BY ps.total_points DESC";

        $this->logQuery($playersQuery . " [params: {$team->fpl_code}]");
        $players = DB::select($playersQuery, [$team->fpl_code]);

        // Get upcoming fixtures grouped by gameweek (only next fixture per gameweek)
        $fixturesQuery = "SELECT f.*, ht.short_name as home_team_name, at.short_name as away_team_name
                          FROM fixtures f
                          JOIN teams ht ON f.home_team = ht.fpl_id
                          JOIN teams at ON f.away_team = at.fpl_id
                          WHERE (f.home_team = ? OR f.away_team = ?)
                          AND f.finished = 0
                          AND f.kickoff_time > NOW()
                          ORDER BY f.gameweek ASC, f.kickoff_time ASC";

        $this->logQuery($fixturesQuery . " [params: {$id}, {$id}]");
        $allFixtures = DB::select($fixturesQuery, [$id, $id]);

        // Group by gameweek and take only the first fixture per gameweek
        $fixtures = [];
        $seenGameweeks = [];
        foreach ($allFixtures as $fixture) {
            if (!in_array($fixture->gameweek, $seenGameweeks)) {
                $fixtures[] = $fixture;
                $seenGameweeks[] = $fixture->gameweek;
                if (count($fixtures) >= 5) break; // Limit to 5 gameweeks
            }
        }

        return view('fpl.team-detail', compact('team', 'players', 'fixtures'));
    }

    public function myTeam()
    {
        // For demo purposes, we'll create a sample team or load user's team
        $currentGameweek = Gameweek::getCurrentGameweek();

        // If no current gameweek exists, use a default fallback
        if (!$currentGameweek) {
            $currentGameweek = (object)[
                'gameweek_id' => 1,
                'name' => 'Gameweek 1'
            ];
        }

        // Check if user has a team for current gameweek
        $teamQuery = "SELECT * FROM user_teams WHERE user_id = 1 AND gameweek_id = ?";
        $this->logQuery($teamQuery . " [params: {$currentGameweek->gameweek_id}]");

        // For now, let's create a sample team structure
        $sampleTeam = [
            'formation' => '3-5-2',
            'total_cost' => 1000,
            'points' => 0,
            'transfers_made' => 0
        ];

        // Get all players for team selection
        $playersQuery = "SELECT p.*,
                         COALESCE(ps.now_cost, 50) as now_cost,
                         COALESCE(ps.total_points, 0) as total_points,
                         t.short_name as team_short
                         FROM players p
                         LEFT JOIN player_stats ps ON p.fpl_id = ps.player_id
                         AND ps.gameweek = (SELECT MAX(gameweek) FROM player_stats WHERE gameweek IS NOT NULL)
                         JOIN teams t ON p.team_code = t.fpl_code
                         ORDER BY p.element_type, COALESCE(ps.total_points, 0) DESC";

        $this->logQuery($playersQuery);
        $allPlayers = DB::select($playersQuery);

        // Group players by position
        $playersByPosition = [
            1 => [], // Goalkeepers
            2 => [], // Defenders
            3 => [], // Midfielders
            4 => []  // Forwards
        ];

        foreach ($allPlayers as $player) {
            $playersByPosition[$player->element_type][] = $player;
        }

        return view('fpl.my-team', compact('sampleTeam', 'playersByPosition', 'currentGameweek'));
    }

    public function saveTeam(Request $request)
    {
        $team = $request->input('team');

        // Validate team structure
        $this->validateTeamStructure($team);

        // Calculate total cost
        $totalCost = $this->calculateTeamCost($team);

        if ($totalCost > 1000) {
            return response()->json(['error' => 'Team cost exceeds £100.0m budget'], 400);
        }

        // Save team query
        $saveQuery = "INSERT INTO user_teams (user_id, gameweek_id, team_name, formation,
                      goalkeeper, defenders, midfielders, forwards, bench, captain,
                      vice_captain, total_cost, created_at, updated_at)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
                      ON DUPLICATE KEY UPDATE
                      formation = VALUES(formation), goalkeeper = VALUES(goalkeeper),
                      defenders = VALUES(defenders), midfielders = VALUES(midfielders),
                      forwards = VALUES(forwards), bench = VALUES(bench),
                      captain = VALUES(captain), vice_captain = VALUES(vice_captain),
                      total_cost = VALUES(total_cost), updated_at = NOW()";

        $params = [
            1, // user_id
            $request->input('gameweek_id'),
            $request->input('team_name', 'My Team'),
            $team['formation'],
            $team['goalkeeper'],
            json_encode($team['defenders']),
            json_encode($team['midfielders']),
            json_encode($team['forwards']),
            json_encode($team['bench']),
            $team['captain'],
            $team['vice_captain'],
            $totalCost
        ];

        $this->logQuery($saveQuery . " [params: " . implode(', ', $params) . "]");

        try {
            DB::insert($saveQuery, $params);
            return response()->json(['success' => true, 'message' => 'Team saved successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to save team: ' . $e->getMessage()], 500);
        }
    }

    public function fixtures(Request $request)
    {
        $gameweek = $request->get('gw', 8); // Default to GW8 as current

        // Get the requested gameweek fixtures
        $fixturesQuery = "SELECT f.*, g.name as gameweek_name,
                          ht.name as home_team_name, ht.short_name as home_team_short,
                          at.name as away_team_name, at.short_name as away_team_short
                          FROM fixtures f
                          JOIN gameweeks g ON f.gameweek = g.gameweek_id
                          JOIN teams ht ON f.home_team = ht.fpl_id
                          JOIN teams at ON f.away_team = at.fpl_id
                          WHERE f.gameweek = ?
                          ORDER BY f.kickoff_time ASC";

        $this->logQuery($fixturesQuery . " [params: {$gameweek}]");
        $fixtures = DB::select($fixturesQuery, [$gameweek]);

        // Get gameweek info
        $gameweekInfo = DB::select('SELECT * FROM gameweeks WHERE gameweek_id = ?', [$gameweek]);
        $gameweekInfo = $gameweekInfo[0] ?? null;

        // Get navigation info
        $prevGameweek = $gameweek > 1 ? $gameweek - 1 : null;
        $nextGameweek = $gameweek < 38 ? $gameweek + 1 : null;

        return view('fpl.fixtures', compact('fixtures', 'gameweek', 'gameweekInfo', 'prevGameweek', 'nextGameweek'));
    }

    public function matches()
    {
        $matchesQuery = "SELECT m.*, g.name as gameweek_name,
                         ht.name as home_team_name, ht.short_name as home_team_short,
                         at.name as away_team_name, at.short_name as away_team_short
                         FROM matches m
                         JOIN gameweeks g ON m.gameweek = g.gameweek_id
                         JOIN teams ht ON m.home_team = ht.fpl_id
                         JOIN teams at ON m.away_team = at.fpl_id
                         WHERE m.finished = 1
                         ORDER BY m.kickoff_time DESC
                         LIMIT 50";

        $this->logQuery($matchesQuery);
        $matches = DB::select($matchesQuery);

        return view('fpl.matches', compact('matches'));
    }

    public function points()
    {
        $pointsQuery = "SELECT p.web_name, p.first_name, p.second_name,
                        t.short_name as team,
                        COALESCE(ps.total_points, 0) as total_points,
                        COALESCE(ps.event_points, 0) as event_points,
                        COALESCE(ps.form, 0) as form,
                        COALESCE(ps.now_cost, 50) as now_cost,
                        COALESCE(ps.minutes, 0) as minutes,
                        COALESCE(ps.goals_scored, 0) as goals_scored,
                        COALESCE(ps.assists, 0) as assists,
                        COALESCE(ps.clean_sheets, 0) as clean_sheets,
                        COALESCE(ps.bonus, 0) as bonus,
                        COALESCE(ps.bps, 0) as bps
                        FROM players p
                        LEFT JOIN player_stats ps ON p.fpl_id = ps.player_id
                        AND ps.gameweek = (SELECT MAX(gameweek) FROM player_stats WHERE gameweek IS NOT NULL)
                        JOIN teams t ON p.team_code = t.fpl_code
                        ORDER BY COALESCE(ps.total_points, 0) DESC
                        LIMIT 100";

        $this->logQuery($pointsQuery);
        $topPlayers = DB::select($pointsQuery);

        return view('fpl.points', compact('topPlayers'));
    }

    private function validateTeamStructure($team)
    {
        // Validate formation and player counts
        $formations = [
            '3-4-3' => ['defenders' => 3, 'midfielders' => 4, 'forwards' => 3],
            '3-5-2' => ['defenders' => 3, 'midfielders' => 5, 'forwards' => 2],
            '4-3-3' => ['defenders' => 4, 'midfielders' => 3, 'forwards' => 3],
            '4-4-2' => ['defenders' => 4, 'midfielders' => 4, 'forwards' => 2],
            '4-5-1' => ['defenders' => 4, 'midfielders' => 5, 'forwards' => 1],
            '5-3-2' => ['defenders' => 5, 'midfielders' => 3, 'forwards' => 2],
            '5-4-1' => ['defenders' => 5, 'midfielders' => 4, 'forwards' => 1],
        ];

        if (!isset($formations[$team['formation']])) {
            throw new \Exception('Invalid formation');
        }

        $required = $formations[$team['formation']];

        if (count($team['defenders']) !== $required['defenders'] ||
            count($team['midfielders']) !== $required['midfielders'] ||
            count($team['forwards']) !== $required['forwards']) {
            throw new \Exception('Team structure does not match formation');
        }
    }

    private function calculateTeamCost($team)
    {
        $allPlayerIds = array_merge(
            [$team['goalkeeper']],
            $team['defenders'],
            $team['midfielders'],
            $team['forwards'],
            $team['bench']
        );

        $costQuery = "SELECT SUM(ps.now_cost) as total_cost
                      FROM player_stats ps
                      WHERE ps.player_id IN (" . implode(',', $allPlayerIds) . ")
                      AND ps.gameweek = (SELECT MAX(gameweek) FROM player_stats)";

        $this->logQuery($costQuery);
        $result = DB::select($costQuery);

        return $result[0]->total_cost / 10; // Convert from tenths to pounds
    }

    private function logQuery($query)
    {
        // Log to SQL history
        $this->sqlExecutor->logQuery($query, 'FPL Operation');
    }
}
