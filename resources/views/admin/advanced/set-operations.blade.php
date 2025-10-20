@extends('layouts.admin')

@section('title', 'Set Operations')
@section('subtitle', 'Combine results from multiple SELECT statements using set operations')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-object-union me-2"></i>Set Operations Builder</h5>
            </div>
            <div class="card-body">
                <!-- Set Operations Builder -->
                <div class="mb-4">
                    <h6 class="mb-3"><i class="fas fa-magic me-2"></i>Set Operation Builder</h6>
                    <form id="setOpBuilderForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">First Query Table</label>
                                <select class="form-select" id="first_table" required>
                                    <option value="">Choose table...</option>
                                    @foreach($tables as $table)
                                        <option value="{{ $table['name'] }}">{{ $table['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Set Operation</label>
                                <select class="form-select" id="set_operation" required>
                                    <option value="UNION">UNION</option>
                                    <option value="UNION ALL">UNION ALL</option>
                                    <option value="INTERSECT">INTERSECT</option>
                                    <option value="EXCEPT">EXCEPT (MINUS)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Second Query Table</label>
                                <select class="form-select" id="second_table" required>
                                    <option value="">Choose table...</option>
                                    @foreach($tables as $table)
                                        <option value="{{ $table['name'] }}">{{ $table['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Columns (optional)</label>
                                <input type="text" class="form-control" id="set_columns" placeholder="id, name, email">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">First Query WHERE (optional)</label>
                                <input type="text" class="form-control" id="first_where" placeholder="status = 'active'">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Second Query WHERE (optional)</label>
                                <input type="text" class="form-control" id="second_where" placeholder="created_at > '2024-01-01'">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-primary w-100" onclick="buildSetOperation()">
                                    <i class="fas fa-wrench me-2"></i>Build Set Operation
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <hr>

                <!-- Raw SQL Editor -->
                <div class="mb-3">
                    <h6 class="mb-3"><i class="fas fa-code me-2"></i>SQL Editor</h6>
                    <form id="sqlQueryForm">
                        @csrf
                        <div class="mb-3">
                            <textarea class="form-control" name="sql" id="sql_editor" rows="12"
                                placeholder="SELECT id, name FROM users WHERE status = 'active'
UNION
SELECT id, name FROM admins WHERE active = 1;"
                                style="font-family: 'Courier New', monospace; font-size: 14px;" required></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-execute">
                                <i class="fas fa-play me-2"></i>Execute Query
                            </button>
                            <div class="btn-group">
                                <button type="button" class="btn btn-outline-secondary" onclick="formatSQL()">
                                    <i class="fas fa-align-left me-2"></i>Format
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="clearEditor()">
                                    <i class="fas fa-eraser me-2"></i>Clear
                                </button>
                                <button type="button" class="btn btn-outline-info" onclick="loadExample()">
                                    <i class="fas fa-lightbulb me-2"></i>Example
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Quick Actions -->
                <div class="card bg-light">
                    <div class="card-body p-3">
                        <h6 class="mb-2"><i class="fas fa-bolt me-2"></i>Quick Set Operations</h6>
                        <div class="d-flex flex-wrap gap-1">
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('UNION')">UNION</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('UNION ALL')">UNION ALL</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('INTERSECT')">INTERSECT</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('EXCEPT')">EXCEPT</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('SELECT')">SELECT</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('FROM ')">FROM</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <!-- Query Result -->
        <div class="card" id="resultCard" style="{{ session('result') ? 'display: block;' : 'display: none;' }}">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Query Result</h5>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-secondary" onclick="exportResult('csv')">
                        <i class="fas fa-file-csv me-1"></i>CSV
                    </button>
                    <button class="btn btn-outline-secondary" onclick="exportResult('json')">
                        <i class="fas fa-file-code me-1"></i>JSON
                    </button>
                </div>
            </div>
            <div class="card-body" id="queryResult">
                @if(session('result'))
                    @php $result = session('result'); @endphp
                    @if($result['success'])
                        @if(isset($result['data']) && count($result['data']) > 0)
                            <div class="alert alert-success mb-3">
                                <i class="fas fa-check-circle me-2"></i>
                                Query executed successfully.
                                <strong>{{ count($result['data']) }} rows</strong> returned in {{ $result['execution_time'] }}s
                            </div>
                            <div class="result-table">
                                <table class="table table-sm table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            @if(count($result['data']) > 0)
                                                @foreach(array_keys((array)$result['data'][0]) as $column)
                                                    <th>{{ $column }}</th>
                                                @endforeach
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($result['data'] as $row)
                                            <tr>
                                                @foreach((array)$row as $value)
                                                    <td>
                                                        @if(is_null($value))
                                                            <span class="text-muted font-italic">NULL</span>
                                                        @elseif(is_bool($value))
                                                            <span class="badge bg-{{ $value ? 'success' : 'secondary' }}">
                                                                {{ $value ? 'TRUE' : 'FALSE' }}
                                                            </span>
                                                        @elseif(strlen($value) > 50)
                                                            <span title="{{ $value }}">{{ substr($value, 0, 50) }}...</span>
                                                        @else
                                                            {{ $value }}
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Query executed successfully but returned no results.
                                <br><small>Execution time: {{ $result['execution_time'] }}s</small>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Error:</strong> {{ $result['message'] }}
                        </div>
                    @endif

                    @if(session('executed_sql'))
                        <div class="mt-3">
                            <h6>Executed SQL:</h6>
                            <div class="sql-display">
                                <pre class="mb-0"><code class="language-sql">{{ session('executed_sql') }}</code></pre>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <!-- Set Operations Reference -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-book me-2"></i>Set Operations Reference</h6>
            </div>
            <div class="card-body">
                <h6>Set Operations:</h6>
                <ul class="list-unstyled small mb-3">
                    <li><strong>UNION:</strong> Combines results from multiple queries, removing duplicates</li>
                    <li><strong>UNION ALL:</strong> Combines results from multiple queries, keeping duplicates</li>
                    <li><strong>INTERSECT:</strong> Returns only rows that appear in both queries</li>
                    <li><strong>EXCEPT/MINUS:</strong> Returns rows from first query that don't appear in second query</li>
                </ul>

                <h6 class="mt-3">Requirements:</h6>
                <ul class="list-unstyled small mb-3">
                    <li>All SELECT statements must have the same number of columns</li>
                    <li>Corresponding columns must have compatible data types</li>
                    <li>Column names are taken from the first query</li>
                </ul>

                <h6 class="mt-3">Basic Syntax:</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">SELECT column1, column2 FROM table1
WHERE condition1
UNION|UNION ALL|INTERSECT|EXCEPT
SELECT column1, column2 FROM table2
WHERE condition2;</code></pre>
                </div>

                <h6 class="mt-3">Examples:</h6>
                <div class="sql-display small">
                    <pre class="mb-0"><code class="language-sql">-- Combine active users from two tables
SELECT id, name FROM customers WHERE active = 1
UNION
SELECT id, name FROM employees WHERE status = 'active';

-- Find customers who are also employees
SELECT customer_id FROM orders
INTERSECT
SELECT employee_id FROM staff;

-- Find all users except administrators
SELECT user_id FROM users
EXCEPT
SELECT admin_id FROM administrators;</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus on SQL editor
    document.getElementById('sql_editor').focus();
});

function buildSetOperation() {
    const firstTable = document.getElementById('first_table').value;
    const secondTable = document.getElementById('second_table').value;
    const operation = document.getElementById('set_operation').value;
    const columns = document.getElementById('set_columns').value;
    const firstWhere = document.getElementById('first_where').value;
    const secondWhere = document.getElementById('second_where').value;

    if (!firstTable || !secondTable) {
        alert('Please select both tables.');
        return;
    }

    const selectColumns = columns || '*';
    let sql = `SELECT ${selectColumns} FROM ${firstTable}`;

    if (firstWhere) {
        sql += `\nWHERE ${firstWhere}`;
    }

    sql += `\n${operation}\nSELECT ${selectColumns} FROM ${secondTable}`;

    if (secondWhere) {
        sql += `\nWHERE ${secondWhere}`;
    }

    sql += ';';

    document.getElementById('sql_editor').value = sql;

    if (typeof Prism !== 'undefined') {
        Prism.highlightAll();
    }
}

function insertTemplate(template) {
    const editor = document.getElementById('sql_editor');
    const cursorPos = editor.selectionStart;
    const textBefore = editor.value.substring(0, cursorPos);
    const textAfter = editor.value.substring(editor.selectionEnd);

    editor.value = textBefore + template + textAfter;
    editor.focus();
    editor.setSelectionRange(cursorPos + template.length, cursorPos + template.length);
}

function formatSQL() {
    const editor = document.getElementById('sql_editor');
    let sql = editor.value;

    // Basic SQL formatting
    sql = sql.replace(/\s+/g, ' ').trim();
    sql = sql.replace(/SELECT\s+/gi, 'SELECT\n    ');
    sql = sql.replace(/\s+FROM\s+/gi, '\nFROM ');
    sql = sql.replace(/\s+(UNION|UNION ALL|INTERSECT|EXCEPT)\s+/gi, '\n$1\n');
    sql = sql.replace(/\s+WHERE\s+/gi, '\nWHERE ');
    sql = sql.replace(/\s+ORDER\s+BY\s+/gi, '\nORDER BY ');
    sql = sql.replace(/\s+GROUP\s+BY\s+/gi, '\nGROUP BY ');
    sql = sql.replace(/\s+HAVING\s+/gi, '\nHAVING ');
    sql = sql.replace(/\s+LIMIT\s+/gi, '\nLIMIT ');
    sql = sql.replace(/,\s*/g, ',\n    ');

    editor.value = sql;
}

function clearEditor() {
    if (confirm('Are you sure you want to clear the SQL editor?')) {
        document.getElementById('sql_editor').value = '';
        document.getElementById('sql_editor').focus();
    }
}

function loadExample() {
    const examples = [
        `SELECT id, name FROM users WHERE status = 'active'
UNION
SELECT id, name FROM admins WHERE active = 1;`,
        `SELECT customer_id FROM orders
INTERSECT
SELECT user_id FROM premium_users;`,
        `SELECT user_id FROM all_users
EXCEPT
SELECT admin_id FROM administrators;`,
        `SELECT id, email FROM customers WHERE created_at > '2024-01-01'
UNION ALL
SELECT id, email FROM leads WHERE converted = 0;`,
        `SELECT product_id FROM inventory WHERE quantity > 0
INTERSECT
SELECT product_id FROM orders WHERE status = 'pending';`
    ];

    const randomExample = examples[Math.floor(Math.random() * examples.length)];
    document.getElementById('sql_editor').value = randomExample;
}

function exportResult(format) {
    alert(`Export to ${format.toUpperCase()} functionality will be implemented`);
}

// Form submission
document.getElementById('sqlQueryForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const sql = document.getElementById('sql_editor').value.trim();
    if (!sql) {
        alert('Please enter a SQL query.');
        return;
    }

    // Show loading
    document.getElementById('resultCard').style.display = 'block';
    document.getElementById('queryResult').innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Executing query...</span>
            </div>
            <p class="mt-2">Executing query...</p>
        </div>
    `;

    // Execute SQL via AJAX
    fetch('/admin/advanced/set-operations', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            sql: sql
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            let resultHtml = '';

            if (data.data && data.data.length > 0) {
                // Success with data
                resultHtml = `
                    <div class="alert alert-success mb-3">
                        <i class="fas fa-check-circle me-2"></i>
                        Query executed successfully.
                        <strong>${data.data.length} rows</strong> returned in ${data.execution_time}s
                    </div>
                    <div class="result-table">
                        <table class="table table-sm table-striped table-hover">
                            <thead class="table-dark">
                                <tr>`;

                // Generate column headers
                const columns = Object.keys(data.data[0]);
                columns.forEach(column => {
                    resultHtml += `<th>${column}</th>`;
                });

                resultHtml += `</tr></thead><tbody>`;

                // Generate rows
                data.data.forEach(row => {
                    resultHtml += '<tr>';
                    columns.forEach(column => {
                        const value = row[column];
                        let cellContent;

                        if (value === null) {
                            cellContent = '<span class="text-muted font-italic">NULL</span>';
                        } else if (typeof value === 'boolean') {
                            cellContent = `<span class="badge bg-${value ? 'success' : 'secondary'}">${value ? 'TRUE' : 'FALSE'}</span>`;
                        } else if (typeof value === 'string' && value.length > 50) {
                            cellContent = `<span title="${value}">${value.substring(0, 50)}...</span>`;
                        } else {
                            cellContent = value;
                        }

                        resultHtml += `<td>${cellContent}</td>`;
                    });
                    resultHtml += '</tr>';
                });

                resultHtml += '</tbody></table></div>';
            } else {
                // Success but no data
                resultHtml = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Query executed successfully but returned no results.
                        <br><small>Execution time: ${data.execution_time}s</small>
                    </div>
                `;
            }

            // Add executed SQL
            resultHtml += `
                <div class="mt-3">
                    <h6>Executed SQL:</h6>
                    <div class="sql-display">
                        <pre class="mb-0"><code class="language-sql">${sql}</code></pre>
                    </div>
                </div>
            `;

            document.getElementById('queryResult').innerHTML = resultHtml;
        } else {
            document.getElementById('queryResult').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Error:</strong> ${data.message}
                </div>
                <div class="mt-3">
                    <h6>Attempted SQL:</h6>
                    <div class="sql-display">
                        <pre class="mb-0"><code class="language-sql">${sql}</code></pre>
                    </div>
                </div>
            `;
        }

        // Re-highlight syntax
        if (typeof Prism !== 'undefined') {
            Prism.highlightAll();
        }
    })
    .catch(error => {
        document.getElementById('queryResult').innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Error:</strong> Failed to execute query. Please try again.
            </div>
        `;
    });
});
</script>
@endpush
