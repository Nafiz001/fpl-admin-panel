@extends('layouts.fpl')

@section('title', 'Match Results')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="fas fa-history"></i> Match Results</h1>
        <p class="text-muted">Recent Premier League match results</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-check-circle"></i> Recent Results</h5>
    </div>
    <div class="card-body">
        @if(count($matches) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>GW</th>
                            <th>Date</th>
                            <th>Home Team</th>
                            <th>Result</th>
                            <th>Away Team</th>
                            <th>Stats</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($matches as $match)
                        <tr>
                            <td><span class="badge bg-success">{{ $match->gameweek_name ?? 'GW' . $match->gameweek }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($match->kickoff_time)->format('M j') }}</td>
                            <td>
                                <strong>{{ $match->home_team_name }}</strong>
                                <small class="text-muted">({{ $match->home_team_short }})</small>
                            </td>
                            <td class="text-center">
                                <strong class="fs-5">{{ $match->home_score }} - {{ $match->away_score }}</strong>
                            </td>
                            <td>
                                <strong>{{ $match->away_team_name }}</strong>
                                <small class="text-muted">({{ $match->away_team_short }})</small>
                            </td>
                            <td>
                                @if($match->home_expected_goals_xg || $match->away_expected_goals_xg)
                                    <small class="text-muted">
                                        xG: {{ number_format($match->home_expected_goals_xg ?? 0, 1) }} - {{ number_format($match->away_expected_goals_xg ?? 0, 1) }}
                                    </small>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                <h4>No Match Results Available</h4>
                <p class="text-muted">No completed matches found. The database may need to be seeded with match data.</p>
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
            <strong>Match Results Query:</strong><br>
            <code>
                SELECT m.*, g.name as gameweek_name,
                ht.name as home_team_name, ht.short_name as home_team_short,
                at.name as away_team_name, at.short_name as away_team_short
                FROM matches m
                JOIN gameweeks g ON m.gameweek = g.gameweek_id
                JOIN teams ht ON m.home_team = ht.fpl_id
                JOIN teams at ON m.away_team = at.fpl_id
                WHERE m.finished = 1
                ORDER BY m.kickoff_time DESC
                LIMIT 50
            </code>
        </div>
    </div>
</div>
@endsection
