@extends('layouts.fpl')

@section('title', $player->web_name . ' - Player Details')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('fpl.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('fpl.players') }}">Players</a></li>
                <li class="breadcrumb-item active">{{ $player->web_name }}</li>
            </ol>
        </nav>
        <h1><i class="fas fa-user"></i> {{ $player->web_name }}</h1>
        <p class="text-muted">{{ $player->first_name }} {{ $player->second_name }}</p>
    </div>
</div>

<div class="row">
    <!-- Player Info Card -->
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> Player Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6"><strong>Team:</strong></div>
                    <div class="col-6">
                        <span class="badge bg-secondary">{{ $player->team_short }}</span>
                        {{ $player->team_name }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6"><strong>Position:</strong></div>
                    <div class="col-6">
                        @php
                            $positions = [
                                1 => ['name' => 'Goalkeeper', 'class' => 'position-gk'],
                                2 => ['name' => 'Defender', 'class' => 'position-def'],
                                3 => ['name' => 'Midfielder', 'class' => 'position-mid'],
                                4 => ['name' => 'Forward', 'class' => 'position-fwd']
                            ];
                            $position = $positions[$player->element_type] ?? ['name' => 'Unknown', 'class' => ''];
                        @endphp
                        <span class="badge {{ $position['class'] }}">{{ $position['name'] }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6"><strong>FPL ID:</strong></div>
                    <div class="col-6">{{ $player->fpl_id }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-6"><strong>Team Code:</strong></div>
                    <div class="col-6">{{ $player->team_code }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-6"><strong>Element Type:</strong></div>
                    <div class="col-6">{{ $player->element_type }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Season Stats -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-chart-bar"></i> Current Season Statistics</h5>
            </div>
            <div class="card-body">
                @if(count($stats) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Gameweek</th>
                                    <th>Points</th>
                                    <th>Cost</th>
                                    <th>Selected %</th>
                                    <th>PPG</th>
                                    <th>Form</th>
                                    <th>Transfers In</th>
                                    <th>Transfers Out</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats as $stat)
                                <tr>
                                    <td><strong>{{ $stat->gameweek ?? 'N/A' }}</strong></td>
                                    <td>{{ $stat->total_points ?? 0 }}</td>
                                    <td>£{{ number_format(($stat->now_cost ?? 50) / 10, 1) }}m</td>
                                    <td>{{ number_format($stat->selected_by_percent ?? 0, 1) }}%</td>
                                    <td>{{ number_format($stat->points_per_game ?? 0, 1) }}</td>
                                    <td>{{ number_format($stat->form ?? 0, 1) }}</td>
                                    <td>{{ number_format($stat->transfers_in_event ?? 0) }}</td>
                                    <td>{{ number_format($stat->transfers_out_event ?? 0) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No season statistics available for this player.
                    </div>
                @endif
            </div>
        </div>

        <!-- Gameweek Performance -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-calendar-week"></i> Recent Gameweek Performance</h5>
            </div>
            <div class="card-body">
                @if(count($gameweekStats) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Gameweek</th>
                                    <th>Minutes</th>
                                    <th>Goals</th>
                                    <th>Assists</th>
                                    <th>Clean Sheets</th>
                                    <th>Points</th>
                                    <th>Bonus</th>
                                    <th>Yellow Cards</th>
                                    <th>Red Cards</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($gameweekStats as $gw)
                                <tr>
                                    <td><strong>{{ $gw->gameweek_name ?? $gw->gameweek }}</strong></td>
                                    <td>{{ $gw->minutes ?? 0 }}</td>
                                    <td>{{ $gw->goals_scored ?? 0 }}</td>
                                    <td>{{ $gw->assists ?? 0 }}</td>
                                    <td>{{ $gw->clean_sheets ?? 0 }}</td>
                                    <td><strong>{{ $gw->total_points ?? 0 }}</strong></td>
                                    <td>{{ $gw->bonus ?? 0 }}</td>
                                    <td>{{ $gw->yellow_cards ?? 0 }}</td>
                                    <td>{{ $gw->red_cards ?? 0 }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No gameweek performance data available for this player.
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
