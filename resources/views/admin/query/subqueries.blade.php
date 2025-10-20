@extends('layouts.admin')

@section('title', 'Subqueries')
@section('subtitle', 'Use subqueries to nest SELECT statements within other SQL statements')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-sitemap me-2"></i>Subquery Builder</h5>
            </div>
            <div class="card-body">
                <!-- Subquery Builder -->
                <div class="mb-4">
                    <h6 class="mb-3"><i class="fas fa-magic me-2"></i>Subquery Builder</h6>
                    <form id="subqueryBuilderForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Main Query Table</label>
                                <select class="form-select" id="main_table" required>
                                    <option value="">Choose table...</option>
                                    @foreach($tables as $table)
                                        <option value="{{ $table['name'] }}">{{ $table['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Subquery Type</label>
                                <select class="form-select" id="subquery_type" required>
                                    <option value="IN">IN (subquery)</option>
                                    <option value="EXISTS">EXISTS (subquery)</option>
                                    <option value="comparison">Comparison (=, >, <)</option>
                                    <option value="FROM">FROM (derived table)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Main Query Column</label>
                                <input type="text" class="form-control" id="main_column" placeholder="id, name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Subquery Table</label>
                                <select class="form-select" id="sub_table" required>
                                    <option value="">Choose table...</option>
                                    @foreach($tables as $table)
                                        <option value="{{ $table['name'] }}">{{ $table['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Subquery Column</label>
                                <input type="text" class="form-control" id="sub_column" placeholder="user_id, category_id" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Comparison Operator</label>
                                <select class="form-select" id="comparison_op">
                                    <option value="=">=</option>
                                    <option value=">">></option>
                                    <option value="<"><</option>
                                    <option value=">=">>=</option>
                                    <option value="<="><=</option>
                                    <option value="!=">!=</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Subquery WHERE (optional)</label>
                                <input type="text" class="form-control" id="sub_where" placeholder="status = 'active'">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-primary w-100" onclick="buildSubquery()">
                                    <i class="fas fa-wrench me-2"></i>Build Subquery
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
                                placeholder="SELECT name, email
FROM users
WHERE id IN (
    SELECT user_id
    FROM orders
    WHERE total > 100
);"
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
                        <h6 class="mb-2"><i class="fas fa-bolt me-2"></i>Quick Subquery Templates</h6>
                        <div class="d-flex flex-wrap gap-1">
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('IN (')">IN (</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('EXISTS (')">EXISTS (</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('SELECT')">SELECT</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('FROM (')">FROM (</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('WHERE ')">WHERE</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate(') AS ')">) AS</button>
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

        <!-- Subqueries Reference -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-book me-2"></i>Subqueries Reference</h6>
            </div>
            <div class="card-body">
                <h6>Types of Subqueries:</h6>
                <ul class="list-unstyled small mb-3">
                    <li><strong>IN Subquery:</strong> Check if value exists in result set</li>
                    <li><strong>EXISTS Subquery:</strong> Check if subquery returns any rows</li>
                    <li><strong>Comparison Subquery:</strong> Compare with single value</li>
                    <li><strong>FROM Subquery:</strong> Use as derived table</li>
                </ul>

                <h6 class="mt-3">IN Subquery:</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">SELECT name FROM users
WHERE id IN (
    SELECT user_id FROM orders
    WHERE total > 100
);</code></pre>
                </div>

                <h6 class="mt-3">EXISTS Subquery:</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">SELECT name FROM users u
WHERE EXISTS (
    SELECT 1 FROM orders o
    WHERE o.user_id = u.id
    AND o.total > 100
);</code></pre>
                </div>

                <h6 class="mt-3">FROM Subquery (Derived Table):</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">SELECT avg_orders.customer_name, avg_orders.avg_total
FROM (
    SELECT user_id, AVG(total) as avg_total
    FROM orders
    GROUP BY user_id
) AS avg_orders
INNER JOIN users ON users.id = avg_orders.user_id;</code></pre>
                </div>

                <h6 class="mt-3">Performance Tips:</h6>
                <ul class="list-unstyled small">
                    <li>Use EXISTS instead of IN for better performance with large datasets</li>
                    <li>Consider JOINs as alternatives to correlated subqueries</li>
                    <li>Use derived tables when you need to aggregate before joining</li>
                    <li>Ensure subqueries return appropriate data types</li>
                </ul>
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

    // Handle subquery type change
    document.getElementById('subquery_type').addEventListener('change', function() {
        const type = this.value;
        const comparisonOp = document.getElementById('comparison_op').parentElement;

        if (type === 'comparison') {
            comparisonOp.style.display = 'block';
        } else {
            comparisonOp.style.display = 'none';
        }
    });
});

function buildSubquery() {
    const mainTable = document.getElementById('main_table').value;
    const subqueryType = document.getElementById('subquery_type').value;
    const mainColumn = document.getElementById('main_column').value;
    const subTable = document.getElementById('sub_table').value;
    const subColumn = document.getElementById('sub_column').value;
    const comparisonOp = document.getElementById('comparison_op').value;
    const subWhere = document.getElementById('sub_where').value;

    if (!mainTable || !subTable || !mainColumn || !subColumn) {
        alert('Please fill in all required fields.');
        return;
    }

    let sql = `SELECT ${mainColumn}\nFROM ${mainTable}\nWHERE `;

    if (subqueryType === 'IN') {
        sql += `${mainColumn} IN (\n    SELECT ${subColumn}\n    FROM ${subTable}`;
    } else if (subqueryType === 'EXISTS') {
        sql += `EXISTS (\n    SELECT 1\n    FROM ${subTable}\n    WHERE ${subTable}.${subColumn} = ${mainTable}.${mainColumn}`;
    } else if (subqueryType === 'comparison') {
        sql += `${mainColumn} ${comparisonOp} (\n    SELECT ${subColumn}\n    FROM ${subTable}`;
    } else if (subqueryType === 'FROM') {
        sql = `SELECT *\nFROM (\n    SELECT ${subColumn}\n    FROM ${subTable}`;
        if (subWhere) {
            sql += `\n    WHERE ${subWhere}`;
        }
        sql += `\n) AS subquery\nINNER JOIN ${mainTable} ON ${mainTable}.${mainColumn} = subquery.${subColumn};`;
        document.getElementById('sql_editor').value = sql;
        if (typeof Prism !== 'undefined') {
            Prism.highlightAll();
        }
        return;
    }

    if (subWhere && subqueryType !== 'EXISTS') {
        sql += `\n    WHERE ${subWhere}`;
    } else if (subWhere && subqueryType === 'EXISTS') {
        sql += `\n    AND ${subWhere}`;
    }

    sql += `\n);`;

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
    sql = sql.replace(/\s+IN\s+\(/gi, '\nIN (\n    ');
    sql = sql.replace(/\s+EXISTS\s+\(/gi, '\nEXISTS (\n    ');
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
        `SELECT name, email
FROM users
WHERE id IN (
    SELECT user_id
    FROM orders
    WHERE total > 100
);`,
        `SELECT name
FROM users u
WHERE EXISTS (
    SELECT 1
    FROM orders o
    WHERE o.user_id = u.id
    AND o.created_at > '2024-01-01'
);`,
        `SELECT name
FROM users
WHERE id = (
    SELECT user_id
    FROM orders
    ORDER BY total DESC
    LIMIT 1
);`,
        `SELECT u.name, sub.avg_order
FROM users u
INNER JOIN (
    SELECT user_id, AVG(total) as avg_order
    FROM orders
    GROUP BY user_id
) sub ON u.id = sub.user_id
WHERE sub.avg_order > 50;`,
        `SELECT product_name
FROM products
WHERE category_id IN (
    SELECT id
    FROM categories
    WHERE parent_id IS NULL
);`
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
    fetch('/admin/query/subqueries', {
        method='POST',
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
