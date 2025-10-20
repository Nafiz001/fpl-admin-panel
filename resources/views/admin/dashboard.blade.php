@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Database Overview & Statistics')

@section('content')
<div class="row">
    <!-- Database Info -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Database</h6>
                        <h4 class="mb-0">{{ $database_name }}</h4>
                    </div>
                    <div>
                        <i class="fas fa-database fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Tables -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Tables</h6>
                        <h4 class="mb-0">{{ $table_count }}</h4>
                    </div>
                    <div>
                        <i class="fas fa-table fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SQL History Count -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">SQL Queries</h6>
                        <h4 class="mb-0">{{ $query_count }}</h4>
                    </div>
                    <div>
                        <i class="fas fa-history fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Database Size -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Database Size</h6>
                        <h4 class="mb-0">{{ $database_size }}</h4>
                    </div>
                    <div>
                        <i class="fas fa-hdd fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tables Overview -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Database Tables</h5>
            </div>
            <div class="card-body">
                @if(count($tables) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Table Name</th>
                                    <th>Rows</th>
                                    <th>Size (KB)</th>
                                    <th>Engine</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tables as $table)
                                <tr>
                                    <td><strong>{{ $table['name'] }}</strong></td>
                                    <td>{{ number_format($table['rows']) }}</td>
                                    <td>{{ number_format($table['size'], 2) }}</td>
                                    <td>{{ $table['engine'] }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" onclick="showTableStructure('{{ $table['name'] }}')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-success" onclick="browseTable('{{ $table['name'] }}')">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-table fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No tables found in the database.</p>
                        <a href="{{ route('admin.ddl.create-table') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Create Your First Table
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent SQL History -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent SQL Queries</h5>
            </div>
            <div class="card-body">
                @if(count($recent_queries) > 0)
                    @foreach($recent_queries as $query)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <small class="text-muted">{{ $query->created_at->diffForHumans() }}</small>
                                <div class="sql-display small p-2 mt-1" style="font-size: 0.8rem;">
                                    {{ Str::limit($query->sql_command, 80) }}
                                </div>
                            </div>
                            <span class="badge bg-{{ $query->status === 'success' ? 'success' : 'danger' }} ms-2">
                                {{ $query->status }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                    <div class="text-center">
                        <a href="{{ route('admin.history') }}" class="btn btn-outline-primary btn-sm">
                            View All History
                        </a>
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-history fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No SQL history yet.</p>
                    </div>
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
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.ddl.create-table') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-table d-block mb-2"></i>
                            Create Table
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.dml.insert') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-plus-circle d-block mb-2"></i>
                            Insert Data
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.query.select') }}" class="btn btn-outline-info w-100">
                            <i class="fas fa-search d-block mb-2"></i>
                            Query Data
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.advanced.views') }}" class="btn btn-outline-warning w-100">
                            <i class="fas fa-eye d-block mb-2"></i>
                            Create View
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Table Structure Modal -->
<div class="modal fade" id="tableStructureModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Table Structure</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="tableStructureContent">
                <!-- Table structure will be loaded here -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showTableStructure(tableName) {
    // Show loading state
    document.getElementById('tableStructureContent').innerHTML = `
        <div class="text-center">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p>Loading table structure for <strong>${tableName}</strong>...</p>
        </div>
    `;

    const modal = new bootstrap.Modal(document.getElementById('tableStructureModal'));
    modal.show();

    // Make AJAX call to get table structure
    fetch(`/admin/table-structure-ajax/${tableName}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let html = `<h6>Table: ${data.table_name}</h6>`;
                html += `<div class="table-responsive"><table class="table table-sm table-striped">`;
                html += `<thead><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr></thead><tbody>`;

                data.data.forEach(column => {
                    html += `<tr>`;
                    html += `<td><strong>${column.Field}</strong></td>`;
                    html += `<td><code>${column.Type}</code></td>`;
                    html += `<td>${column.Null === 'YES' ? '<span class="text-warning">NULL</span>' : '<span class="text-danger">NOT NULL</span>'}</td>`;
                    html += `<td>${column.Key ? `<span class="badge bg-${column.Key === 'PRI' ? 'primary' : 'info'}">${column.Key}</span>` : '-'}</td>`;
                    html += `<td>${column.Default !== null ? column.Default : '<span class="text-muted">-</span>'}</td>`;
                    html += `</tr>`;
                });

                html += `</tbody></table></div>`;
                html += `<div class="mt-3"><a href="/admin/table-structure/${tableName}" class="btn btn-primary btn-sm">View Full Details</a></div>`;

                document.getElementById('tableStructureContent').innerHTML = html;
            } else {
                document.getElementById('tableStructureContent').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Failed to load table structure.
                    </div>
                `;
            }
        })
        .catch(error => {
            document.getElementById('tableStructureContent').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error loading table structure: ${error.message}
                </div>
            `;
        });
}

function browseTable(tableName) {
    // Redirect to query page with pre-filled SELECT query
    window.location.href = `/admin/query/select?table=${tableName}`;
}
</script>
@endpush
