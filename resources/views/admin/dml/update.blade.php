@extends('layouts.admin')

@section('title', 'Update Data')
@section('subtitle', 'Data Manipulation Language (DML) - UPDATE')

@section('content')
<script>
    // Pass table columns data from PHP to JavaScript
    const tableColumnsData = @json($tableColumns);
</script>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Update Data</h5>
            </div>
            <div class="card-body">
                <form id="updateForm">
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
                            <label class="form-label">Update Method</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="update_method" id="method_form" value="form" checked>
                                <label class="btn btn-outline-primary" for="method_form">Form Input</label>

                                <input type="radio" class="btn-check" name="update_method" id="method_sql" value="sql">
                                <label class="btn btn-outline-primary" for="method_sql">Raw SQL</label>
                            </div>
                        </div>

                        <!-- Form Input Method -->
                        <div id="formMethod">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Note:</strong> Use the WHERE clause to specify which records to update. Leave WHERE clause empty to update all records (use with caution).
                            </div>

                            <div id="setInputs">
                                <h6 class="mb-3">SET Clause (columns to update)</h6>
                                <!-- SET inputs will be dynamically generated here -->
                            </div>

                            <div id="whereInputs" class="mt-4">
                                <h6 class="mb-3">WHERE Clause (conditions - optional)</h6>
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
                                    placeholder="UPDATE table_name SET column1 = value1, column2 = value2 WHERE condition;"
                                    style="font-family: 'Courier New', monospace;"></textarea>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning btn-execute">
                                <i class="fas fa-play me-2"></i>Execute Update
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
                    <pre class="mb-0"><code class="language-sql">-- Select a table to start updating data</code></pre>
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
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>UPDATE Statement Reference</h6>
            </div>
            <div class="card-body">
                <h6>Basic Syntax:</h6>
                <pre class="bg-light p-2 rounded"><code class="language-sql">UPDATE table_name
SET column1 = value1, column2 = value2
WHERE condition;</code></pre>

                <h6 class="mt-3">Examples:</h6>
                <ul class="list-unstyled">
                    <li><code class="bg-light px-1 rounded">UPDATE users SET name = 'John' WHERE id = 1;</code></li>
                    <li><code class="bg-light px-1 rounded">UPDATE players SET points = points + 10 WHERE team_id = 5;</code></li>
                    <li><code class="bg-light px-1 rounded">UPDATE fixtures SET finished = 1 WHERE kickoff_time < NOW();</code></li>
                </ul>

                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Warning:</strong> UPDATE operations can modify multiple records. Always use WHERE clauses to limit the scope of your changes.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let setInputsCount = 0;
let whereConditionsCount = 0;

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('table_name').addEventListener('change', function() {
        const tableName = this.value;
        if (tableName) {
            loadTableColumns(tableName);
            document.getElementById('columnsSection').style.display = 'block';
        } else {
            document.getElementById('columnsSection').style.display = 'none';
        }
    });

    document.querySelectorAll('input[name="update_method"]').forEach(radio => {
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

    // Event listeners for dynamic SQL preview updates
    document.addEventListener('input', updateSQLPreview);
    document.addEventListener('change', updateSQLPreview);

    // Form submission
    document.getElementById('updateForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const method = document.querySelector('input[name="update_method"]:checked').value;
        const formData = new FormData(this);

        if (method === 'sql') {
            formData.set('sql', document.getElementById('raw_sql').value);
        } else {
            // Build SQL from form inputs
            const tableName = document.getElementById('table_name').value;
            let sql = `UPDATE ${tableName} SET `;

            const setColumns = document.querySelectorAll('input[name="set_columns[]"]');
            const setValues = document.querySelectorAll('input[name="set_values[]"]');

            const setParts = [];
            setColumns.forEach((col, index) => {
                if (col.value && setValues[index].value) {
                    const value = isNaN(setValues[index].value) ? `'${setValues[index].value}'` : setValues[index].value;
                    setParts.push(`${col.value} = ${value}`);
                }
            });

            sql += setParts.join(', ');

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

        // Submit the form
        fetch('/admin/dml/update', {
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
                    <strong>Network Error:</strong> Failed to execute the update.
                </div>
            `;
        });
    });
});

function loadTableColumns(tableName) {
    // Use actual table columns data passed from PHP
    const columns = tableColumnsData[tableName] || [];
    generateSetInputs(columns);
    generateWhereInputs(columns);
    updateSQLPreview();
}

function generateSetInputs(columns) {
    const setInputs = document.getElementById('setInputs');
    const existingInputs = setInputs.querySelectorAll('.set-input-group');
    existingInputs.forEach(input => input.remove());

    setInputsCount = 0;

    // Show all columns directly
    columns.forEach(column => {
        // Skip system columns
        if (column.Field !== 'id' && column.Field !== 'created_at' && column.Field !== 'updated_at') {
            addSetInputForColumn(column);
        }
    });
}

function addSetInputForColumn(column) {
    setInputsCount++;
    const setInputs = document.getElementById('setInputs');

    const inputGroup = document.createElement('div');
    inputGroup.className = 'input-group mb-2 set-input-group';
    inputGroup.innerHTML = `
        <span class="input-group-text">${setInputsCount === 1 ? 'SET' : 'AND'}</span>
        <span class="input-group-text">${column.Field}</span>
        <span class="input-group-text">=</span>
        <input type="text" class="form-control value-input" name="set_values[]" placeholder="New value for ${column.Field}" data-column="${column.Field}">
        <input type="hidden" name="set_columns[]" value="${column.Field}">
    `;

    setInputs.appendChild(inputGroup);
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
    const method = document.querySelector('input[name="update_method"]:checked').value;
    let sql = '';

    if (method === 'form') {
        const tableName = document.getElementById('table_name').value;
        if (!tableName) {
            sql = '-- Select a table to start updating data';
        } else {
            sql = `UPDATE ${tableName}\nSET `;

            const setColumns = document.querySelectorAll('input[name="set_columns[]"]');
            const setValues = document.querySelectorAll('input[name="set_values[]"]');

            const setParts = [];
            setColumns.forEach((col, index) => {
                if (col.value && setValues[index].value) {
                    const value = isNaN(setValues[index].value) ? `'${setValues[index].value}'` : setValues[index].value;
                    setParts.push(`${col.value} = ${value}`);
                }
            });

            if (setParts.length > 0) {
                sql += setParts.join(',\n    ');
            } else {
                sql += '-- Choose columns to update';
            }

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
                sql += '\n-- No WHERE conditions (will update ALL records!)';
            }
        }
    } else {
        const rawSQL = document.getElementById('raw_sql').value;
        sql = rawSQL || '-- Enter your UPDATE SQL statement here';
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
</script>
@endpush
