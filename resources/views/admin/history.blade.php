@extends('layouts.admin')

@section('title', 'SQL History')
@section('subtitle', 'View all executed SQL commands and their results')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>SQL Execution History</h5>
                    </div>
                    <div class="col-auto">
                        <div class="d-flex gap-2">
                            <!-- Export Button -->
                            <button class="btn btn-outline-secondary btn-sm" onclick="exportHistory()">
                                <i class="fas fa-download me-1"></i>Export
                            </button>
                            <!-- Clear History Button -->
                            <button class="btn btn-outline-danger btn-sm" onclick="clearHistory()" data-bs-toggle="modal" data-bs-target="#clearHistoryModal">
                                <i class="fas fa-trash me-1"></i>Clear History
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label">Operation Type</label>
                        <select name="operation_type" class="form-select">
                            <option value="">All Operations</option>
                            @foreach($operationTypes as $type)
                                <option value="{{ $type }}" {{ request('operation_type') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success</option>
                            <option value="error" {{ request('status') == 'error' ? 'selected' : '' }}>Error</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Search SQL</label>
                        <input type="text" name="search" class="form-control" placeholder="Search in SQL commands..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </div>
                </form>

                <!-- History Table -->
                @if($histories->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="120">Time</th>
                                    <th width="100">Operation</th>
                                    <th width="80">Status</th>
                                    <th>SQL Command</th>
                                    <th width="80">Rows</th>
                                    <th width="80">Time (s)</th>
                                    <th width="100">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($histories as $history)
                                <tr>
                                    <td>
                                        <small class="text-muted">{{ $history->created_at->format('M j, H:i') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $history->operation_type }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $history->status === 'success' ? 'success' : 'danger' }}">
                                            <i class="fas fa-{{ $history->status === 'success' ? 'check' : 'times' }}"></i>
                                            {{ ucfirst($history->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="sql-command-preview" style="max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-family: 'Courier New', monospace; font-size: 0.9rem;">
                                            {{ $history->sql_command }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $history->affected_rows ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $history->execution_time ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" onclick="viewDetails({{ $history->id }})" data-bs-toggle="modal" data-bs-target="#detailsModal">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-secondary" onclick="copySQL('{{ addslashes($history->sql_command) }}')">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                            @if($history->status === 'success' && $history->operation_type !== 'SELECT')
                                            <button class="btn btn-outline-success" onclick="rerunSQL('{{ addslashes($history->sql_command) }}')">
                                                <i class="fas fa-redo"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            <small class="text-muted">
                                Showing {{ $histories->firstItem() }} to {{ $histories->lastItem() }} of {{ $histories->total() }} results
                            </small>
                        </div>
                        <div>
                            {{ $histories->appends(request()->all())->links() }}
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No SQL History Found</h5>
                        <p class="text-muted">Execute some SQL commands to see them here.</p>
                        <a href="{{ route('admin.query.select') }}" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Run Your First Query
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">SQL Execution Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailsContent">
                <!-- Details content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="copyModalSQL()">
                    <i class="fas fa-copy me-2"></i>Copy SQL
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Clear History Modal -->
<div class="modal fade" id="clearHistoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Clear SQL History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Warning!</strong> This action will permanently delete all SQL execution history.
                    This cannot be undone.
                </div>
                <p>Are you sure you want to clear all SQL history?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmClearHistory()">
                    <i class="fas fa-trash me-2"></i>Clear History
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentModalSQL = '';

function viewDetails(historyId) {
    document.getElementById('detailsContent').innerHTML = `
        <div class="text-center">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;

    // Make AJAX call to get history details
    fetch(`/admin/history/${historyId}/detail`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const history = data.data;
            currentModalSQL = history.sql_command;

            // Format the content
            let resultHtml = '';
            if (history.query_result && Array.isArray(history.query_result) && history.query_result.length > 0) {
                resultHtml = `
                    <div class="mb-3">
                        <h6>Query Results (${history.query_result.length} rows):</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        ${Object.keys(history.query_result[0]).map(key => `<th>${key}</th>`).join('')}
                                    </tr>
                                </thead>
                                <tbody>
                                    ${history.query_result.slice(0, 10).map(row => `
                                        <tr>
                                            ${Object.values(row).map(value => `<td>${value !== null ? value : '<em>null</em>'}</td>`).join('')}
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                            ${history.query_result.length > 10 ? `<small class="text-muted">Showing first 10 rows of ${history.query_result.length} total rows</small>` : ''}
                        </div>
                    </div>
                `;
            }

            document.getElementById('detailsContent').innerHTML = `
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <h6>SQL Command:</h6>
                            <pre class="bg-light p-3 rounded"><code>${history.sql_command}</code></pre>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Operation Type:</strong>
                                    <span class="badge bg-info ms-2">${history.operation_type}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Status:</strong>
                                    <span class="badge bg-${history.status === 'success' ? 'success' : 'danger'} ms-2">
                                        <i class="fas fa-${history.status === 'success' ? 'check' : 'times'} me-1"></i>
                                        ${history.status}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Execution Time:</strong>
                                    <span class="text-muted">${history.execution_time ? history.execution_time + ' ms' : 'N/A'}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Affected Rows:</strong>
                                    <span class="text-muted">${history.affected_rows ?? 'N/A'}</span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <strong>Executed At:</strong>
                            <span class="text-muted">${history.created_at}</span>
                        </div>

                        ${history.result_message ? `
                            <div class="mb-3">
                                <strong>Result Message:</strong>
                                <div class="alert alert-${history.status === 'success' ? 'success' : 'danger'}">
                                    ${history.result_message}
                                </div>
                            </div>
                        ` : ''}

                        ${resultHtml}
                    </div>
                </div>
            `;
        } else {
            document.getElementById('detailsContent').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error loading details: ${data.message}
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('detailsContent').innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Error loading details. Please try again.
            </div>
        `;
    });
}

function copySQL(sql) {
    navigator.clipboard.writeText(sql).then(function() {
        // Show success feedback
        const toast = document.createElement('div');
        toast.className = 'toast-container position-fixed top-0 end-0 p-3';
        toast.innerHTML = `
            <div class="toast show" role="alert">
                <div class="toast-header">
                    <i class="fas fa-check-circle text-success me-2"></i>
                    <strong class="me-auto">Success</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">SQL copied to clipboard!</div>
            </div>
        `;
        document.body.appendChild(toast);
        setTimeout(() => document.body.removeChild(toast), 3000);
    });
}

function copyModalSQL() {
    if (currentModalSQL) {
        copySQL(currentModalSQL);
    }
}

function rerunSQL(sql) {
    if (confirm('Are you sure you want to re-run this SQL command?')) {
        // Here you would implement re-execution
        console.log('Re-running SQL:', sql);
        alert('Re-run functionality will be implemented');
    }
}

function exportHistory() {
    // Implementation for exporting history
    alert('Export functionality will be implemented');
}

function clearHistory() {
    // Modal is already shown by data-bs-target
}

function confirmClearHistory() {
    // Here you would make an AJAX call to clear history
    alert('Clear history functionality will be implemented');
    bootstrap.Modal.getInstance(document.getElementById('clearHistoryModal')).hide();
}
</script>
@endpush
