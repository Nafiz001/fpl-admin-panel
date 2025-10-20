@extends('layouts.admin')

@section('title', 'SELECT Queries')
@section('subtitle', 'Query and retrieve data from your database tables')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-search me-2"></i>Query Builder</h5>
            </div>
            <div class="card-body">
                <!-- Quick Query Builder -->
                <div class="mb-4">
                    <h6 class="mb-3"><i class="fas fa-magic me-2"></i>Quick Builder</h6>
                    <form id="quickQueryForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Table</label>
                                <select class="form-select" id="quick_table">
                                    <option value="">Choose table...</option>
                                    @foreach($tables as $table)
                                        <option value="{{ $table['name'] }}" {{ $preselectedTable == $table['name'] ? 'selected' : '' }}>
                                            {{ $table['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Columns</label>
                                <input type="text" class="form-control" id="quick_columns" placeholder="* or column1, column2" value="*">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">WHERE Condition (optional)</label>
                                <input type="text" class="form-control" id="quick_where" placeholder="id > 10">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ORDER BY (optional)</label>
                                <input type="text" class="form-control" id="quick_order" placeholder="id DESC">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">LIMIT (optional)</label>
                                <input type="number" class="form-control" id="quick_limit" placeholder="100" min="1" max="10000">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-primary w-100" onclick="buildQuickQuery()">
                                    <i class="fas fa-wrench me-2"></i>Build Query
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
                                placeholder="SELECT * FROM table_name WHERE condition;"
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
                        <h6 class="mb-2"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
                        <div class="d-flex flex-wrap gap-1">
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('SELECT * FROM ')">SELECT *</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('COUNT(*)')">COUNT</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('WHERE ')">WHERE</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('ORDER BY ')">ORDER BY</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('LIMIT ')">LIMIT</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('GROUP BY ')">GROUP BY</button>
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

        <!-- SQL Reference -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-book me-2"></i>SELECT Statement Reference</h6>
            </div>
            <div class="card-body">
                <h6>Basic Syntax:</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">SELECT column1, column2, ...
FROM table_name
WHERE condition
ORDER BY column ASC|DESC
LIMIT number;</code></pre>
                </div>

                <h6 class="mt-3">Common Functions:</h6>
                <ul class="list-unstyled small">
                    <li><strong>COUNT(*):</strong> Count all rows</li>
                    <li><strong>SUM(column):</strong> Sum of values</li>
                    <li><strong>AVG(column):</strong> Average value</li>
                    <li><strong>MAX(column):</strong> Maximum value</li>
                    <li><strong>MIN(column):</strong> Minimum value</li>
                    <li><strong>DISTINCT:</strong> Unique values only</li>
                </ul>

                <h6 class="mt-3">WHERE Operators:</h6>
                <ul class="list-unstyled small">
                    <li><strong>=, !=, <, >, <=, >=:</strong> Comparison</li>
                    <li><strong>LIKE:</strong> Pattern matching ('%text%')</li>
                    <li><strong>IN:</strong> Value in list (IN (1,2,3))</li>
                    <li><strong>BETWEEN:</strong> Range (BETWEEN 1 AND 10)</li>
                    <li><strong>IS NULL / IS NOT NULL:</strong> Null checks</li>
                </ul>

                <h6 class="mt-3">Examples:</h6>
                <div class="sql-display small">
                    <pre class="mb-0"><code class="language-sql">-- Basic select
SELECT * FROM users LIMIT 10;

-- With conditions
SELECT name, email FROM users
WHERE created_at > '2024-01-01';

-- With functions
SELECT COUNT(*) as total_users FROM users;

-- With grouping
SELECT status, COUNT(*) as count
FROM orders GROUP BY status;</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus on SQL editor if no preselected table
    @if(!$preselectedTable)
        document.getElementById('sql_editor').focus();
    @else
        // Auto-build query for preselected table
        buildQuickQuery();
    @endif
});

function buildQuickQuery() {
    const table = document.getElementById('quick_table').value;
    const columns = document.getElementById('quick_columns').value || '*';
    const where = document.getElementById('quick_where').value;
    const order = document.getElementById('quick_order').value;
    const limit = document.getElementById('quick_limit').value;

    if (!table) {
        alert('Please select a table first.');
        return;
    }

    let sql = `SELECT ${columns}\nFROM ${table}`;

    if (where) {
        sql += `\nWHERE ${where}`;
    }

    if (order) {
        sql += `\nORDER BY ${order}`;
    }

    if (limit) {
        sql += `\nLIMIT ${limit}`;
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
        'SELECT * FROM users LIMIT 10;',
        'SELECT COUNT(*) as total_users FROM users;',
        'SELECT name, email FROM users WHERE created_at > "2024-01-01";',
        'SELECT status, COUNT(*) as count FROM orders GROUP BY status ORDER BY count DESC;',
        'SELECT AVG(price) as avg_price, MAX(price) as max_price FROM products;'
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
    fetch('/admin/execute-sql', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            sql: sql,
            operation_type: 'SELECT'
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
