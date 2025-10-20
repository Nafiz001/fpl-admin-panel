@extends('layouts.fpl')

@section('title', 'Players')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="fas fa-users"></i> Players</h1>
        <p class="text-muted">Browse and filter all FPL players</p>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-header">
        <h5><i class="fas fa-filter"></i> Filters</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('fpl.players') }}">
            <div class="row">
                <div class="col-md-2">
                    <label for="position" class="form-label">Position</label>
                    <select name="position" id="position" class="form-select">
                        <option value="">All Positions</option>
                        <option value="1" {{ $position == '1' ? 'selected' : '' }}>Goalkeeper</option>
                        <option value="2" {{ $position == '2' ? 'selected' : '' }}>Defender</option>
                        <option value="3" {{ $position == '3' ? 'selected' : '' }}>Midfielder</option>
                        <option value="4" {{ $position == '4' ? 'selected' : '' }}>Forward</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="team" class="form-label">Team</label>
                    <select name="team" id="team" class="form-select">
                        <option value="">All Teams</option>
                        @foreach($teams as $teamOption)
                            <option value="{{ $teamOption->fpl_code }}" {{ $team == $teamOption->fpl_code ? 'selected' : '' }}>
                                {{ $teamOption->short_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="min_price" class="form-label">Min Price (£m)</label>
                    <input type="number" name="min_price" id="min_price" class="form-control"
                           value="{{ $minPrice }}" step="0.1" min="0" max="20">
                </div>

                <div class="col-md-2">
                    <label for="max_price" class="form-label">Max Price (£m)</label>
                    <input type="number" name="max_price" id="max_price" class="form-control"
                           value="{{ $maxPrice }}" step="0.1" min="0" max="20">
                </div>

                <div class="col-md-2">
                    <label for="sort_by" class="form-label">Sort By</label>
                    <select name="sort_by" id="sort_by" class="form-select">
                        <option value="total_points" {{ $sortBy == 'total_points' ? 'selected' : '' }}>Total Points</option>
                        <option value="now_cost" {{ $sortBy == 'now_cost' ? 'selected' : '' }}>Price</option>
                        <option value="selected_by_percent" {{ $sortBy == 'selected_by_percent' ? 'selected' : '' }}>Ownership</option>
                        <option value="form" {{ $sortBy == 'form' ? 'selected' : '' }}>Form</option>
                        <option value="points_per_game" {{ $sortBy == 'points_per_game' ? 'selected' : '' }}>Points Per Game</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="sort_order" class="form-label">Order</label>
                    <select name="sort_order" id="sort_order" class="form-select">
                        <option value="desc" {{ $sortOrder == 'desc' ? 'selected' : '' }}>Descending</option>
                        <option value="asc" {{ $sortOrder == 'asc' ? 'selected' : '' }}>Ascending</option>
                    </select>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <button type="submit" class="btn btn-fpl">
                        <i class="fas fa-search"></i> Filter Players
                    </button>
                    <a href="{{ route('fpl.players') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Players Table -->
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-table"></i> Players ({{ count($players) }} results)</h5>
    </div>
    <div class="card-body">
        @if(count($players) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Player</th>
                            <th>Team</th>
                            <th>Position</th>
                            <th>Price</th>
                            <th>Points</th>
                            <th>PPG</th>
                            <th>Form</th>
                            <th>Owned %</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($players as $player)
                        <tr class="
                            @if($player->element_type == 1) position-gk
                            @elseif($player->element_type == 2) position-def
                            @elseif($player->element_type == 3) position-mid
                            @elseif($player->element_type == 4) position-fwd
                            @endif
                        ">
                            <td>
                                <div>
                                    <strong>{{ $player->web_name }}</strong><br>
                                    <small class="text-muted">{{ $player->first_name }} {{ $player->second_name }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $player->team_short }}</span>
                            </td>
                            <td>
                                @if($player->element_type == 1)
                                    <span class="badge bg-danger">GK</span>
                                @elseif($player->element_type == 2)
                                    <span class="badge bg-primary">DEF</span>
                                @elseif($player->element_type == 3)
                                    <span class="badge bg-success">MID</span>
                                @elseif($player->element_type == 4)
                                    <span class="badge bg-warning">FWD</span>
                                @endif
                            </td>
                            <td><strong>£{{ number_format($player->now_cost / 10, 1) }}m</strong></td>
                            <td><strong>{{ $player->total_points }}</strong></td>
                            <td>{{ number_format($player->points_per_game, 1) }}</td>
                            <td>{{ number_format($player->form, 1) }}</td>
                            <td>{{ number_format($player->selected_by_percent, 1) }}%</td>
                            <td>
                                <a href="{{ route('fpl.player.detail', $player->fpl_id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h4>No Players Found</h4>
                <p class="text-muted">Try adjusting your filters or check if the database is populated.</p>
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
            <strong>Players Filter Query:</strong><br>
            <code>
                SELECT p.*, ps.*, t.name as team_name, t.short_name as team_short
                FROM players p
                JOIN player_stats ps ON p.fpl_id = ps.player_id
                JOIN teams t ON p.team_code = t.fpl_code
                WHERE ps.gameweek = (SELECT MAX(gameweek) FROM player_stats)
                @if($position) AND p.element_type = {{ $position }} @endif
                @if($team) AND p.team_code = {{ $team }} @endif
                @if($minPrice) AND ps.now_cost >= {{ $minPrice * 10 }} @endif
                @if($maxPrice) AND ps.now_cost <= {{ $maxPrice * 10 }} @endif
                ORDER BY ps.{{ $sortBy }} {{ $sortOrder }}
            </code>
        </div>
    </div>
</div>
@endsection
