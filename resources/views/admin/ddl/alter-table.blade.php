@extends('layouts.admin')

@section('title', 'Alter Table')
@section('subtitle', 'Data Definition Language (DDL) - ALTER TABLE')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Alter Table Structure</h5>
            </div>
            <div class="card-body">
                <form id="alterTableForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Select Table <span class="text-danger">*</span></label>
                        <select class="form-select" name="table_name" id="table_name" required>
                            <option value="">Choose a table...</option>
                            @foreach($tables as $table)
                                <option value="{{ $table['name'] }}">{{ $table['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alter Operation <span class="text-danger">*</span></label>
                        <select class="form-select" name="alter_type" id="alter_type" required>
                            <option value="">Choose operation...</option>
                            <option value="add_column">Add Column</option>
                            <option value="modify_column">Modify Column</option>
                            <option value="drop_column">Drop Column</option>
                            <option value="add_index">Add Index</option>
                            <option value="drop_index">Drop Index</option>
                            <option value="rename_table">Rename Table</option>
                        </select>
                    </div>

                    <!-- Add Column Section -->
                    <div id="add_column_section" class="alter-section" style="display: none;">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Column Name</label>
                                <input type="text" class="form-control" id="new_column_name" placeholder="column_name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Data Type</label>
                                <select class="form-select" id="new_column_type">
                                    <option value="VARCHAR(255)">VARCHAR(255)</option>
                                    <option value="INT">INT</option>
                                    <option value="BIGINT">BIGINT</option>
                                    <option value="TEXT">TEXT</option>
                                    <option value="DECIMAL(10,2)">DECIMAL(10,2)</option>
                                    <option value="DATETIME">DATETIME</option>
                                    <option value="TIMESTAMP">TIMESTAMP</option>
                                    <option value="BOOLEAN">BOOLEAN</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="new_column_nullable">
                                    <label class="form-check-label">Allow NULL</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Default Value (optional)</label>
                                <input type="text" class="form-control" id="new_column_default" placeholder="NULL">
                            </div>
                        </div>
                    </div>

                    <!-- Modify Column Section -->
                    <div id="modify_column_section" class="alter-section" style="display: none;">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Column to Modify</label>
                                <select class="form-select" id="modify_column_name">
                                    <option value="">Select column...</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">New Data Type</label>
                                <select class="form-select" id="modify_column_type">
                                    <option value="VARCHAR(255)">VARCHAR(255)</option>
                                    <option value="INT">INT</option>
                                    <option value="BIGINT">BIGINT</option>
                                    <option value="TEXT">TEXT</option>
                                    <option value="DECIMAL(10,2)">DECIMAL(10,2)</option>
                                    <option value="DATETIME">DATETIME</option>
                                    <option value="TIMESTAMP">TIMESTAMP</option>
                                    <option value="BOOLEAN">BOOLEAN</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="modify_column_nullable">
                                    <label class="form-check-label">Allow NULL</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Drop Column Section -->
                    <div id="drop_column_section" class="alter-section" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">Column to Drop</label>
                            <select class="form-select" id="drop_column_name">
                                <option value="">Select column...</option>
                            </select>
                        </div>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Warning:</strong> Dropping a column will permanently delete all data in that column.
                        </div>
                    </div>

                    <!-- Add Index Section -->
                    <div id="add_index_section" class="alter-section" style="display: none;">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Index Name</label>
                                <input type="text" class="form-control" id="index_name" placeholder="idx_column_name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Index Type</label>
                                <select class="form-select" id="index_type">
                                    <option value="INDEX">Regular Index</option>
                                    <option value="UNIQUE">Unique Index</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Columns (comma-separated)</label>
                                <input type="text" class="form-control" id="index_columns" placeholder="column1, column2">
                            </div>
                        </div>
                    </div>

                    <!-- Drop Index Section -->
                    <div id="drop_index_section" class="alter-section" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">Index to Drop</label>
                            <input type="text" class="form-control" id="drop_index_name" placeholder="index_name">
                        </div>
                    </div>

                    <!-- Rename Table Section -->
                    <div id="rename_table_section" class="alter-section" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">New Table Name</label>
                            <input type="text" class="form-control" id="new_table_name" placeholder="new_table_name">
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning btn-execute">
                            <i class="fas fa-edit me-2"></i>Execute ALTER
                        </button>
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
                    <pre class="mb-0"><code class="language-sql">-- Select a table and operation to generate ALTER SQL</code></pre>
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
                <h6 class="mb-0"><i class="fas fa-book me-2"></i>ALTER TABLE Reference</h6>
            </div>
            <div class="card-body">
                <h6>Common Operations:</h6>
                <div class="sql-display small">
                    <pre class="mb-2"><code class="language-sql">-- Add column
ALTER TABLE table_name
ADD COLUMN column_name datatype;

-- Modify column
ALTER TABLE table_name
MODIFY COLUMN column_name new_datatype;

-- Drop column
ALTER TABLE table_name
DROP COLUMN column_name;

-- Add index
ALTER TABLE table_name
ADD INDEX index_name (column_name);

-- Rename table
ALTER TABLE old_name
RENAME TO new_name;</code></pre>
                </div>

                <h6 class="mt-3">Best Practices:</h6>
                <ul class="list-unstyled small">
                    <li>• Always backup data before altering</li>
                    <li>• Test ALTER statements on development first</li>
                    <li>• Consider impact on existing applications</li>
                    <li>• Use descriptive index names</li>
                    <li>• Be careful with NOT NULL constraints</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let generatedSQL = '';

document.addEventListener('DOMContentLoaded', function() {
    const tableSelect = document.getElementById('table_name');
    const alterTypeSelect = document.getElementById('alter_type');

    tableSelect.addEventListener('change', function() {
        if (this.value) {
            loadTableColumns(this.value);
        }
        generateSQL();
    });

    alterTypeSelect.addEventListener('change', function() {
        showAlterSection(this.value);
        generateSQL();
    });

    // Add event listeners to all form inputs
    document.querySelectorAll('#alterTableForm input, #alterTableForm select').forEach(input => {
        input.addEventListener('input', generateSQL);
        input.addEventListener('change', generateSQL);
    });
});

function showAlterSection(type) {
    // Hide all sections
    document.querySelectorAll('.alter-section').forEach(section => {
        section.style.display = 'none';
    });

    // Show selected section
    if (type) {
        const section = document.getElementById(type + '_section');
        if (section) {
            section.style.display = 'block';
        }
    }
}

function loadTableColumns(tableName) {
    // In a real implementation, this would fetch actual table structure
    // For now, we'll simulate with common columns
    const columns = ['id', 'name', 'email', 'created_at', 'updated_at'];

    const modifySelect = document.getElementById('modify_column_name');
    const dropSelect = document.getElementById('drop_column_name');

    // Clear existing options
    modifySelect.innerHTML = '<option value="">Select column...</option>';
    dropSelect.innerHTML = '<option value="">Select column...</option>';

    // Add column options
    columns.forEach(column => {
        modifySelect.innerHTML += `<option value="${column}">${column}</option>`;
        dropSelect.innerHTML += `<option value="${column}">${column}</option>`;
    });
}

function generateSQL() {
    const tableName = document.getElementById('table_name').value;
    const alterType = document.getElementById('alter_type').value;

    if (!tableName || !alterType) {
        generatedSQL = '';
        document.getElementById('sqlPreview').innerHTML =
            '<pre class="mb-0"><code class="language-sql">-- Select a table and operation to generate ALTER SQL</code></pre>';
        return;
    }

    let sql = '';

    switch (alterType) {
        case 'add_column':
            const newColumnName = document.getElementById('new_column_name').value;
            const newColumnType = document.getElementById('new_column_type').value;
            const newColumnNullable = document.getElementById('new_column_nullable').checked;
            const newColumnDefault = document.getElementById('new_column_default').value;

            if (newColumnName) {
                sql = `ALTER TABLE \`${tableName}\` ADD COLUMN \`${newColumnName}\` ${newColumnType}`;
                if (!newColumnNullable) {
                    sql += ' NOT NULL';
                }
                if (newColumnDefault && newColumnDefault !== 'NULL') {
                    sql += ` DEFAULT '${newColumnDefault}'`;
                }
                sql += ';';
            }
            break;

        case 'modify_column':
            const modifyColumnName = document.getElementById('modify_column_name').value;
            const modifyColumnType = document.getElementById('modify_column_type').value;
            const modifyColumnNullable = document.getElementById('modify_column_nullable').checked;

            if (modifyColumnName) {
                sql = `ALTER TABLE \`${tableName}\` MODIFY COLUMN \`${modifyColumnName}\` ${modifyColumnType}`;
                if (!modifyColumnNullable) {
                    sql += ' NOT NULL';
                }
                sql += ';';
            }
            break;

        case 'drop_column':
            const dropColumnName = document.getElementById('drop_column_name').value;
            if (dropColumnName) {
                sql = `ALTER TABLE \`${tableName}\` DROP COLUMN \`${dropColumnName}\`;`;
            }
            break;

        case 'add_index':
            const indexName = document.getElementById('index_name').value;
            const indexType = document.getElementById('index_type').value;
            const indexColumns = document.getElementById('index_columns').value;

            if (indexName && indexColumns) {
                sql = `ALTER TABLE \`${tableName}\` ADD ${indexType} \`${indexName}\` (${indexColumns});`;
            }
            break;

        case 'drop_index':
            const dropIndexName = document.getElementById('drop_index_name').value;
            if (dropIndexName) {
                sql = `ALTER TABLE \`${tableName}\` DROP INDEX \`${dropIndexName}\`;`;
            }
            break;

        case 'rename_table':
            const newTableName = document.getElementById('new_table_name').value;
            if (newTableName) {
                sql = `ALTER TABLE \`${tableName}\` RENAME TO \`${newTableName}\`;`;
            }
            break;
    }

    generatedSQL = sql;

    if (sql) {
        document.getElementById('sqlPreview').innerHTML =
            `<pre class="mb-0"><code class="language-sql">${sql}</code></pre>`;
    } else {
        document.getElementById('sqlPreview').innerHTML =
            '<pre class="mb-0"><code class="language-sql">-- Fill in the required fields to generate SQL</code></pre>';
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
document.getElementById('alterTableForm').addEventListener('submit', function(e) {
    e.preventDefault();

    if (!generatedSQL.trim()) {
        alert('Please fill in the form to generate SQL first.');
        return;
    }

    // Show confirmation for destructive operations
    const alterType = document.getElementById('alter_type').value;
    if (['drop_column', 'drop_index'].includes(alterType)) {
        if (!confirm('This operation may result in data loss. Are you sure you want to continue?')) {
            return;
        }
    }

    // Show loading
    document.getElementById('resultCard').style.display = 'block';
    document.getElementById('executionResult').innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-warning" role="status">
                <span class="visually-hidden">Altering table...</span>
            </div>
            <p class="mt-2">Altering table structure...</p>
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
            operation_type: 'ALTER'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('executionResult').innerHTML = `
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Success!</strong> Table altered successfully.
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
</script>
@endpush
