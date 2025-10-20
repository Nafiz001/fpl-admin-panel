@extends('layouts.fpl')

@section('title', 'Fixtures - ' . ($gameweekInfo ? $gameweekInfo->name : 'Gameweek ' . $gameweek))

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('fpl.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Fixtures</li>
            </ol>
        </nav>
        <h1><i class="fas fa-calendar"></i> {{ $gameweekInfo ? $gameweekInfo->name : 'Gameweek ' . $gameweek }}</h1>
        <p class="text-muted">Premier League fixtures for {{ $gameweekInfo ? $gameweekInfo->name : 'Gameweek ' . $gameweek }}</p>
    </div>
</div>

<!-- Gameweek Navigation -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            @if($prevGameweek)
                <a href="{{ route('fpl.fixtures', ['gw' => $prevGameweek]) }}" class="btn btn-outline-primary">
                    <i class="fas fa-chevron-left"></i> GW{{ $prevGameweek }}
                </a>
            @else
                <div></div>
            @endif

            <div class="text-center">
                <h4 class="mb-0">{{ $gameweekInfo ? $gameweekInfo->name : 'Gameweek ' . $gameweek }}</h4>
                @if($gameweekInfo && $gameweekInfo->deadline_time)
                    <small class="text-muted">Deadline: {{ \Carbon\Carbon::parse($gameweekInfo->deadline_time)->format('M j, H:i') }}</small>
                @endif
            </div>

            @if($nextGameweek)
                <a href="{{ route('fpl.fixtures', ['gw' => $nextGameweek]) }}" class="btn btn-outline-primary">
                    GW{{ $nextGameweek }} <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <div></div>
            @endif
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-clock"></i> All Fixtures</h5>
    </div>
    <div class="card-body">
        @if(count($fixtures) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Home</th>
                            <th></th>
                            <th>Away</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fixtures as $fixture)
                        <tr>
                            <td>
                                @if($fixture->kickoff_time)
                                    {{ \Carbon\Carbon::parse($fixture->kickoff_time)->format('D, M j H:i') }}
                                @else
                                    TBD
                                @endif
                            </td>
                            <td>
                                <strong>{{ $fixture->home_team_short }}</strong><br>
                                <small class="text-muted">{{ $fixture->home_team_name }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary">vs</span>
                            </td>
                            <td>
                                <strong>{{ $fixture->away_team_short }}</strong><br>
                                <small class="text-muted">{{ $fixture->away_team_name }}</small>
                            </td>
                            <td>
                                @if($fixture->finished)
                                    @if($fixture->home_score !== null && $fixture->away_score !== null)
                                        <span class="badge bg-success">{{ $fixture->home_score }}-{{ $fixture->away_score }}</span>
                                    @else
                                        <span class="badge bg-success">FT</span>
                                    @endif
                                @else
                                    <span class="badge bg-warning">Upcoming</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                <h4>No Fixtures Found</h4>
                <p class="text-muted">No fixtures available for {{ $gameweekInfo ? $gameweekInfo->name : 'Gameweek ' . $gameweek }}.</p>
            </div>
        @endif
    </div>
</div>

<!-- SQL Query Log -->
@if(session('sql_log'))
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-database"></i> SQL Queries Executed</h6>
            </div>
            <div class="card-body">
                @foreach(session('sql_log') as $log)
                <div class="sql-log">
                    <strong>{{ $log['type'] }}:</strong> {{ $log['query'] }}<br>
                    <small class="text-muted">Executed in {{ $log['time'] }}ms</small>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif
@endsection
