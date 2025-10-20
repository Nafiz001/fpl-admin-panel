@extends('layouts.admin')

@section('title', 'Aggregate Functions')
@section('subtitle', 'Use aggregate functions to perform calculations on groups of data')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Aggregate Functions Builder</h5>
            </div>
            <div class="card-body">
                <!-- Aggregate Builder -->
                <div class="mb-4">
                    <h6 class="mb-3"><i class="fas fa-magic me-2"></i>Aggregate Builder</h6>
                    <form id="aggregateBuilderForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Table</label>
                                <select class="form-select" id="agg_table" required>
                                    <option value="">Choose table...</option>
                                    @foreach($tables as $table)
                                        <option value="{{ $table['name'] }}">{{ $table['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Aggregate Function</label>
                                <select class="form-select" id="agg_function" required>
                                    <option value="COUNT">COUNT</option>
                                    <option value="SUM">SUM</option>
                                    <option value="AVG">AVG</option>
                                    <option value="MIN">MIN</option>
                                    <option value="MAX">MAX</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Column</label>
                                <input type="text" class="form-control" id="agg_column" placeholder="column_name or * for COUNT" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">GROUP BY (optional)</label>
                                <input type="text" class="form-control" id="agg_group" placeholder="category, status">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">WHERE Condition (optional)</label>
                                <input type="text" class="form-control" id="agg_where" placeholder="status = 'active'">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">HAVING Condition (optional)</label>
                                <input type="text" class="form-control" id="agg_having" placeholder="COUNT(*) > 10">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-primary w-100" onclick="buildAggregateQuery()">
                                    <i class="fas fa-wrench me-2"></i>Build Aggregate Query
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
                            <textarea class="form-control" name="sql" id="sql_editor" rows="8"
                                placeholder="SELECT COUNT(*) as total_users,
       AVG(age) as avg_age,
       MAX(salary) as max_salary
FROM users
WHERE status = 'active'
GROUP BY department
HAVING COUNT(*) > 5;"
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
                        <h6 class="mb-2"><i class="fas fa-bolt me-2"></i>Quick Functions</h6>
                        <div class="d-flex flex-wrap gap-1">
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('COUNT(*)')">COUNT(*)</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('SUM(')">SUM(</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('AVG(')">AVG(</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('MIN(')">MIN(</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('MAX(')">MAX(</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('GROUP BY ')">GROUP BY</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('HAVING ')">HAVING</button>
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

        <!-- Aggregate Functions Reference -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-book me-2"></i>Aggregate Functions Reference</h6>
            </div>
            <div class="card-body">
                <h6>Aggregate Functions:</h6>
                <ul class="list-unstyled small mb-3">
                    <li><strong>COUNT(*):</strong> Count all rows (including NULLs)</li>
                    <li><strong>COUNT(column):</strong> Count non-NULL values in column</li>
                    <li><strong>SUM(column):</strong> Sum of numeric values</li>
                    <li><strong>AVG(column):</strong> Average of numeric values</li>
                    <li><strong>MIN(column):</strong> Minimum value</li>
                    <li><strong>MAX(column):</strong> Maximum value</li>
                </ul>

                <h6 class="mt-3">GROUP BY Clause:</h6>
                <p class="small mb-2">Groups rows with the same values into summary rows.</p>

                <h6 class="mt-3">HAVING Clause:</h6>
                <p class="small mb-2">Filters groups based on aggregate function results (like WHERE for groups).</p>

                <h6 class="mt-3">Basic Syntax:</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">SELECT aggregate_function(column), ...
FROM table_name
WHERE condition
GROUP BY column
HAVING aggregate_condition
ORDER BY column;</code></pre>
                </div>

                <h6 class="mt-3">Examples:</h6>
                <div class="sql-display small">
                    <pre class="mb-0"><code class="language-sql">-- Count users by status
SELECT status, COUNT(*) as count
FROM users
GROUP BY status;

-- Average salary by department
SELECT department, AVG(salary) as avg_salary
FROM employees
GROUP BY department
HAVING AVG(salary) > 50000;

-- Multiple aggregates
SELECT department,
       COUNT(*) as employees,
       AVG(salary) as avg_salary,
       MAX(salary) as max_salary
FROM employees
GROUP BY department
ORDER BY avg_salary DESC;</code></pre>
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

function buildAggregateQuery() {
    const table = document.getElementById('agg_table').value;
    const func = document.getElementById('agg_function').value;
    const column = document.getElementById('agg_column').value;
    const group = document.getElementById('agg_group').value;
    const where = document.getElementById('agg_where').value;
    const having = document.getElementById('agg_having').value;

    if (!table || !column) {
        alert('Please fill in the table and column fields.');
        return;
    }

    let sql = `SELECT ${func}(${column})`;

    if (group) {
        sql += `, ${group}`;
    }

    sql += `\nFROM ${table}`;

    if (where) {
        sql += `\nWHERE ${where}`;
    }

    if (group) {
        sql += `\nGROUP BY ${group}`;
    }

    if (having) {
        sql += `\nHAVING ${having}`;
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
    sql = sql.replace(/\s+WHERE\s+/gi, '\nWHERE ');
    sql = sql.replace(/\s+GROUP\s+BY\s+/gi, '\nGROUP BY ');
    sql = sql.replace(/\s+HAVING\s+/gi, '\nHAVING ');
    sql = sql.replace(/\s+ORDER\s+BY\s+/gi, '\nORDER BY ');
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
        `SELECT COUNT(*) as total_users FROM users;`,
        `SELECT status, COUNT(*) as count
FROM users
GROUP BY status
ORDER BY count DESC;`,
        `SELECT department, AVG(salary) as avg_salary, MAX(salary) as max_salary
FROM employees
GROUP BY department
HAVING AVG(salary) > 50000;`,
        `SELECT DATE(created_at) as date, COUNT(*) as registrations
FROM users
WHERE created_at >= '2024-01-01'
GROUP BY DATE(created_at)
ORDER BY date;`,
        `SELECT category, COUNT(*) as products, AVG(price) as avg_price
FROM products
WHERE active = 1
GROUP BY category
HAVING COUNT(*) > 10
ORDER BY avg_price DESC;`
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
    fetch('/admin/query/aggregates', {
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
