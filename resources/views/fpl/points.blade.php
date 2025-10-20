@extends('layouts.fpl')

@section('title', 'Points')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="fas fa-trophy"></i> Player Points</h1>
        <p class="text-muted">Top performing FPL players by total points</p>
    </div>
</div>

<!-- Top Players -->
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-chart-bar"></i> Top 100 Players by Points</h5>
    </div>
    <div class="card-body">
        @if(count($topPlayers) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Player</th>
                            <th>Team</th>
                            <th>Total Points</th>
                            <th>Last GW</th>
                            <th>Form</th>
                            <th>Price</th>
                            <th>Minutes</th>
                            <th>Goals</th>
                            <th>Assists</th>
                            <th>CS</th>
                            <th>Bonus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topPlayers as $index => $player)
                        <tr>
                            <td><strong>{{ $index + 1 }}</strong></td>
                            <td>
                                <div>
                                    <strong>{{ $player->web_name }}</strong><br>
                                    <small class="text-muted">{{ $player->first_name }} {{ $player->second_name }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $player->team }}</span>
                            </td>
                            <td>
                                <span class="badge bg-success fs-6">{{ $player->total_points }}</span>
                            </td>
                            <td>{{ $player->event_points }}</td>
                            <td>{{ number_format($player->form, 1) }}</td>
                            <td>£{{ number_format($player->now_cost / 10, 1) }}m</td>
                            <td>{{ $player->minutes }}</td>
                            <td>{{ $player->goals_scored }}</td>
                            <td>{{ $player->assists }}</td>
                            <td>{{ $player->clean_sheets }}</td>
                            <td>{{ $player->bonus }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
                <h4>No Points Data Available</h4>
                <p class="text-muted">Please check if the database is populated with player statistics.</p>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                    <i class="fas fa-database"></i> Check Database
                </a>
            </div>
        @endif
    </div>
</div>

<!-- SQL Query Log -->
<div class="card mt-4">
    <div class="card-header">
        <h5><i class="fas fa-code"></i> SQL Query Executed</h5>
    </div>
    <div class="card-body">
        <div class="sql-log">
            <strong>Top Players Points Query:</strong><br>
            <code>
                SELECT p.web_name, p.first_name, p.second_name,
                t.short_name as team,
                ps.total_points, ps.event_points, ps.form, ps.now_cost,
                ps.minutes, ps.goals_scored, ps.assists, ps.clean_sheets,
                ps.bonus, ps.bps
                FROM players p
                JOIN player_stats ps ON p.fpl_id = ps.player_id
                JOIN teams t ON p.team_code = t.fpl_code
                WHERE ps.gameweek = (SELECT MAX(gameweek) FROM player_stats)
                ORDER BY ps.total_points DESC
                LIMIT 100
            </code>
        </div>
    </div>
</div>
@endsection
