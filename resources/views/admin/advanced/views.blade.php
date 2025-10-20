@extends('layouts.admin')

@section('title', 'Database Views')
@section('subtitle', 'Create and manage database views')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-eye me-2"></i>View Operations</h5>
            </div>
            <div class="card-body">
                <!-- View Builder -->
                <div class="mb-4">
                    <h6 class="mb-3"><i class="fas fa-magic me-2"></i>View Builder</h6>
                    <form id="viewBuilderForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">View Name</label>
                                <input type="text" class="form-control" id="view_name" placeholder="my_view" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Operation</label>
                                <select class="form-select" id="view_operation" required>
                                    <option value="CREATE">CREATE VIEW</option>
                                    <option value="DROP">DROP VIEW</option>
                                    <option value="SELECT">SELECT FROM VIEW</option>
                                </select>
                            </div>
                            <div class="col-12" id="create_view_fields" style="display: block;">
                                <label class="form-label">SELECT Statement</label>
                                <textarea class="form-control" id="view_select" rows="4"
                                    placeholder="SELECT column1, column2 FROM table_name WHERE condition;"></textarea>
                            </div>
                            <div class="col-12" id="select_view_fields" style="display: none;">
                                <label class="form-label">Additional WHERE (optional)</label>
                                <input type="text" class="form-control" id="view_where" placeholder="column = 'value'">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-primary w-100" onclick="buildViewQuery()">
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
                                placeholder="CREATE VIEW active_users AS
SELECT id, name, email
FROM users
WHERE status = 'active';

-- or --

SELECT * FROM active_users WHERE created_at > '2024-01-01';"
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
                        <h6 class="mb-2"><i class="fas fa-bolt me-2"></i>Quick Templates</h6>
                        <div class="d-flex flex-wrap gap-1">
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('CREATE VIEW ')">CREATE VIEW</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('DROP VIEW ')">DROP VIEW</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('AS SELECT')">AS SELECT</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('FROM ')">FROM</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('WHERE ')">WHERE</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('SELECT * FROM')">SELECT *</button>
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

        <!-- Views Reference -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-book me-2"></i>Database Views Reference</h6>
            </div>
            <div class="card-body">
                <h6>What are Views?</h6>
                <p class="small mb-3">Views are virtual tables based on the result-set of an SQL statement. They contain rows and columns, just like a real table, but don't store data physically.</p>

                <h6 class="mt-3">Creating Views:</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">CREATE VIEW view_name AS
SELECT column1, column2, ...
FROM table_name
WHERE condition;</code></pre>
                </div>

                <h6 class="mt-3">Using Views:</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">SELECT * FROM view_name;
SELECT * FROM view_name WHERE column = 'value';</code></pre>
                </div>

                <h6 class="mt-3">Dropping Views:</h6>
                <div class="sql-display small">
                    <pre class="mb-0"><code class="language-sql">DROP VIEW view_name;</code></pre>
                </div>

                <h6 class="mt-3">Benefits:</h6>
                <ul class="list-unstyled small">
                    <li><strong>Security:</strong> Hide sensitive data</li>
                    <li><strong>Simplicity:</strong> Simplify complex queries</li>
                    <li><strong>Performance:</strong> Pre-optimized queries</li>
                    <li><strong>Consistency:</strong> Single source of truth</li>
                </ul>

                <h6 class="mt-3">Examples:</h6>
                <div class="sql-display small">
                    <pre class="mb-0"><code class="language-sql">-- Create a view for active users
CREATE VIEW active_users AS
SELECT id, name, email, created_at
FROM users
WHERE status = 'active';

-- Use the view
SELECT * FROM active_users
WHERE created_at > '2024-01-01';</code></pre>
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

    // Handle operation change
    document.getElementById('view_operation').addEventListener('change', function() {
        const operation = this.value;
        const createFields = document.getElementById('create_view_fields');
        const selectFields = document.getElementById('select_view_fields');

        if (operation === 'CREATE') {
            createFields.style.display = 'block';
            selectFields.style.display = 'none';
        } else if (operation === 'SELECT') {
            createFields.style.display = 'none';
            selectFields.style.display = 'block';
        } else {
            createFields.style.display = 'none';
            selectFields.style.display = 'none';
        }
    });
});

function buildViewQuery() {
    const viewName = document.getElementById('view_name').value.trim();
    const operation = document.getElementById('view_operation').value;
    const selectStmt = document.getElementById('view_select').value.trim();
    const whereClause = document.getElementById('view_where').value.trim();

    if (!viewName) {
        alert('Please enter a view name.');
        return;
    }

    let sql = '';

    if (operation === 'CREATE') {
        if (!selectStmt) {
            alert('Please enter a SELECT statement for the view.');
            return;
        }
        sql = `CREATE VIEW ${viewName} AS\n${selectStmt};`;
    } else if (operation === 'DROP') {
        sql = `DROP VIEW ${viewName};`;
    } else if (operation === 'SELECT') {
        sql = `SELECT * FROM ${viewName}`;
        if (whereClause) {
            sql += `\nWHERE ${whereClause}`;
        }
        sql += ';';
    }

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
    sql = sql.replace(/CREATE\s+VIEW\s+/gi, 'CREATE VIEW ');
    sql = sql.replace(/\s+AS\s+/gi, '\nAS\n');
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
        `CREATE VIEW active_users AS
SELECT id, name, email, created_at
FROM users
WHERE status = 'active';`,
        `CREATE VIEW user_post_counts AS
SELECT u.id, u.name, COUNT(p.id) as post_count
FROM users u
LEFT JOIN posts p ON u.id = p.user_id
GROUP BY u.id, u.name;`,
        `DROP VIEW active_users;`,
        `SELECT * FROM active_users
WHERE created_at > '2024-01-01'
ORDER BY created_at DESC;`,
        `CREATE VIEW recent_orders AS
SELECT o.id, o.total, o.created_at, u.name as customer_name
FROM orders o
INNER JOIN users u ON o.user_id = u.id
WHERE o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY);`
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
    fetch('/admin/advanced/views', {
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