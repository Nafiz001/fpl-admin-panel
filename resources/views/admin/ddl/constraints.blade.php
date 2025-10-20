@extends('layouts.admin')

@section('title', 'Table Constraints')
@section('subtitle', 'Manage primary keys, foreign keys, unique constraints, and check constraints')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-key me-2"></i>Constraint Operations</h5>
            </div>
            <div class="card-body">
                <!-- Constraint Builder -->
                <div class="mb-4">
                    <h6 class="mb-3"><i class="fas fa-magic me-2"></i>Constraint Builder</h6>
                    <form id="constraintBuilderForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Table</label>
                                <select class="form-select" id="constraint_table" required>
                                    <option value="">Choose table...</option>
                                    @foreach($tables as $table)
                                        <option value="{{ $table['name'] }}">{{ $table['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Operation</label>
                                <select class="form-select" id="constraint_operation" required>
                                    <option value="ADD PRIMARY KEY">ADD PRIMARY KEY</option>
                                    <option value="ADD FOREIGN KEY">ADD FOREIGN KEY</option>
                                    <option value="ADD UNIQUE">ADD UNIQUE</option>
                                    <option value="ADD CHECK">ADD CHECK</option>
                                    <option value="DROP CONSTRAINT">DROP CONSTRAINT</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Constraint Name</label>
                                <input type="text" class="form-control" id="constraint_name" placeholder="constraint_name" required>
                            </div>
                            <div class="col-md-6" id="column_field">
                                <label class="form-label">Column(s)</label>
                                <input type="text" class="form-control" id="constraint_columns" placeholder="column1, column2">
                            </div>
                            <div class="col-md-6" id="ref_table_field" style="display: none;">
                                <label class="form-label">Referenced Table</label>
                                <select class="form-select" id="ref_table">
                                    <option value="">Choose table...</option>
                                    @foreach($tables as $table)
                                        <option value="{{ $table['name'] }}">{{ $table['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6" id="ref_column_field" style="display: none;">
                                <label class="form-label">Referenced Column</label>
                                <input type="text" class="form-control" id="ref_column" placeholder="id">
                            </div>
                            <div class="col-12" id="check_condition_field" style="display: none;">
                                <label class="form-label">Check Condition</label>
                                <input type="text" class="form-control" id="check_condition" placeholder="age >= 18">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-primary w-100" onclick="buildConstraintQuery()">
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
                                placeholder="ALTER TABLE users
ADD CONSTRAINT pk_users PRIMARY KEY (id);

ALTER TABLE orders
ADD CONSTRAINT fk_orders_users
FOREIGN KEY (user_id) REFERENCES users(id);"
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
                        <h6 class="mb-2"><i class="fas fa-bolt me-2"></i>Quick Constraint Templates</h6>
                        <div class="d-flex flex-wrap gap-1">
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('ADD CONSTRAINT ')">ADD CONSTRAINT</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('PRIMARY KEY (')">PRIMARY KEY</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('FOREIGN KEY (')">FOREIGN KEY</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('REFERENCES ')">REFERENCES</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('UNIQUE (')">UNIQUE</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('CHECK (')">CHECK</button>
                            <button class="btn btn-outline-primary btn-sm" onclick="insertTemplate('DROP CONSTRAINT ')">DROP CONSTRAINT</button>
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

        <!-- Constraints Reference -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-book me-2"></i>Database Constraints Reference</h6>
            </div>
            <div class="card-body">
                <h6>Constraint Types:</h6>
                <ul class="list-unstyled small mb-3">
                    <li><strong>PRIMARY KEY:</strong> Uniquely identifies each record</li>
                    <li><strong>FOREIGN KEY:</strong> Links to primary key in another table</li>
                    <li><strong>UNIQUE:</strong> Ensures all values in column are unique</li>
                    <li><strong>CHECK:</strong> Ensures values meet specific conditions</li>
                    <li><strong>NOT NULL:</strong> Prevents NULL values in column</li>
                </ul>

                <h6 class="mt-3">Adding Constraints:</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">-- Primary Key
ALTER TABLE table_name
ADD CONSTRAINT pk_name PRIMARY KEY (column);

-- Foreign Key
ALTER TABLE table_name
ADD CONSTRAINT fk_name FOREIGN KEY (column)
REFERENCES other_table(other_column);

-- Unique Constraint
ALTER TABLE table_name
ADD CONSTRAINT uk_name UNIQUE (column);

-- Check Constraint
ALTER TABLE table_name
ADD CONSTRAINT ck_name CHECK (condition);</code></pre>
                </div>

                <h6 class="mt-3">Dropping Constraints:</h6>
                <div class="sql-display small">
                    <pre class="mb-0"><code class="language-sql">ALTER TABLE table_name
DROP CONSTRAINT constraint_name;</code></pre>
                </div>

                <h6 class="mt-3">Examples:</h6>
                <div class="sql-display small">
                    <pre class="mb-0"><code class="language-sql">-- Add primary key
ALTER TABLE users ADD CONSTRAINT pk_users PRIMARY KEY (id);

-- Add foreign key
ALTER TABLE orders ADD CONSTRAINT fk_orders_users
FOREIGN KEY (user_id) REFERENCES users(id);

-- Add check constraint
ALTER TABLE products ADD CONSTRAINT ck_price_positive
CHECK (price > 0);

-- Drop constraint
ALTER TABLE users DROP CONSTRAINT pk_users;</code></pre>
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
    document.getElementById('constraint_operation').addEventListener('change', function() {
        const operation = this.value;
        const refTableField = document.getElementById('ref_table_field');
        const refColumnField = document.getElementById('ref_column_field');
        const checkConditionField = document.getElementById('check_condition_field');
        const columnField = document.getElementById('column_field');

        // Hide all optional fields first
        refTableField.style.display = 'none';
        refColumnField.style.display = 'none';
        checkConditionField.style.display = 'none';

        if (operation === 'ADD FOREIGN KEY') {
            refTableField.style.display = 'block';
            refColumnField.style.display = 'block';
        } else if (operation === 'ADD CHECK') {
            checkConditionField.style.display = 'block';
            columnField.style.display = 'none';
        } else if (operation !== 'DROP CONSTRAINT') {
            columnField.style.display = 'block';
        }
    });
});

function buildConstraintQuery() {
    const table = document.getElementById('constraint_table').value;
    const operation = document.getElementById('constraint_operation').value;
    const constraintName = document.getElementById('constraint_name').value;
    const columns = document.getElementById('constraint_columns').value;
    const refTable = document.getElementById('ref_table').value;
    const refColumn = document.getElementById('ref_column').value;
    const checkCondition = document.getElementById('check_condition').value;

    if (!table || !constraintName) {
        alert('Please fill in the table and constraint name fields.');
        return;
    }

    let sql = `ALTER TABLE ${table}\n`;

    if (operation === 'DROP CONSTRAINT') {
        sql += `DROP CONSTRAINT ${constraintName};`;
    } else if (operation === 'ADD PRIMARY KEY') {
        if (!columns) {
            alert('Please specify columns for the primary key.');
            return;
        }
        sql += `ADD CONSTRAINT ${constraintName} PRIMARY KEY (${columns});`;
    } else if (operation === 'ADD FOREIGN KEY') {
        if (!columns || !refTable || !refColumn) {
            alert('Please fill in all foreign key fields.');
            return;
        }
        sql += `ADD CONSTRAINT ${constraintName} FOREIGN KEY (${columns})\nREFERENCES ${refTable}(${refColumn});`;
    } else if (operation === 'ADD UNIQUE') {
        if (!columns) {
            alert('Please specify columns for the unique constraint.');
            return;
        }
        sql += `ADD CONSTRAINT ${constraintName} UNIQUE (${columns});`;
    } else if (operation === 'ADD CHECK') {
        if (!checkCondition) {
            alert('Please specify the check condition.');
            return;
        }
        sql += `ADD CONSTRAINT ${constraintName} CHECK (${checkCondition});`;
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
    sql = sql.replace(/ALTER\s+TABLE\s+/gi, 'ALTER TABLE ');
    sql = sql.replace(/\s+ADD\s+CONSTRAINT\s+/gi, '\nADD CONSTRAINT ');
    sql = sql.replace(/\s+DROP\s+CONSTRAINT\s+/gi, '\nDROP CONSTRAINT ');
    sql = sql.replace(/\s+PRIMARY\s+KEY\s+/gi, '\nPRIMARY KEY ');
    sql = sql.replace(/\s+FOREIGN\s+KEY\s+/gi, '\nFOREIGN KEY ');
    sql = sql.replace(/\s+REFERENCES\s+/gi, '\nREFERENCES ');
    sql = sql.replace(/\s+UNIQUE\s+/gi, '\nUNIQUE ');
    sql = sql.replace(/\s+CHECK\s+/gi, '\nCHECK ');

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
        `ALTER TABLE users
ADD CONSTRAINT pk_users PRIMARY KEY (id);`,
        `ALTER TABLE orders
ADD CONSTRAINT fk_orders_users
FOREIGN KEY (user_id) REFERENCES users(id);`,
        `ALTER TABLE products
ADD CONSTRAINT uk_products_sku UNIQUE (sku);`,
        `ALTER TABLE employees
ADD CONSTRAINT ck_salary_positive CHECK (salary > 0);`,
        `ALTER TABLE users
DROP CONSTRAINT pk_users;`,
        `ALTER TABLE orders
ADD CONSTRAINT ck_order_total CHECK (total >= 0)
ADD CONSTRAINT fk_orders_customers
FOREIGN KEY (customer_id) REFERENCES customers(id);`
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
    fetch('/admin/ddl/constraints', {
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
