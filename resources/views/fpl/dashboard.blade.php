@extends('layouts.fpl')

@section('title', 'FPL Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="fas fa-tachometer-alt"></i> FPL Dashboard</h1>
        <p class="text-muted">Fantasy Premier League administration panel with SQL query tracking</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $teamsCount }}</h4>
                        <p class="mb-0">Teams</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-shield-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $playersCount }}</h4>
                        <p class="mb-0">Players</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $gameweeksCount }}</h4>
                        <p class="mb-0">Gameweeks</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $currentGameweek ? 'GW' . $currentGameweek->gameweek_id : 'N/A' }}</h4>
                        <p class="mb-0">Current GW</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-play fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Scorers -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-trophy"></i> Top Scorers</h5>
            </div>
            <div class="card-body">
                @if(count($topScorers) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Player</th>
                                    <th>Team</th>
                                    <th>Points</th>
                                    <th>Cost</th>
                                    <th>Owned</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topScorers as $index => $player)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if($player->player_id ?? 0 > 0)
                                            <a href="{{ route('fpl.player.detail', $player->player_id) }}" class="text-decoration-none">
                                                {{ $player->web_name }}
                                            </a>
                                        @else
                                            {{ $player->web_name }}
                                        @endif
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $player->team }}</span></td>
                                    <td><strong>{{ $player->total_points }}</strong></td>
                                    <td>£{{ number_format($player->now_cost / 10, 1) }}m</td>
                                    <td>{{ number_format($player->selected_by_percent, 1) }}%</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No player data available</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Most Expensive -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-money-bill-wave"></i> Most Expensive</h5>
            </div>
            <div class="card-body">
                @if(count($mostExpensive) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Player</th>
                                    <th>Team</th>
                                    <th>Cost</th>
                                    <th>Points</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mostExpensive as $index => $player)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if($player->player_id ?? 0 > 0)
                                            <a href="{{ route('fpl.player.detail', $player->player_id) }}" class="text-decoration-none">
                                                {{ $player->web_name }}
                                            </a>
                                        @else
                                            {{ $player->web_name }}
                                        @endif
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $player->team }}</span></td>
                                    <td><strong>£{{ number_format($player->now_cost / 10, 1) }}m</strong></td>
                                    <td>{{ $player->total_points }}</td>
                                    <td>{{ $player->total_points > 0 ? number_format($player->total_points / ($player->now_cost / 10), 1) : '0' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No player data available</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ route('fpl.my-team') }}" class="btn btn-fpl w-100 mb-2">
                            <i class="fas fa-futbol"></i> Manage My Team
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('fpl.players') }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="fas fa-users"></i> Browse Players
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('fpl.fixtures') }}" class="btn btn-outline-info w-100 mb-2">
                            <i class="fas fa-calendar"></i> View Fixtures
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary w-100 mb-2">
                            <i class="fas fa-database"></i> SQL Console
                        </a>
                    </div>
                    <div class="col-md-3">
                        <button id="seedDatabaseBtn" class="btn btn-warning w-100 mb-2">
                            <i class="fas fa-seedling"></i> Seed Database
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SQL Query Log -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-code"></i> Recent SQL Queries</h5>
            </div>
            <div class="card-body">
                <div class="sql-log">
                    <strong>Teams Count:</strong><br>
                    <code>SELECT COUNT(*) as count FROM teams</code>
                </div>
                <div class="sql-log">
                    <strong>Players Count:</strong><br>
                    <code>SELECT COUNT(*) as count FROM players</code>
                </div>
                <div class="sql-log">
                    <strong>Top Scorers Query:</strong><br>
                    <code>SELECT p.web_name, p.first_name, p.second_name, t.short_name as team, ps.total_points, ps.now_cost, ps.selected_by_percent, ps.form FROM players p JOIN player_stats ps ON p.fpl_id = ps.player_id JOIN teams t ON p.team_code = t.fpl_code WHERE ps.gameweek = (SELECT MAX(gameweek) FROM player_stats) ORDER BY ps.total_points DESC LIMIT 10</code>
                </div>
                <div class="text-end">
                    <a href="{{ route('admin.history') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-history"></i> View All Query History
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#seedDatabaseBtn').click(function() {
        if (confirm('This will clear all existing data and populate the database with sample FPL data. Continue?')) {
            const btn = $(this);
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Seeding...');

            $.ajax({
                url: '{{ route("seed-database") }}',
                method: 'POST',
                success: function(response) {
                    if (response.success) {
                        alert('Database seeded successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function(xhr) {
                    const response = JSON.parse(xhr.responseText);
                    alert('Error: ' + response.message);
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="fas fa-seedling"></i> Seed Database');
                }
            });
        }
    });
});
</script>
@endpush
