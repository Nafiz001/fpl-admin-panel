@extends('layouts.fpl')

@section('title', $team->name . ' - Team Details')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('fpl.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('fpl.teams') }}">Teams</a></li>
                <li class="breadcrumb-item active">{{ $team->name }}</li>
            </ol>
        </nav>
        <h1><i class="fas fa-shield-alt"></i> {{ $team->name }}</h1>
        <p class="text-muted">{{ $team->short_name }} - Premier League Team</p>
    </div>
</div>

<div class="row">
    <!-- Team Info Card -->
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> Team Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6"><strong>Short Name:</strong></div>
                    <div class="col-6">
                        <span class="badge bg-secondary">{{ $team->short_name }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6"><strong>FPL ID:</strong></div>
                    <div class="col-6">{{ $team->fpl_id }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-6"><strong>Team Code:</strong></div>
                    <div class="col-6">{{ $team->fpl_code }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-6"><strong>Strength:</strong></div>
                    <div class="col-6">
                        <span class="badge bg-primary">{{ $team->strength }}/5</span>
                    </div>
                </div>

                @if($team->elo)
                <div class="row mb-3">
                    <div class="col-6"><strong>ELO Rating:</strong></div>
                    <div class="col-6">{{ number_format($team->elo, 1) }}</div>
                </div>
                @endif

                @if($team->pulse_id)
                <div class="row mb-3">
                    <div class="col-6"><strong>Pulse ID:</strong></div>
                    <div class="col-6">{{ $team->pulse_id }}</div>
                </div>
                @endif
            </div>
        </div>

        <!-- Team Strength Breakdown -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-line"></i> Strength Breakdown</h5>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-8"><strong>Overall Home:</strong></div>
                    <div class="col-4 text-end">{{ $team->strength_overall_home ?? 'N/A' }}/5</div>
                </div>
                <div class="row mb-2">
                    <div class="col-8"><strong>Overall Away:</strong></div>
                    <div class="col-4 text-end">{{ $team->strength_overall_away ?? 'N/A' }}/5</div>
                </div>
                <div class="row mb-2">
                    <div class="col-8"><strong>Attack Home:</strong></div>
                    <div class="col-4 text-end">{{ $team->strength_attack_home ?? 'N/A' }}/5</div>
                </div>
                <div class="row mb-2">
                    <div class="col-8"><strong>Attack Away:</strong></div>
                    <div class="col-4 text-end">{{ $team->strength_attack_away ?? 'N/A' }}/5</div>
                </div>
                <div class="row mb-2">
                    <div class="col-8"><strong>Defence Home:</strong></div>
                    <div class="col-4 text-end">{{ $team->strength_defence_home ?? 'N/A' }}/5</div>
                </div>
                <div class="row mb-0">
                    <div class="col-8"><strong>Defence Away:</strong></div>
                    <div class="col-4 text-end">{{ $team->strength_defence_away ?? 'N/A' }}/5</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Players and Fixtures -->
    <div class="col-md-8">
        <!-- Team Players -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-users"></i> Squad ({{ count($players) }} players)</h5>
            </div>
            <div class="card-body">
                @if(count($players) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Player</th>
                                    <th>Position</th>
                                    <th>Points</th>
                                    <th>Cost</th>
                                    <th>Selected %</th>
                                    <th>Form</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($players as $player)
                                <tr>
                                    <td>
                                        <strong>{{ $player->web_name }}</strong><br>
                                        <small class="text-muted">{{ $player->first_name }} {{ $player->second_name }}</small>
                                    </td>
                                    <td>
                                        @php
                                            $positions = [
                                                1 => ['name' => 'GK', 'class' => 'bg-warning'],
                                                2 => ['name' => 'DEF', 'class' => 'bg-success'],
                                                3 => ['name' => 'MID', 'class' => 'bg-info'],
                                                4 => ['name' => 'FWD', 'class' => 'bg-danger']
                                            ];
                                            $position = $positions[$player->element_type] ?? ['name' => '?', 'class' => 'bg-secondary'];
                                        @endphp
                                        <span class="badge {{ $position['class'] }}">{{ $position['name'] }}</span>
                                    </td>
                                    <td><strong>{{ $player->total_points ?? 0 }}</strong></td>
                                    <td>£{{ number_format(($player->now_cost ?? 50) / 10, 1) }}m</td>
                                    <td>{{ number_format($player->selected_by_percent ?? 0, 1) }}%</td>
                                    <td>{{ number_format($player->form ?? 0, 1) }}</td>
                                    <td>
                                        <a href="{{ route('fpl.player.detail', $player->fpl_id) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-2x text-muted mb-3"></i>
                        <h5>No Players Found</h5>
                        <p class="text-muted">No player data available for this team.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Upcoming Fixtures -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-calendar-alt"></i> Upcoming Fixtures by Gameweek</h5>
            </div>
            <div class="card-body">
                @if(count($fixtures) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Gameweek</th>
                                    <th>Match</th>
                                    <th>Date & Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fixtures as $fixture)
                                <tr>
                                    <td><strong>GW{{ $fixture->gameweek }}</strong></td>
                                    <td>
                                        <span class="{{ $fixture->home_team == $team->fpl_id ? 'fw-bold text-primary' : '' }}">
                                            {{ $fixture->home_team_name }}
                                        </span>
                                        <span class="text-muted">vs</span>
                                        <span class="{{ $fixture->away_team == $team->fpl_id ? 'fw-bold text-primary' : '' }}">
                                            {{ $fixture->away_team_name }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($fixture->kickoff_time)
                                            {{ \Carbon\Carbon::parse($fixture->kickoff_time)->format('M j, H:i') }}
                                        @else
                                            TBD
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">Upcoming</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i>
                            Showing the next fixture for each upcoming gameweek
                        </small>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-2x text-muted mb-3"></i>
                        <h5>No Upcoming Fixtures</h5>
                        <p class="text-muted">No upcoming fixtures found for this team.</p>
                    </div>
                @endif
            </div>
        </div>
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
