<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FPLAdminPanel;
use App\Models\Player;
use App\Models\PlayerStat;
use App\Models\Team;
use Illuminate\Support\Facades\DB;

class FPLAdminPanelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data
        FPLAdminPanel::truncate();

        echo "Populating FPL Admin Panel table...\n";

        // Get all players with their teams
        $players = Player::with('team')->get();
        
        $fplData = [];
        $positions = [
            'GK' => 'Goalkeeper', 
            'DEF' => 'Defender', 
            'MID' => 'Midfielder', 
            'FWD' => 'Forward'
        ];

        foreach ($players as $player) {
            // Get player's season totals
            $seasonStats = PlayerStat::where('player_id', $player->id)
                ->selectRaw('
                    SUM(total_points) as total_points,
                    SUM(goals_scored) as goals_scored,
                    SUM(assists) as assists,
                    SUM(clean_sheets) as clean_sheets,
                    SUM(goals_conceded) as goals_conceded,
                    SUM(yellow_cards) as yellow_cards,
                    SUM(red_cards) as red_cards,
                    SUM(saves) as saves,
                    SUM(bonus) as bonus_points,
                    SUM(minutes) as minutes_played,
                    MAX(gameweek) as latest_gameweek
                ')
                ->first();

            // Determine position
            $position = 'Unknown';
            if (isset($player->element_type)) {
                switch($player->element_type) {
                    case 1:
                        $position = 'Goalkeeper';
                        break;
                    case 2:
                        $position = 'Defender';
                        break;
                    case 3:
                        $position = 'Midfielder';
                        break;
                    case 4:
                        $position = 'Forward';
                        break;
                }
            }

            $fplData[] = [
                'player_name' => $player->web_name ?? ($player->first_name . ' ' . $player->second_name),
                'team_name' => $player->team->name ?? 'Unknown Team',
                'position' => $position,
                'price' => $player->now_cost ? ($player->now_cost / 10.0) : 5.0,
                'total_points' => $seasonStats->total_points ?? 0,
                'goals_scored' => $seasonStats->goals_scored ?? 0,
                'assists' => $seasonStats->assists ?? 0,
                'clean_sheets' => $seasonStats->clean_sheets ?? 0,
                'goals_conceded' => $seasonStats->goals_conceded ?? 0,
                'yellow_cards' => $seasonStats->yellow_cards ?? 0,
                'red_cards' => $seasonStats->red_cards ?? 0,
                'saves' => $seasonStats->saves ?? 0,
                'bonus_points' => $seasonStats->bonus_points ?? 0,
                'minutes_played' => $seasonStats->minutes_played ?? 0,
                'gameweek' => $seasonStats->latest_gameweek ?? 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert in batches for better performance
        $chunks = array_chunk($fplData, 100);
        foreach ($chunks as $chunk) {
            FPLAdminPanel::insert($chunk);
        }

        echo "Successfully populated " . count($fplData) . " players in FPL Admin Panel table!\n";
    }
}
