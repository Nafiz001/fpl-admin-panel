@extends('layouts.admin')

@section('title', 'Delete Data')
@section('subtitle', 'Data Manipulation Language (DML) - DELETE FROM')

@section('content')
<script>
    // Pass table columns data from PHP to JavaScript
    const tableColumnsData = @json($tableColumns);
</script>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-trash me-2"></i>Delete Data</h5>
            </div>
            <div class="card-body">
                <form id="deleteForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Target Table <span class="text-danger">*</span></label>
                        <select class="form-select" name="table_name" id="table_name" required>
                            <option value="">Choose a table...</option>
                            @foreach($tables as $table)
                                <option value="{{ $table['name'] }}">{{ $table['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="columnsSection" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">Delete Method</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="delete_method" id="method_form" value="form" checked>
                                <label class="btn btn-outline-primary" for="method_form">Form Input</label>

                                <input type="radio" class="btn-check" name="delete_method" id="method_sql" value="sql">
                                <label class="btn btn-outline-primary" for="method_sql">Raw SQL</label>
                            </div>
                        </div>

                        <!-- Form Input Method -->
                        <div id="formMethod">
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Warning:</strong> DELETE operations permanently remove data. Always use WHERE clauses to limit the scope of your deletions.
                            </div>

                            <div id="whereInputs">
                                <h6 class="mb-3">WHERE Clause (conditions - required)</h6>
                                <div id="whereConditions">
                                    <!-- WHERE conditions will be dynamically generated here -->
                                </div>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="addWhereCondition()">
                                    <i class="fas fa-plus me-1"></i>Add WHERE Condition
                                </button>
                            </div>
                        </div>

                        <!-- Raw SQL Method -->
                        <div id="sqlMethod" style="display: none;">
                            <div class="mb-3">
                                <label class="form-label">SQL Statement</label>
                                <textarea class="form-control" name="raw_sql" id="raw_sql" rows="8"
                                    placeholder="DELETE FROM table_name WHERE condition;"
                                    style="font-family: 'Courier New', monospace;"></textarea>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger btn-execute">
                                <i class="fas fa-play me-2"></i>Execute Delete
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-code me-2"></i>Generated SQL</h5>
                <button class="btn btn-outline-secondary btn-sm" onclick="copyGeneratedSQL()" id="copyBtn">
                    <i class="fas fa-copy me-1"></i>Copy
                </button>
            </div>
            <div class="card-body">
                <div class="sql-display" id="sqlPreview">
                    <pre class="mb-0"><code class="language-sql">-- Select a table to start deleting data</code></pre>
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
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>DELETE Statement Reference</h6>
            </div>
            <div class="card-body">
                <h6>Basic Syntax:</h6>
                <pre class="bg-light p-2 rounded"><code class="language-sql">DELETE FROM table_name
WHERE condition;</code></pre>

                <h6 class="mt-3">Examples:</h6>
                <ul class="list-unstyled">
                    <li><code class="bg-light px-1 rounded">DELETE FROM users WHERE id = 1;</code></li>
                    <li><code class="bg-light px-1 rounded">DELETE FROM players WHERE team_id = 5 AND points < 10;</code></li>
                    <li><code class="bg-light px-1 rounded">DELETE FROM fixtures WHERE finished = 0 AND kickoff_time < '2024-01-01';</code></li>
                </ul>

                <div class="alert alert-danger mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Danger:</strong> DELETE operations cannot be undone. Always backup your data before performing delete operations.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let whereConditionsCount = 0;

document.getElementById('table_name').addEventListener('change', function() {
    const tableName = this.value;
    if (tableName) {
        loadTableColumns(tableName);
        document.getElementById('columnsSection').style.display = 'block';
    } else {
        document.getElementById('columnsSection').style.display = 'none';
    }
});

document.querySelectorAll('input[name="delete_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const formMethod = document.getElementById('formMethod');
        const sqlMethod = document.getElementById('sqlMethod');

        if (this.value === 'form') {
            formMethod.style.display = 'block';
            sqlMethod.style.display = 'none';
        } else {
            formMethod.style.display = 'none';
            sqlMethod.style.display = 'block';
        }
    });
});

function loadTableColumns(tableName) {
    // Use actual table columns data passed from PHP
    const columns = tableColumnsData[tableName] || [];
    generateWhereInputs(columns);
    updateSQLPreview();
}

function generateWhereInputs(columns) {
    const whereConditions = document.getElementById('whereConditions');
    whereConditions.innerHTML = '';

    // Add one initial WHERE condition
    addWhereCondition();
}

function addWhereCondition() {
    whereConditionsCount++;
    const whereConditions = document.getElementById('whereConditions');

    const conditionDiv = document.createElement('div');
    conditionDiv.className = 'input-group mb-2 where-condition';
    conditionDiv.innerHTML = `
        <span class="input-group-text">${whereConditionsCount === 1 ? 'WHERE' : 'AND'}</span>
        <select class="form-select column-select" name="where_columns[]" required>
            <option value="">Choose column...</option>
        </select>
        <select class="form-select operator-select" name="where_operators[]" required>
            <option value="=">=</option>
            <option value="!=">!=</option>
            <option value="<"><</option>
            <option value="<="><=</option>
            <option value=">">></option>
            <option value=">=">>=</option>
            <option value="LIKE">LIKE</option>
            <option value="IN">IN</option>
        </select>
        <input type="text" class="form-control value-input" name="where_values[]" placeholder="Value" required>
        <button type="button" class="btn btn-outline-danger" onclick="removeWhereCondition(this)">
            <i class="fas fa-times"></i>
        </button>
    `;

    // Populate column options
    const columnSelect = conditionDiv.querySelector('.column-select');
    const tableName = document.getElementById('table_name').value;
    const columns = tableColumnsData[tableName] || [];
    columns.forEach(column => {
        const option = document.createElement('option');
        option.value = column.Field;
        option.textContent = column.Field;
        columnSelect.appendChild(option);
    });

    whereConditions.appendChild(conditionDiv);
}

function removeWhereCondition(button) {
    button.closest('.where-condition').remove();
    updateSQLPreview();
}

function updateSQLPreview() {
    const method = document.querySelector('input[name="delete_method"]:checked').value;
    let sql = '';

    if (method === 'form') {
        const tableName = document.getElementById('table_name').value;
        if (!tableName) {
            sql = '-- Select a table to start deleting data';
        } else {
            sql = `DELETE FROM ${tableName}`;

            // Add WHERE clause
            const whereColumns = document.querySelectorAll('select[name="where_columns[]"]');
            const whereOperators = document.querySelectorAll('select[name="where_operators[]"]');
            const whereValues = document.querySelectorAll('input[name="where_values[]"]');

            const whereParts = [];
            whereColumns.forEach((col, index) => {
                if (col.value && whereValues[index].value) {
                    const value = isNaN(whereValues[index].value) ? `'${whereValues[index].value}'` : whereValues[index].value;
                    whereParts.push(`${col.value} ${whereOperators[index].value} ${value}`);
                }
            });

            if (whereParts.length > 0) {
                sql += '\nWHERE ' + whereParts.join('\n  AND ');
            } else {
                sql += '\n-- No WHERE conditions (will delete ALL records!)';
            }
        }
    } else {
        const rawSQL = document.getElementById('raw_sql').value;
        sql = rawSQL || '-- Enter your DELETE SQL statement here';
    }

    document.querySelector('#sqlPreview code').textContent = sql;
}

function copyGeneratedSQL() {
    const sql = document.querySelector('#sqlPreview code').textContent;
    navigator.clipboard.writeText(sql).then(() => {
        const copyBtn = document.getElementById('copyBtn');
        const originalText = copyBtn.innerHTML;
        copyBtn.innerHTML = '<i class="fas fa-check me-1"></i>Copied!';
        copyBtn.classList.remove('btn-outline-secondary');
        copyBtn.classList.add('btn-success');

        setTimeout(() => {
            copyBtn.innerHTML = originalText;
            copyBtn.classList.remove('btn-success');
            copyBtn.classList.add('btn-outline-secondary');
        }, 2000);
    });
}

// Event listeners for dynamic SQL preview updates
document.addEventListener('input', updateSQLPreview);
document.addEventListener('change', updateSQLPreview);

// Form submission
document.getElementById('deleteForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const method = document.querySelector('input[name="delete_method"]:checked').value;
    const formData = new FormData(this);

    if (method === 'sql') {
        formData.set('sql', document.getElementById('raw_sql').value);
    } else {
        // Build SQL from form inputs
        const tableName = document.getElementById('table_name').value;
        let sql = `DELETE FROM ${tableName}`;

        // Add WHERE clause
        const whereColumns = document.querySelectorAll('select[name="where_columns[]"]');
        const whereOperators = document.querySelectorAll('select[name="where_operators[]"]');
        const whereValues = document.querySelectorAll('input[name="where_values[]"]');

        const whereParts = [];
        whereColumns.forEach((col, index) => {
            if (col.value && whereValues[index].value) {
                const value = isNaN(whereValues[index].value) ? `'${whereValues[index].value}'` : whereValues[index].value;
                whereParts.push(`${col.value} ${whereOperators[index].value} ${value}`);
            }
        });

        if (whereParts.length > 0) {
            sql += ' WHERE ' + whereParts.join(' AND ');
        }

        formData.set('sql', sql);
    }

    // Confirm deletion
    if (!confirm('Are you sure you want to execute this DELETE statement? This action cannot be undone.')) {
        return;
    }

    // Submit the form
    fetch('/admin/dml/delete', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        const resultCard = document.getElementById('resultCard');
        const executionResult = document.getElementById('executionResult');

        resultCard.style.display = 'block';

        if (data.success) {
            executionResult.innerHTML = `
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Success!</strong> ${data.message}
                </div>
                ${data.result ? `<pre class="bg-light p-2 rounded mt-2"><code>${JSON.stringify(data.result, null, 2)}</code></pre>` : ''}
            `;
        } else {
            executionResult.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Error:</strong> ${data.message}
                </div>
            `;
        }

        // Scroll to result
        resultCard.scrollIntoView({ behavior: 'smooth' });
    })
    .catch(error => {
        console.error('Error:', error);
        const resultCard = document.getElementById('resultCard');
        const executionResult = document.getElementById('executionResult');

        resultCard.style.display = 'block';
        executionResult.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Network Error:</strong> Failed to execute the delete.
            </div>
        `;
    });
});
</script>
@endpush
