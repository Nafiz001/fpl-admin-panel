@extends('layouts.fpl')

@section('title', 'My Team')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="fas fa-futbol"></i> My Team</h1>
        <p class="text-muted">Manage your Fantasy Premier League team</p>
    </div>
</div>

<!-- Team Summary -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h4>£{{ number_format($sampleTeam['total_cost'], 1) }}m</h4>
                <p class="mb-0">Team Value</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h4>{{ $sampleTeam['points'] }}</h4>
                <p class="mb-0">Total Points</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body text-center">
                <h4>{{ $sampleTeam['formation'] }}</h4>
                <p class="mb-0">Formation</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h4>{{ $sampleTeam['transfers_made'] }}</h4>
                <p class="mb-0">Transfers Made</p>
            </div>
        </div>
    </div>
</div>

<!-- Team Builder -->
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-cogs"></i> Team Builder</h5>
    </div>
    <div class="card-body">
        <form id="teamForm">
            @csrf
            <input type="hidden" name="gameweek_id" value="{{ $currentGameweek ? $currentGameweek->gameweek_id : 1 }}">

            <!-- Formation Selector -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <label for="formation" class="form-label">Formation</label>
                    <select name="formation" id="formation" class="form-select" onchange="updateFormation()">
                        <option value="3-4-3">3-4-3</option>
                        <option value="3-5-2" selected>3-5-2</option>
                        <option value="4-3-3">4-3-3</option>
                        <option value="4-4-2">4-4-2</option>
                        <option value="4-5-1">4-5-1</option>
                        <option value="5-3-2">5-3-2</option>
                        <option value="5-4-1">5-4-1</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="team_name" class="form-label">Team Name</label>
                    <input type="text" name="team_name" id="team_name" class="form-control" value="My FPL Team">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Budget Remaining</label>
                    <div class="form-control bg-light" id="budgetRemaining">£100.0m</div>
                </div>
            </div>

            <!-- Player Selection Tabs -->
            <ul class="nav nav-tabs" id="positionTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="gk-tab" data-bs-toggle="tab" data-bs-target="#gk" type="button">
                        Goalkeepers (0/2)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="def-tab" data-bs-toggle="tab" data-bs-target="#def" type="button">
                        Defenders (0/5)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="mid-tab" data-bs-toggle="tab" data-bs-target="#mid" type="button">
                        Midfielders (0/5)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="fwd-tab" data-bs-toggle="tab" data-bs-target="#fwd" type="button">
                        Forwards (0/3)
                    </button>
                </li>
            </ul>

            <div class="tab-content mt-3" id="positionTabContent">
                <!-- Goalkeepers -->
                <div class="tab-pane fade show active" id="gk" role="tabpanel">
                    <div class="row">
                        @foreach($playersByPosition[1] as $player)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card player-card position-gk" data-player-id="{{ $player->fpl_id }}" data-position="1" data-cost="{{ $player->now_cost }}">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="card-title mb-1">{{ $player->web_name }}</h6>
                                            <small class="text-muted">{{ $player->team_short }}</small>
                                        </div>
                                        <div class="text-end">
                                            <small class="fw-bold">£{{ number_format($player->now_cost / 10, 1) }}m</small><br>
                                            <small class="text-muted">{{ $player->total_points }} pts</small>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary w-100 select-player">
                                            Select
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Defenders -->
                <div class="tab-pane fade" id="def" role="tabpanel">
                    <div class="row">
                        @foreach($playersByPosition[2] as $player)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card player-card position-def" data-player-id="{{ $player->fpl_id }}" data-position="2" data-cost="{{ $player->now_cost }}">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="card-title mb-1">{{ $player->web_name }}</h6>
                                            <small class="text-muted">{{ $player->team_short }}</small>
                                        </div>
                                        <div class="text-end">
                                            <small class="fw-bold">£{{ number_format($player->now_cost / 10, 1) }}m</small><br>
                                            <small class="text-muted">{{ $player->total_points }} pts</small>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary w-100 select-player">
                                            Select
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Midfielders -->
                <div class="tab-pane fade" id="mid" role="tabpanel">
                    <div class="row">
                        @foreach($playersByPosition[3] as $player)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card player-card position-mid" data-player-id="{{ $player->fpl_id }}" data-position="3" data-cost="{{ $player->now_cost }}">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="card-title mb-1">{{ $player->web_name }}</h6>
                                            <small class="text-muted">{{ $player->team_short }}</small>
                                        </div>
                                        <div class="text-end">
                                            <small class="fw-bold">£{{ number_format($player->now_cost / 10, 1) }}m</small><br>
                                            <small class="text-muted">{{ $player->total_points }} pts</small>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary w-100 select-player">
                                            Select
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Forwards -->
                <div class="tab-pane fade" id="fwd" role="tabpanel">
                    <div class="row">
                        @foreach($playersByPosition[4] as $player)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card player-card position-fwd" data-player-id="{{ $player->fpl_id }}" data-position="4" data-cost="{{ $player->now_cost }}">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="card-title mb-1">{{ $player->web_name }}</h6>
                                            <small class="text-muted">{{ $player->team_short }}</small>
                                        </div>
                                        <div class="text-end">
                                            <small class="fw-bold">£{{ number_format($player->now_cost / 10, 1) }}m</small><br>
                                            <small class="text-muted">{{ $player->total_points }} pts</small>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary w-100 select-player">
                                            Select
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Selected Team Display -->
            <div class="mt-4">
                <h5>Selected Team</h5>
                <div id="selectedTeam" class="border p-3 rounded bg-light">
                    <div class="row">
                        <div class="col-md-3">
                            <h6>Starting XI</h6>
                            <div id="startingXI">
                                <div><strong>GK:</strong> <span id="selectedGK">Not selected</span></div>
                                <div><strong>DEF:</strong> <span id="selectedDEF">Not selected</span></div>
                                <div><strong>MID:</strong> <span id="selectedMID">Not selected</span></div>
                                <div><strong>FWD:</strong> <span id="selectedFWD">Not selected</span></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <h6>Bench</h6>
                            <div id="bench">
                                <div>1. <span id="bench1">Not selected</span></div>
                                <div>2. <span id="bench2">Not selected</span></div>
                                <div>3. <span id="bench3">Not selected</span></div>
                                <div>4. <span id="bench4">Not selected</span></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <h6>Captain & Vice</h6>
                            <div>
                                <div><strong>Captain:</strong> <span id="selectedCaptain">Not selected</span></div>
                                <div><strong>Vice:</strong> <span id="selectedVice">Not selected</span></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <h6>Team Stats</h6>
                            <div>
                                <div><strong>Cost:</strong> £<span id="teamCost">0.0</span>m</div>
                                <div><strong>Players:</strong> <span id="playerCount">0/15</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="button" class="btn btn-fpl" onclick="saveTeam()">
                        <i class="fas fa-save"></i> Save Team
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="clearTeam()">
                        <i class="fas fa-trash"></i> Clear Team
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- SQL Query Log -->
<div class="card mt-4">
    <div class="card-header">
        <h5><i class="fas fa-code"></i> SQL Queries Executed</h5>
    </div>
    <div class="card-body">
        <div class="sql-log">
            <strong>All Players Query:</strong><br>
            <code>SELECT p.*, ps.now_cost, ps.total_points, t.short_name as team_short FROM players p JOIN player_stats ps ON p.fpl_id = ps.player_id JOIN teams t ON p.team_code = t.fpl_code WHERE ps.gameweek = (SELECT MAX(gameweek) FROM player_stats) ORDER BY p.element_type, ps.total_points DESC</code>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let selectedTeam = {
    formation: '3-5-2',
    goalkeeper: null,
    defenders: [],
    midfielders: [],
    forwards: [],
    bench: [],
    captain: null,
    vice_captain: null
};

let formations = {
    '3-4-3': {defenders: 3, midfielders: 4, forwards: 3},
    '3-5-2': {defenders: 3, midfielders: 5, forwards: 2},
    '4-3-3': {defenders: 4, midfielders: 3, forwards: 3},
    '4-4-2': {defenders: 4, midfielders: 4, forwards: 2},
    '4-5-1': {defenders: 4, midfielders: 5, forwards: 1},
    '5-3-2': {defenders: 5, midfielders: 3, forwards: 2},
    '5-4-1': {defenders: 5, midfielders: 4, forwards: 1}
};

function updateFormation() {
    selectedTeam.formation = document.getElementById('formation').value;
    updateTabLabels();
    clearTeam();
}

function updateTabLabels() {
    const form = formations[selectedTeam.formation];
    document.getElementById('gk-tab').textContent = `Goalkeepers (${selectedTeam.goalkeeper ? 1 : 0}/2)`;
    document.getElementById('def-tab').textContent = `Defenders (${selectedTeam.defenders.length}/${form.defenders + 2})`;
    document.getElementById('mid-tab').textContent = `Midfielders (${selectedTeam.midfielders.length}/${form.midfielders + 2})`;
    document.getElementById('fwd-tab').textContent = `Forwards (${selectedTeam.forwards.length}/${form.forwards + 1})`;
}

// Player selection logic
$(document).on('click', '.select-player', function() {
    const card = $(this).closest('.player-card');
    const playerId = parseInt(card.data('player-id'));
    const position = parseInt(card.data('position'));
    const cost = parseInt(card.data('cost'));
    const playerName = card.find('.card-title').text();

    selectPlayer(playerId, position, playerName, cost);
});

function selectPlayer(playerId, position, playerName, cost) {
    const form = formations[selectedTeam.formation];

    // Check if player is already selected
    if (isPlayerSelected(playerId)) {
        alert('Player already selected!');
        return;
    }

    // Position-specific logic
    switch(position) {
        case 1: // Goalkeeper
            if (!selectedTeam.goalkeeper) {
                selectedTeam.goalkeeper = playerId;
                updateDisplay();
            } else if (selectedTeam.bench.length < 4) {
                selectedTeam.bench.push(playerId);
                updateDisplay();
            } else {
                alert('Cannot select more goalkeepers!');
            }
            break;

        case 2: // Defender
            if (selectedTeam.defenders.length < form.defenders) {
                selectedTeam.defenders.push(playerId);
                updateDisplay();
            } else if (selectedTeam.bench.length < 4) {
                selectedTeam.bench.push(playerId);
                updateDisplay();
            } else {
                alert('Cannot select more defenders!');
            }
            break;

        case 3: // Midfielder
            if (selectedTeam.midfielders.length < form.midfielders) {
                selectedTeam.midfielders.push(playerId);
                updateDisplay();
            } else if (selectedTeam.bench.length < 4) {
                selectedTeam.bench.push(playerId);
                updateDisplay();
            } else {
                alert('Cannot select more midfielders!');
            }
            break;

        case 4: // Forward
            if (selectedTeam.forwards.length < form.forwards) {
                selectedTeam.forwards.push(playerId);
                updateDisplay();
            } else if (selectedTeam.bench.length < 4) {
                selectedTeam.bench.push(playerId);
                updateDisplay();
            } else {
                alert('Cannot select more forwards!');
            }
            break;
    }
}

function isPlayerSelected(playerId) {
    return selectedTeam.goalkeeper === playerId ||
           selectedTeam.defenders.includes(playerId) ||
           selectedTeam.midfielders.includes(playerId) ||
           selectedTeam.forwards.includes(playerId) ||
           selectedTeam.bench.includes(playerId);
}

function updateDisplay() {
    // Update starting XI display
    document.getElementById('selectedGK').textContent = selectedTeam.goalkeeper ? 'Selected' : 'Not selected';
    document.getElementById('selectedDEF').textContent = selectedTeam.defenders.length > 0 ? `${selectedTeam.defenders.length} selected` : 'Not selected';
    document.getElementById('selectedMID').textContent = selectedTeam.midfielders.length > 0 ? `${selectedTeam.midfielders.length} selected` : 'Not selected';
    document.getElementById('selectedFWD').textContent = selectedTeam.forwards.length > 0 ? `${selectedTeam.forwards.length} selected` : 'Not selected';

    // Update bench display
    for (let i = 1; i <= 4; i++) {
        const benchSpan = document.getElementById(`bench${i}`);
        if (selectedTeam.bench[i-1]) {
            benchSpan.textContent = 'Selected';
        } else {
            benchSpan.textContent = 'Not selected';
        }
    }

    // Update player count
    const totalPlayers = (selectedTeam.goalkeeper ? 1 : 0) +
                        selectedTeam.defenders.length +
                        selectedTeam.midfielders.length +
                        selectedTeam.forwards.length +
                        selectedTeam.bench.length;
    document.getElementById('playerCount').textContent = `${totalPlayers}/15`;

    // Update tab labels
    updateTabLabels();

    // Update selected player cards
    $('.player-card').removeClass('border-success');
    $('.select-player').text('Select').removeClass('btn-success').addClass('btn-outline-primary');

    const allSelectedIds = [
        selectedTeam.goalkeeper,
        ...selectedTeam.defenders,
        ...selectedTeam.midfielders,
        ...selectedTeam.forwards,
        ...selectedTeam.bench
    ].filter(id => id !== null);

    allSelectedIds.forEach(id => {
        const card = $(`.player-card[data-player-id="${id}"]`);
        card.addClass('border-success');
        card.find('.select-player').text('Selected').removeClass('btn-outline-primary').addClass('btn-success');
    });
}

function clearTeam() {
    selectedTeam = {
        formation: selectedTeam.formation,
        goalkeeper: null,
        defenders: [],
        midfielders: [],
        forwards: [],
        bench: [],
        captain: null,
        vice_captain: null
    };
    updateDisplay();
}

function saveTeam() {
    // Validate team
    const totalPlayers = (selectedTeam.goalkeeper ? 1 : 0) +
                        selectedTeam.defenders.length +
                        selectedTeam.midfielders.length +
                        selectedTeam.forwards.length +
                        selectedTeam.bench.length;

    if (totalPlayers !== 15) {
        alert('Please select exactly 15 players!');
        return;
    }

    const formData = new FormData(document.getElementById('teamForm'));
    formData.append('team', JSON.stringify(selectedTeam));

    $.ajax({
        url: '{{ route("fpl.save-team") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                alert('Team saved successfully!');
            } else {
                alert('Error: ' + response.message);
            }
        },
        error: function(xhr) {
            const response = JSON.parse(xhr.responseText);
            alert('Error: ' + response.error);
        }
    });
}

// Initialize
$(document).ready(function() {
    updateDisplay();
});
</script>
@endpush
