@extends('layouts.admin')

@section('title', 'JOIN Queries')
@section('subtitle', 'Combine data from multiple tables using JOIN operations')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-link me-2"></i>JOIN Query Builder</h5>
            </div>
            <div class="card-body">
                <!-- JOIN Builder -->
                <div class="mb-4">
                    <h6 class="mb-3"><i class="fas fa-magic me-2"></i>JOIN Builder</h6>
                    <form id="joinBuilderForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Left Table</label>
                                <select class="form-select" id="left_table" required>
                                    <option value="">Choose table...</option>
                                    @foreach($tables as $table)
                                        <option value="{{ $table['name'] }}">{{ $table['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Right Table</label>
                                <select class="form-select" id="right_table" required>
                                    <option value="">Choose table...</option>
                                    @foreach($tables as $table)
                                        <option value="{{ $table['name'] }}">{{ $table['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">JOIN Type</label>
                                <select class="form-select" id="join_type" required>
                                    <option value="INNER JOIN">INNER JOIN</option>
                                    <option value="LEFT JOIN">LEFT JOIN</option>
                                    <option value="RIGHT JOIN">RIGHT JOIN</option>
                                    <option value="FULL OUTER JOIN">FULL OUTER JOIN</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ON Condition</label>
                                <input type="text" class="form-control" id="join_condition" placeholder="table1.id = table2.id" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Columns (optional)</label>
                                <input type="text" class="form-control" id="join_columns" placeholder="table1.*, table2.name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">WHERE Condition (optional)</label>
                                <input type="text" class="form-control" id="join_where" placeholder="table1.status = 'active'">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ORDER BY (optional)</label>
                                <input type="text" class="form-control" id="join_order" placeholder="table1.created_at DESC">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-primary w-100" onclick="buildJoinQuery()">
                                    <i class="fas fa-wrench me-2"></i>Build JOIN Query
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
                            <textarea class="form-control" name="sql" id="sql_editor" rows="10"
                                placeholder="SELECT t1.*, t2.name
FROM table1 t1
INNER JOIN table2 t2 ON t1.id = t2.table1_id
WHERE t1.status = 'active';"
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
                        <h6 class="mb-2"><i class="fas fa-bolt me-2"></i>Quick JOIN Templates</h6>
                        <div class="d-flex flex-wrap gap-1">
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('INNER JOIN')">INNER JOIN</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('LEFT JOIN')">LEFT JOIN</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('RIGHT JOIN')">RIGHT JOIN</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('ON ')">ON</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('AS ')">AS</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('WHERE ')">WHERE</button>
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

        <!-- JOIN Reference -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-book me-2"></i>JOIN Operations Reference</h6>
            </div>
            <div class="card-body">
                <h6>JOIN Types:</h6>
                <ul class="list-unstyled small mb-3">
                    <li><strong>INNER JOIN:</strong> Returns records with matching values in both tables</li>
                    <li><strong>LEFT JOIN:</strong> Returns all records from left table and matching records from right table</li>
                    <li><strong>RIGHT JOIN:</strong> Returns all records from right table and matching records from left table</li>
                    <li><strong>FULL OUTER JOIN:</strong> Returns all records when there is a match in either table</li>
                </ul>

                <h6 class="mt-3">Basic Syntax:</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">SELECT columns
FROM table1 t1
JOIN_TYPE table2 t2 ON t1.column = t2.column
WHERE conditions
ORDER BY columns;</code></pre>
                </div>

                <h6 class="mt-3">Examples:</h6>
                <div class="sql-display small">
                    <pre class="mb-0"><code class="language-sql">-- Inner join users and orders
SELECT u.name, o.total
FROM users u
INNER JOIN orders o ON u.id = o.user_id;

-- Left join with all users
SELECT u.name, COUNT(o.id) as order_count
FROM users u
LEFT JOIN orders o ON u.id = o.user_id
GROUP BY u.id, u.name;

-- Multiple joins
SELECT u.name, p.title, c.content
FROM users u
INNER JOIN posts p ON u.id = p.user_id
INNER JOIN comments c ON p.id = c.post_id;</code></pre>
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

function buildJoinQuery() {
    const leftTable = document.getElementById('left_table').value;
    const rightTable = document.getElementById('right_table').value;
    const joinType = document.getElementById('join_type').value;
    const condition = document.getElementById('join_condition').value;
    const columns = document.getElementById('join_columns').value;
    const where = document.getElementById('join_where').value;
    const order = document.getElementById('join_order').value;

    if (!leftTable || !rightTable || !condition) {
        alert('Please fill in all required fields: Left Table, Right Table, and ON Condition.');
        return;
    }

    const selectColumns = columns || `${leftTable}.*, ${rightTable}.*`;
    let sql = `SELECT ${selectColumns}\nFROM ${leftTable}\n${joinType} ${rightTable} ON ${condition}`;

    if (where) {
        sql += `\nWHERE ${where}`;
    }

    if (order) {
        sql += `\nORDER BY ${order}`;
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
    sql = sql.replace(/\s+(INNER|LEFT|RIGHT|FULL OUTER)\s+JOIN\s+/gi, '\n$1 JOIN ');
    sql = sql.replace(/\s+ON\s+/gi, '\nON ');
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
        `SELECT u.name, o.total, o.created_at
FROM users u
INNER JOIN orders o ON u.id = o.user_id
WHERE o.total > 100
ORDER BY o.created_at DESC;`,
        `SELECT p.title, u.name as author, c.content
FROM posts p
INNER JOIN users u ON p.user_id = u.id
LEFT JOIN comments c ON p.id = c.post_id;`,
        `SELECT c.name as category, COUNT(p.id) as post_count
FROM categories c
LEFT JOIN posts p ON c.id = p.category_id
GROUP BY c.id, c.name
ORDER BY post_count DESC;`,
        `SELECT u.name, p.title
FROM users u
FULL OUTER JOIN posts p ON u.id = p.user_id;`,
        `SELECT e.name, d.name as department
FROM employees e
RIGHT JOIN departments d ON e.department_id = d.id;`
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
    fetch('/admin/query/joins', {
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
