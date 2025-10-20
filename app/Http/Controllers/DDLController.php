<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SQLExecutorService;

class DDLController extends Controller
{
    protected $sqlExecutor;

    public function __construct(SQLExecutorService $sqlExecutor)
    {
        $this->sqlExecutor = $sqlExecutor;
    }

    /**
     * Show create table form
     */
    public function createTable()
    {
        return view('admin.ddl.create-table');
    }

    /**
     * Execute create table SQL
     */
    public function executeCreateTable(Request $request)
    {
        $request->validate([
            'table_name' => 'required|string|max:64|regex:/^[a-zA-Z][a-zA-Z0-9_]*$/',
            'columns' => 'required|array|min:1',
            'columns.*.name' => 'required|string|max:64|regex:/^[a-zA-Z][a-zA-Z0-9_]*$/',
            'columns.*.type' => 'required|string',
            'engine' => 'required|string|in:InnoDB,MyISAM,MEMORY'
        ]);

        $tableName = $request->input('table_name');
        $columns = $request->input('columns');
        $primaryKey = $request->input('primary_key');
        $autoIncrement = $request->boolean('auto_increment');
        $engine = $request->input('engine', 'InnoDB');

        // Build CREATE TABLE SQL
        $sql = "CREATE TABLE `{$tableName}` (\n";
        $columnDefinitions = [];

        foreach ($columns as $column) {
            if (empty($column['name']) || empty($column['type'])) {
                continue;
            }

            $columnDef = "`{$column['name']}` {$column['type']}";

            if ($primaryKey === $column['name'] && $autoIncrement) {
                $columnDef .= ' AUTO_INCREMENT';
            }

            if (!isset($column['nullable']) || !$column['nullable']) {
                $columnDef .= ' NOT NULL';
            }

            $columnDefinitions[] = $columnDef;
        }

        $sql .= "  " . implode(",\n  ", $columnDefinitions);

        if ($primaryKey) {
            $sql .= ",\n  PRIMARY KEY (`{$primaryKey}`)";
        }

        $sql .= "\n) ENGINE={$engine} DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        // Execute the SQL
        $result = $this->sqlExecutor->executeSQL($sql, 'CREATE');

        if ($result['success']) {
            return redirect()->route('admin.ddl.create-table')
                ->with('success', "Table '{$tableName}' created successfully!");
        } else {
            return redirect()->route('admin.ddl.create-table')
                ->with('error', $result['message'])
                ->withInput();
        }
    }

    /**
     * Show alter table form
     */
    public function alterTable()
    {
        $tables = $this->sqlExecutor->getTables();
        return view('admin.ddl.alter-table', compact('tables'));
    }

    /**
     * Execute alter table SQL
     */
    public function executeAlterTable(Request $request)
    {
        $request->validate([
            'table_name' => 'required|string',
            'alter_type' => 'required|string|in:add_column,modify_column,drop_column,add_index,drop_index',
            'sql' => 'required|string'
        ]);

        $sql = $request->input('sql');
        $result = $this->sqlExecutor->executeSQL($sql, 'ALTER');

        if ($request->ajax()) {
            return response()->json($result);
        }

        if ($result['success']) {
            return redirect()->route('admin.ddl.alter-table')
                ->with('success', 'Table altered successfully!');
        } else {
            return redirect()->route('admin.ddl.alter-table')
                ->with('error', $result['message'])
                ->withInput();
        }
    }

    /**
     * Show drop table form
     */
    public function dropTable()
    {
        $tables = $this->sqlExecutor->getTables();
        return view('admin.ddl.drop-table', compact('tables'));
    }

    /**
     * Execute drop table SQL
     */
    public function executeDropTable(Request $request)
    {
        $request->validate([
            'table_name' => 'required|string',
            'confirm' => 'required|accepted'
        ]);

        $tableName = $request->input('table_name');
        $sql = "DROP TABLE `{$tableName}`;";

        $result = $this->sqlExecutor->executeSQL($sql, 'DROP');

        if ($request->ajax()) {
            return response()->json($result);
        }

        if ($result['success']) {
            return redirect()->route('admin.ddl.drop-table')
                ->with('success', "Table '{$tableName}' dropped successfully!");
        } else {
            return redirect()->route('admin.ddl.drop-table')
                ->with('error', $result['message'])
                ->withInput();
        }
    }

    /**
     * Show constraints management
     */
    public function constraints()
    {
        $tables = $this->sqlExecutor->getTables();
        return view('admin.ddl.constraints', compact('tables'));
    }

    /**
     * Execute constraints SQL
     */
    public function executeConstraints(Request $request)
    {
        $request->validate([
            'sql' => 'required|string'
        ]);

        $sql = $request->input('sql');
        $result = $this->sqlExecutor->executeSQL($sql, 'ALTER');

        if ($request->ajax()) {
            return response()->json($result);
        }

        if ($result['success']) {
            return redirect()->route('admin.advanced.constraints')
                ->with('success', 'Constraint operation completed successfully!');
        } else {
            return redirect()->route('admin.advanced.constraints')
                ->with('error', $result['message'])
                ->withInput();
        }
    }

    /**
     * Get table structure via AJAX
     */
    public function getTableStructure($tableName)
    {
        $structure = $this->sqlExecutor->getTableStructure($tableName);

        return response()->json([
            'success' => true,
            'data' => $structure,
            'table_name' => $tableName
        ]);
    }
}
