@extends('layouts.admin')

@section('title', 'Create Table')
@section('subtitle', 'Data Definition Language (DDL) - CREATE TABLE')

@section('content')
<div class="row">
    <!-- Form Section -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Create New Table</h5>
            </div>
            <div class="card-body">
                <form id="createTableForm">
                    @csrf
                    <!-- Table Name -->
                    <div class="mb-3">
                        <label class="form-label">Table Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="table_name" id="table_name" required
                               placeholder="e.g., users, products, orders">
                        <small class="form-text text-muted">Table names should be lowercase and use underscores for spaces</small>
                    </div>

                    <!-- Columns Section -->
                    <div class="mb-3">
                        <label class="form-label">Table Columns</label>
                        <div id="columnsContainer">
                            <!-- Initial column row -->
                            <div class="row g-2 mb-2 column-row">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="columns[0][name]" placeholder="Column name" required>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="columns[0][type]" required>
                                        <option value="">Type</option>
                                        <option value="INT">INT</option>
                                        <option value="BIGINT">BIGINT</option>
                                        <option value="VARCHAR(255)">VARCHAR(255)</option>
                                        <option value="TEXT">TEXT</option>
                                        <option value="DECIMAL(10,2)">DECIMAL(10,2)</option>
                                        <option value="DATETIME">DATETIME</option>
                                        <option value="TIMESTAMP">TIMESTAMP</option>
                                        <option value="BOOLEAN">BOOLEAN</option>
                                        <option value="JSON">JSON</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="columns[0][nullable]" value="1">
                                        <label class="form-check-label">Nullable</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeColumn(this)" disabled>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addColumn()">
                            <i class="fas fa-plus me-1"></i>Add Column
                        </button>
                    </div>

                    <!-- Primary Key -->
                    <div class="mb-3">
                        <label class="form-label">Primary Key</label>
                        <select class="form-select" name="primary_key" id="primary_key">
                            <option value="">No Primary Key</option>
                        </select>
                    </div>

                    <!-- Auto Increment -->
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="auto_increment" id="auto_increment">
                            <label class="form-check-label" for="auto_increment">
                                Auto Increment Primary Key
                            </label>
                        </div>
                    </div>

                    <!-- Table Options -->
                    <div class="mb-3">
                        <label class="form-label">Engine</label>
                        <select class="form-select" name="engine">
                            <option value="InnoDB" selected>InnoDB (Recommended)</option>
                            <option value="MyISAM">MyISAM</option>
                            <option value="MEMORY">MEMORY</option>
                        </select>
                    </div>

                    <!-- Actions -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-execute">
                            <i class="fas fa-play me-2"></i>Create Table
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                            <i class="fas fa-undo me-2"></i>Reset Form
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Quick Templates -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-magic me-2"></i>Quick Templates</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-info btn-sm" onclick="loadTemplate('users')">
                        <i class="fas fa-users me-2"></i>Users Table
                    </button>
                    <button class="btn btn-outline-info btn-sm" onclick="loadTemplate('products')">
                        <i class="fas fa-box me-2"></i>Products Table
                    </button>
                    <button class="btn btn-outline-info btn-sm" onclick="loadTemplate('orders')">
                        <i class="fas fa-shopping-cart me-2"></i>Orders Table
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- SQL Preview Section -->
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
                    <pre class="mb-0"><code class="language-sql">-- Generated SQL will appear here as you fill the form</code></pre>
                </div>
            </div>
        </div>

        <!-- Execution Result -->
        <div class="card mt-3" id="resultCard" style="display: none;">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-terminal me-2"></i>Execution Result</h6>
            </div>
            <div class="card-body" id="executionResult">
                <!-- Result will be displayed here -->
            </div>
        </div>

        <!-- SQL Reference -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-book me-2"></i>CREATE TABLE Reference</h6>
            </div>
            <div class="card-body">
                <h6>Common Data Types:</h6>
                <ul class="list-unstyled small">
                    <li><strong>INT:</strong> Integer numbers (-2,147,483,648 to 2,147,483,647)</li>
                    <li><strong>BIGINT:</strong> Large integer numbers</li>
                    <li><strong>VARCHAR(n):</strong> Variable-length string (max n characters)</li>
                    <li><strong>TEXT:</strong> Large text data</li>
                    <li><strong>DECIMAL(p,s):</strong> Fixed-point numbers (p precision, s scale)</li>
                    <li><strong>DATETIME:</strong> Date and time values</li>
                    <li><strong>BOOLEAN:</strong> True/false values</li>
                </ul>

                <h6 class="mt-3">Best Practices:</h6>
                <ul class="list-unstyled small">
                    <li>• Always define a primary key</li>
                    <li>• Use appropriate data types</li>
                    <li>• Consider nullable vs non-nullable columns</li>
                    <li>• Use InnoDB engine for transactions</li>
                    <li>• Follow naming conventions</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let columnCount = 1;
let generatedSQL = '';

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    generateSQL();
    updatePrimaryKeyOptions();
});

// Add new column
function addColumn() {
    const container = document.getElementById('columnsContainer');
    const newRow = document.createElement('div');
    newRow.className = 'row g-2 mb-2 column-row';
    newRow.innerHTML = `
        <div class="col-md-4">
            <input type="text" class="form-control" name="columns[${columnCount}][name]" placeholder="Column name" required>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="columns[${columnCount}][type]" required>
                <option value="">Type</option>
                <option value="INT">INT</option>
                <option value="BIGINT">BIGINT</option>
                <option value="VARCHAR(255)">VARCHAR(255)</option>
                <option value="TEXT">TEXT</option>
                <option value="DECIMAL(10,2)">DECIMAL(10,2)</option>
                <option value="DATETIME">DATETIME</option>
                <option value="TIMESTAMP">TIMESTAMP</option>
                <option value="BOOLEAN">BOOLEAN</option>
                <option value="JSON">JSON</option>
            </select>
        </div>
        <div class="col-md-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="columns[${columnCount}][nullable]" value="1">
                <label class="form-check-label">Nullable</label>
            </div>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeColumn(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    container.appendChild(newRow);
    columnCount++;

    // Add event listeners to new inputs
    const inputs = newRow.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            generateSQL();
            updatePrimaryKeyOptions();
        });
    });

    generateSQL();
    updatePrimaryKeyOptions();
}

// Remove column
function removeColumn(button) {
    button.closest('.column-row').remove();
    generateSQL();
    updatePrimaryKeyOptions();
}

// Update primary key options
function updatePrimaryKeyOptions() {
    const primaryKeySelect = document.getElementById('primary_key');
    const columnInputs = document.querySelectorAll('input[name*="[name]"]');

    // Clear current options
    primaryKeySelect.innerHTML = '<option value="">No Primary Key</option>';

    // Add column names as options
    columnInputs.forEach(input => {
        if (input.value.trim()) {
            const option = document.createElement('option');
            option.value = input.value.trim();
            option.textContent = input.value.trim();
            primaryKeySelect.appendChild(option);
        }
    });
}

// Generate SQL preview
function generateSQL() {
    const tableName = document.getElementById('table_name').value.trim();
    const columnRows = document.querySelectorAll('.column-row');
    const primaryKey = document.getElementById('primary_key').value;
    const autoIncrement = document.getElementById('auto_increment').checked;
    const engine = document.querySelector('select[name="engine"]').value;

    if (!tableName) {
        document.getElementById('sqlPreview').innerHTML =
            '<pre class="mb-0"><code class="language-sql">-- Enter table name to generate SQL</code></pre>';
        generatedSQL = '';
        return;
    }

    let sql = `CREATE TABLE \`${tableName}\` (\n`;
    let columns = [];

    columnRows.forEach(row => {
        const nameInput = row.querySelector('input[name*="[name]"]');
        const typeSelect = row.querySelector('select[name*="[type]"]');
        const nullableCheckbox = row.querySelector('input[name*="[nullable]"]');

        if (nameInput.value.trim() && typeSelect.value) {
            let columnDef = `  \`${nameInput.value.trim()}\` ${typeSelect.value}`;

            if (primaryKey === nameInput.value.trim() && autoIncrement) {
                columnDef += ' AUTO_INCREMENT';
            }

            if (!nullableCheckbox.checked) {
                columnDef += ' NOT NULL';
            }

            columns.push(columnDef);
        }
    });

    sql += columns.join(',\n');

    if (primaryKey) {
        sql += `,\n  PRIMARY KEY (\`${primaryKey}\`)`;
    }

    sql += `\n) ENGINE=${engine} DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;`;

    generatedSQL = sql;

    document.getElementById('sqlPreview').innerHTML =
        `<pre class="mb-0"><code class="language-sql">${sql}</code></pre>`;

    // Re-highlight syntax
    if (typeof Prism !== 'undefined') {
        Prism.highlightAll();
    }
}

// Copy generated SQL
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

// Reset form
function resetForm() {
    document.getElementById('createTableForm').reset();
    // Reset to single column
    const container = document.getElementById('columnsContainer');
    container.innerHTML = `
        <div class="row g-2 mb-2 column-row">
            <div class="col-md-4">
                <input type="text" class="form-control" name="columns[0][name]" placeholder="Column name" required>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="columns[0][type]" required>
                    <option value="">Type</option>
                    <option value="INT">INT</option>
                    <option value="BIGINT">BIGINT</option>
                    <option value="VARCHAR(255)">VARCHAR(255)</option>
                    <option value="TEXT">TEXT</option>
                    <option value="DECIMAL(10,2)">DECIMAL(10,2)</option>
                    <option value="DATETIME">DATETIME</option>
                    <option value="TIMESTAMP">TIMESTAMP</option>
                    <option value="BOOLEAN">BOOLEAN</option>
                    <option value="JSON">JSON</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="columns[0][nullable]" value="1">
                    <label class="form-check-label">Nullable</label>
                </div>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeColumn(this)" disabled>
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    columnCount = 1;
    generateSQL();
    updatePrimaryKeyOptions();
    document.getElementById('resultCard').style.display = 'none';
}

// Load templates
function loadTemplate(type) {
    resetForm();

    const templates = {
        users: {
            name: 'users',
            columns: [
                {name: 'id', type: 'BIGINT', nullable: false},
                {name: 'name', type: 'VARCHAR(255)', nullable: false},
                {name: 'email', type: 'VARCHAR(255)', nullable: false},
                {name: 'password', type: 'VARCHAR(255)', nullable: false},
                {name: 'created_at', type: 'TIMESTAMP', nullable: true},
                {name: 'updated_at', type: 'TIMESTAMP', nullable: true}
            ],
            primaryKey: 'id',
            autoIncrement: true
        },
        products: {
            name: 'products',
            columns: [
                {name: 'id', type: 'BIGINT', nullable: false},
                {name: 'name', type: 'VARCHAR(255)', nullable: false},
                {name: 'description', type: 'TEXT', nullable: true},
                {name: 'price', type: 'DECIMAL(10,2)', nullable: false},
                {name: 'stock', type: 'INT', nullable: false},
                {name: 'created_at', type: 'TIMESTAMP', nullable: true}
            ],
            primaryKey: 'id',
            autoIncrement: true
        },
        orders: {
            name: 'orders',
            columns: [
                {name: 'id', type: 'BIGINT', nullable: false},
                {name: 'user_id', type: 'BIGINT', nullable: false},
                {name: 'total', type: 'DECIMAL(10,2)', nullable: false},
                {name: 'status', type: 'VARCHAR(50)', nullable: false},
                {name: 'created_at', type: 'TIMESTAMP', nullable: true}
            ],
            primaryKey: 'id',
            autoIncrement: true
        }
    };

    const template = templates[type];
    if (!template) return;

    // Set table name
    document.getElementById('table_name').value = template.name;

    // Clear existing columns
    const container = document.getElementById('columnsContainer');
    container.innerHTML = '';
    columnCount = 0;

    // Add template columns
    template.columns.forEach((col, index) => {
        addColumn();
        const lastRow = container.lastElementChild;
        lastRow.querySelector('input[name*="[name]"]').value = col.name;
        lastRow.querySelector('select[name*="[type]"]').value = col.type;
        lastRow.querySelector('input[name*="[nullable]"]').checked = col.nullable;
    });

    // Set primary key and auto increment
    setTimeout(() => {
        document.getElementById('primary_key').value = template.primaryKey;
        document.getElementById('auto_increment').checked = template.autoIncrement;
        generateSQL();
    }, 100);
}

// Form submission
document.getElementById('createTableForm').addEventListener('submit', function(e) {
    e.preventDefault();

    if (!generatedSQL.trim()) {
        alert('Please fill in the form to generate SQL first.');
        return;
    }

    // Show loading
    document.getElementById('resultCard').style.display = 'block';
    document.getElementById('executionResult').innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Creating table...</span>
            </div>
            <p class="mt-2">Creating table...</p>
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
            operation_type: 'CREATE'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('executionResult').innerHTML = `
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Success!</strong> Table created successfully.
                    <br><small>Execution time: ${data.execution_time}s</small>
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

// Add event listeners to form inputs
document.addEventListener('DOMContentLoaded', function() {
    // Add listeners to existing inputs
    const inputs = document.querySelectorAll('#createTableForm input, #createTableForm select');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            generateSQL();
            if (input.name.includes('[name]')) {
                updatePrimaryKeyOptions();
            }
        });
    });
});
</script>
@endpush
