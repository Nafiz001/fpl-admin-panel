@extends('layouts.admin')

@section('title', 'Insert Data')
@section('subtitle', 'Data Manipulation Language (DML) - INSERT INTO')

@section('content')
<script>
    // Pass table columns data from PHP to JavaScript
    const tableColumnsData = @json($tableColumns);
</script>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Insert Data</h5>
            </div>
            <div class="card-body">
                <form id="insertForm">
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
                            <label class="form-label">Insert Method</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="insert_method" id="method_form" value="form" checked>
                                <label class="btn btn-outline-primary" for="method_form">Form Input</label>

                                <input type="radio" class="btn-check" name="insert_method" id="method_sql" value="sql">
                                <label class="btn btn-outline-primary" for="method_sql">Raw SQL</label>
                            </div>
                        </div>

                        <!-- Form Input Method -->
                        <div id="formMethod">
                            <div id="columnInputs">
                                <!-- Column inputs will be dynamically generated here -->
                            </div>
                            <div class="mb-3">
                                <button type="button" class="btn btn-outline-success btn-sm" onclick="addRow()">
                                    <i class="fas fa-plus me-1"></i>Add Another Row
                                </button>
                                <button type="button" class="btn btn-outline-warning btn-sm" onclick="clearRows()">
                                    <i class="fas fa-eraser me-1"></i>Clear All
                                </button>
                            </div>
                        </div>

                        <!-- Raw SQL Method -->
                        <div id="sqlMethod" style="display: none;">
                            <div class="mb-3">
                                <label class="form-label">SQL Statement</label>
                                <textarea class="form-control" name="raw_sql" id="raw_sql" rows="8"
                                    placeholder="INSERT INTO table_name (column1, column2, ...) VALUES (value1, value2, ...);"
                                    style="font-family: 'Courier New', monospace;"></textarea>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-execute">
                                <i class="fas fa-play me-2"></i>Execute Insert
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
                    <pre class="mb-0"><code class="language-sql">-- Select a table to start inserting data</code></pre>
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
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>INSERT Statement Reference</h6>
            </div>
            <div class="card-body">
                <h6>Basic Syntax:</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">INSERT INTO table_name (column1, column2, column3, ...)
VALUES (value1, value2, value3, ...);</code></pre>
                </div>

                <h6 class="mt-3">Multiple Rows:</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">INSERT INTO table_name (column1, column2, ...)
VALUES
    (value1a, value2a, ...),
    (value1b, value2b, ...),
    (value1c, value2c, ...);</code></pre>
                </div>

                <h6 class="mt-3">Data Types:</h6>
                <ul class="list-unstyled small">
                    <li><strong>String:</strong> Use single quotes 'text'</li>
                    <li><strong>Number:</strong> No quotes 123, 45.67</li>
                    <li><strong>Date:</strong> '2024-01-15' or '2024-01-15 10:30:00'</li>
                    <li><strong>Boolean:</strong> TRUE/FALSE or 1/0</li>
                    <li><strong>NULL:</strong> Use NULL (no quotes)</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let generatedSQL = '';
let tableColumns = [];
let rowCount = 0;

document.addEventListener('DOMContentLoaded', function() {
    const tableSelect = document.getElementById('table_name');
    const insertMethodRadios = document.querySelectorAll('input[name="insert_method"]');

    tableSelect.addEventListener('change', function() {
        if (this.value) {
            loadTableColumns(this.value);
            document.getElementById('columnsSection').style.display = 'block';
        } else {
            document.getElementById('columnsSection').style.display = 'none';
            updateSQLPreview();
        }
    });

    insertMethodRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'form') {
                document.getElementById('formMethod').style.display = 'block';
                document.getElementById('sqlMethod').style.display = 'none';
            } else {
                document.getElementById('formMethod').style.display = 'none';
                document.getElementById('sqlMethod').style.display = 'block';
            }
            updateSQLPreview();
        });
    });

    document.getElementById('raw_sql').addEventListener('input', updateSQLPreview);
});

function loadTableColumns(tableName) {
    // Use actual table columns data passed from PHP
    tableColumns = tableColumnsData[tableName] || [];
    generateColumnInputs();
}

function generateColumnInputs() {
    const container = document.getElementById('columnInputs');
    container.innerHTML = '';

    // Add header
    const header = document.createElement('div');
    header.className = 'row g-2 mb-2';
    header.innerHTML = '<div class="col-12"><strong>Row 1:</strong></div>';
    container.appendChild(header);

    // Add column inputs
    const row = document.createElement('div');
    row.className = 'row g-2 mb-3 data-row';
    row.setAttribute('data-row', '0');

    tableColumns.forEach((column, index) => {
        const colDiv = document.createElement('div');
        colDiv.className = 'col-md-6 mb-2';

        let inputHtml = '';
        if (column.Type.includes('text') || column.Type.includes('varchar')) {
            inputHtml = `<input type="text" class="form-control" name="data[0][${column.Field}]" placeholder="${column.Field}${column.Null === 'YES' ? ' (optional)' : ' *'}" ${column.Null === 'YES' ? '' : 'required'}>`;
        } else if (column.Type.includes('int') || column.Type.includes('decimal')) {
            inputHtml = `<input type="number" class="form-control" name="data[0][${column.Field}]" placeholder="${column.Field}${column.Null === 'YES' ? ' (optional)' : ' *'}" ${column.Null === 'YES' ? '' : 'required'}>`;
        } else if (column.Type.includes('date') || column.Type.includes('timestamp')) {
            inputHtml = `<input type="datetime-local" class="form-control" name="data[0][${column.Field}]" ${column.Null === 'YES' ? '' : 'required'}>`;
        } else {
            inputHtml = `<input type="text" class="form-control" name="data[0][${column.Field}]" placeholder="${column.Field}${column.Null === 'YES' ? ' (optional)' : ' *'}" ${column.Null === 'YES' ? '' : 'required'}>`;
        }

        colDiv.innerHTML = `
            <label class="form-label small">${column.Field} <small class="text-muted">(${column.Type})</small></label>
            ${inputHtml}
        `;
        row.appendChild(colDiv);
    });

    container.appendChild(row);
    rowCount = 1;

    // Add event listeners
    row.querySelectorAll('input').forEach(input => {
        input.addEventListener('input', updateSQLPreview);
    });
}

function addRow() {
    const container = document.getElementById('columnInputs');
    const header = document.createElement('div');
    header.className = 'row g-2 mb-2 mt-3';
    header.innerHTML = `<div class="col-12"><strong>Row ${rowCount + 1}:</strong> <button type="button" class="btn btn-outline-danger btn-sm ms-2" onclick="removeRow(this)"><i class="fas fa-trash"></i></button></div>`;

    const row = document.createElement('div');
    row.className = 'row g-2 mb-3 data-row';
    row.setAttribute('data-row', rowCount);

    tableColumns.forEach((column, index) => {
        const colDiv = document.createElement('div');
        colDiv.className = 'col-md-6 mb-2';

        let inputHtml = '';
        if (column.Type.includes('text') || column.Type.includes('varchar')) {
            inputHtml = `<input type="text" class="form-control" name="data[${rowCount}][${column.Field}]" placeholder="${column.Field}${column.Null === 'YES' ? ' (optional)' : ' *'}" ${column.Null === 'YES' ? '' : 'required'}>`;
        } else if (column.Type.includes('int') || column.Type.includes('decimal')) {
            inputHtml = `<input type="number" class="form-control" name="data[${rowCount}][${column.Field}]" placeholder="${column.Field}${column.Null === 'YES' ? ' (optional)' : ' *'}" ${column.Null === 'YES' ? '' : 'required'}>`;
        } else if (column.Type.includes('date') || column.Type.includes('timestamp')) {
            inputHtml = `<input type="datetime-local" class="form-control" name="data[${rowCount}][${column.Field}]" ${column.Null === 'YES' ? '' : 'required'}>`;
        } else {
            inputHtml = `<input type="text" class="form-control" name="data[${rowCount}][${column.Field}]" placeholder="${column.Field}${column.Null === 'YES' ? ' (optional)' : ' *'}" ${column.Null === 'YES' ? '' : 'required'}>`;
        }

        colDiv.innerHTML = `
            <label class="form-label small">${column.Field} <small class="text-muted">(${column.Type})</small></label>
            ${inputHtml}
        `;
        row.appendChild(colDiv);
    });

    container.appendChild(header);
    container.appendChild(row);
    rowCount++;

    // Add event listeners
    row.querySelectorAll('input').forEach(input => {
        input.addEventListener('input', updateSQLPreview);
    });

    updateSQLPreview();
}

function removeRow(button) {
    const header = button.closest('.row');
    const row = header.nextElementSibling;
    header.remove();
    row.remove();
    updateSQLPreview();
}

function clearRows() {
    generateColumnInputs();
    updateSQLPreview();
}

function updateSQLPreview() {
    const tableName = document.getElementById('table_name').value;
    const method = document.querySelector('input[name="insert_method"]:checked').value;

    if (!tableName) {
        generatedSQL = '';
        document.getElementById('sqlPreview').innerHTML =
            '<pre class="mb-0"><code class="language-sql">-- Select a table to start inserting data</code></pre>';
        return;
    }

    if (method === 'sql') {
        const rawSQL = document.getElementById('raw_sql').value.trim();
        generatedSQL = rawSQL;
        document.getElementById('sqlPreview').innerHTML =
            `<pre class="mb-0"><code class="language-sql">${rawSQL || '-- Enter your INSERT SQL statement'}</code></pre>`;
    } else {
        // Generate SQL from form data
        const dataRows = document.querySelectorAll('.data-row');
        if (dataRows.length === 0 || tableColumns.length === 0) {
            generatedSQL = '';
            document.getElementById('sqlPreview').innerHTML =
                '<pre class="mb-0"><code class="language-sql">-- Fill in the form to generate INSERT SQL</code></pre>';
            return;
        }

        const columnNames = tableColumns.map(col => `\`${col.Field}\``).join(', ');
        let sql = `INSERT INTO \`${tableName}\` (${columnNames})\nVALUES\n`;

        const values = [];
        dataRows.forEach(row => {
            const rowData = [];
            tableColumns.forEach(column => {
                const input = row.querySelector(`input[name*="[${column.Field}]"]`);
                const value = input ? input.value.trim() : '';

                if (value === '') {
                    rowData.push('NULL');
                } else if (column.Type.includes('varchar') || column.Type.includes('text') || column.Type.includes('date') || column.Type.includes('timestamp')) {
                    rowData.push(`'${value}'`);
                } else {
                    rowData.push(value);
                }
            });
            values.push(`    (${rowData.join(', ')})`);
        });

        sql += values.join(',\n') + ';';
        generatedSQL = sql;

        document.getElementById('sqlPreview').innerHTML =
            `<pre class="mb-0"><code class="language-sql">${sql}</code></pre>`;
    }

    if (typeof Prism !== 'undefined') {
        Prism.highlightAll();
    }
}

function copyGeneratedSQL() {
    if (generatedSQL) {
        navigator.clipboard.writeText(generatedSQL).then(function() {
            const btn = document.getElementById('copyBtn');
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check me-1"></i>Copied!';
            setTimeout(() => {
                btn.innerHTML = originalHtml;
            }, 1000);
        });
    }
}

// Form submission
document.getElementById('insertForm').addEventListener('submit', function(e) {
    e.preventDefault();

    if (!generatedSQL.trim()) {
        alert('Please fill in the form or enter SQL to execute.');
        return;
    }

    // Show loading
    document.getElementById('resultCard').style.display = 'block';
    document.getElementById('executionResult').innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Inserting data...</span>
            </div>
            <p class="mt-2">Inserting data...</p>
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
            operation_type: 'INSERT'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('executionResult').innerHTML = `
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Success!</strong> Data inserted successfully.
                    <br><small>Affected rows: ${data.affected_rows} | Execution time: ${data.execution_time}s</small>
                </div>
            `;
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
</script>
@endpush
