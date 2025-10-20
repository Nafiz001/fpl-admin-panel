@extends('layouts.fpl')

@section('title', 'Teams')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="fas fa-shield-alt"></i> Premier League Teams</h1>
        <p class="text-muted">Browse all Premier League teams and their statistics</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-table"></i> Teams Overview</h5>
    </div>
    <div class="card-body">
        @if(count($teams) > 0)
            <div class="row">
                @foreach($teams as $team)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="card-title">{{ $team->name }}</h5>
                                    <span class="badge bg-secondary">{{ $team->short_name }}</span>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted">Strength: {{ $team->strength }}/5</small>
                                </div>
                            </div>

                            <div class="row text-center">
                                <div class="col-4">
                                    <small class="text-muted">Players</small><br>
                                    <strong>{{ $team->player_count ?? 0 }}</strong>
                                </div>
                                <div class="col-4">
                                    <small class="text-muted">Avg Points</small><br>
                                    <strong>{{ number_format($team->avg_points ?? 0, 1) }}</strong>
                                </div>
                                <div class="col-4">
                                    <small class="text-muted">Avg Cost</small><br>
                                    <strong>£{{ number_format(($team->avg_cost ?? 0) / 10, 1) }}m</strong>
                                </div>
                            </div>

                            <div class="mt-3">
                                <a href="{{ route('fpl.team.detail', $team->fpl_id) }}" class="btn btn-outline-primary btn-sm w-100">
                                    <i class="fas fa-eye"></i> View Team
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-shield-alt fa-3x text-muted mb-3"></i>
                <h4>No Teams Found</h4>
                <p class="text-muted">No teams available. The database may need to be seeded with team data.</p>
                <a href="{{ route('fpl.dashboard') }}" class="btn btn-outline-primary">
                    <i class="fas fa-seedling"></i> Seed Database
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
            <strong>Teams Overview Query:</strong><br>
            <code>
                SELECT t.*,
                COUNT(p.id) as player_count,
                AVG(ps.total_points) as avg_points,
                AVG(ps.now_cost) as avg_cost
                FROM teams t
                LEFT JOIN players p ON t.fpl_code = p.team_code
                LEFT JOIN player_stats ps ON p.fpl_id = ps.player_id
                AND ps.gameweek = (SELECT MAX(gameweek) FROM player_stats)
                GROUP BY t.id
                ORDER BY t.name
            </code>
        </div>
    </div>
</div>
@endsection
