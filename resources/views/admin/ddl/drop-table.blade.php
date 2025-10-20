@extends('layouts.admin')

@section('title', 'Drop Table')
@section('subtitle', 'Data Definition Language (DDL) - DROP TABLE')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-trash-alt me-2"></i>Drop Table</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Warning!</strong> Dropping a table will permanently delete all data and the table structure.
                    This action cannot be undone.
                </div>

                <form id="dropTableForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Select Table to Drop <span class="text-danger">*</span></label>
                        <select class="form-select" name="table_name" id="table_name" required>
                            <option value="">Choose a table...</option>
                            @foreach($tables as $table)
                                <option value="{{ $table['name'] }}">{{ $table['name'] }} ({{ number_format($table['rows']) }} rows)</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="confirm" id="confirm" required>
                            <label class="form-check-label" for="confirm">
                                I understand that this action will permanently delete the table and all its data
                            </label>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-danger" disabled id="submitBtn">
                            <i class="fas fa-trash me-2"></i>Drop Table
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-code me-2"></i>Generated SQL</h5>
            </div>
            <div class="card-body">
                <div class="sql-display" id="sqlPreview">
                    <pre class="mb-0"><code class="language-sql">-- Select a table to generate DROP SQL</code></pre>
                </div>
            </div>
        </div>

        <div class="card mt-3" id="resultCard" style="display: none;">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-terminal me-2"></i>Execution Result</h6>
            </div>
            <div class="card-body" id="executionResult">
                <!-- Result will be displayed here -->
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-table me-2"></i>Available Tables</h6>
            </div>
            <div class="card-body">
                @if(count($tables) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Table Name</th>
                                    <th>Rows</th>
                                    <th>Size</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tables as $table)
                                <tr>
                                    <td><strong>{{ $table['name'] }}</strong></td>
                                    <td>{{ number_format($table['rows']) }}</td>
                                    <td>{{ number_format($table['size'], 2) }} KB</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-table fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No tables found in the database.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let generatedSQL = '';

document.addEventListener('DOMContentLoaded', function() {
    const tableSelect = document.getElementById('table_name');
    const confirmCheckbox = document.getElementById('confirm');
    const submitBtn = document.getElementById('submitBtn');

    function updateSQL() {
        const tableName = tableSelect.value;
        if (tableName) {
            generatedSQL = `DROP TABLE \`${tableName}\`;`;
            document.getElementById('sqlPreview').innerHTML =
                `<pre class="mb-0"><code class="language-sql">${generatedSQL}</code></pre>`;

            if (typeof Prism !== 'undefined') {
                Prism.highlightAll();
            }
        } else {
            generatedSQL = '';
            document.getElementById('sqlPreview').innerHTML =
                '<pre class="mb-0"><code class="language-sql">-- Select a table to generate DROP SQL</code></pre>';
        }
        updateSubmitButton();
    }

    function updateSubmitButton() {
        const hasTable = tableSelect.value !== '';
        const isConfirmed = confirmCheckbox.checked;
        submitBtn.disabled = !(hasTable && isConfirmed);
    }

    tableSelect.addEventListener('change', updateSQL);
    confirmCheckbox.addEventListener('change', updateSubmitButton);

    // Form submission
    document.getElementById('dropTableForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const tableName = tableSelect.value;

        if (!confirm(`Are you absolutely sure you want to drop the table "${tableName}"? This action cannot be undone and will delete all data.`)) {
            return;
        }

        // Show loading
        document.getElementById('resultCard').style.display = 'block';
        document.getElementById('executionResult').innerHTML = `
            <div class="text-center">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Dropping table...</span>
                </div>
                <p class="mt-2">Dropping table...</p>
            </div>
        `;

        // Execute SQL via AJAX
        fetch('/admin/execute-sql', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                sql: generatedSQL,
                operation_type: 'DROP'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('executionResult').innerHTML = `
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Success!</strong> Table "${tableName}" dropped successfully.
                        <br><small>Execution time: ${data.execution_time}s</small>
                    </div>
                `;

                // Remove the dropped table from the select
                tableSelect.querySelector(`option[value="${tableName}"]`).remove();
                tableSelect.value = '';
                confirmCheckbox.checked = false;
                updateSQL();

                // Refresh page after 2 seconds
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            } else {
                document.getElementById('executionResult').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Error:</strong> ${data.message}
                    </div>
                `;
            }
        })
        .catch(error => {
            document.getElementById('executionResult').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Error:</strong> Failed to execute SQL. Please try again.
                </div>
            `;
        });
    });
});
</script>
@endpush
