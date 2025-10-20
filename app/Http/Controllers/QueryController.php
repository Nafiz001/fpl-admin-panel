<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SQLExecutorService;

class QueryController extends Controller
{
    protected $sqlExecutor;

    public function __construct(SQLExecutorService $sqlExecutor)
    {
        $this->sqlExecutor = $sqlExecutor;
    }

    /**
     * Show SELECT query interface
     */
    public function select(Request $request)
    {
        $tables = $this->sqlExecutor->getTables();
        $preselectedTable = $request->get('table');

        return view('admin.query.select', compact('tables', 'preselectedTable'));
    }

    /**
     * Execute SELECT query
     */
    public function executeSelect(Request $request)
    {
        $request->validate([
            'sql' => 'required|string'
        ]);

        $sql = $request->input('sql');
        $result = $this->sqlExecutor->executeSQL($sql, 'SELECT');

        if ($request->ajax()) {
            return response()->json($result);
        }

        return redirect()->route('admin.query.select')
            ->with('result', $result)
            ->with('executed_sql', $sql);
    }

    /**
     * Show JOIN operations interface
     */
    public function joins()
    {
        $tables = $this->sqlExecutor->getTables();
        return view('admin.query.joins', compact('tables'));
    }

    /**
     * Execute JOIN query
     */
    public function executeJoins(Request $request)
    {
        $request->validate([
            'sql' => 'required|string'
        ]);

        $sql = $request->input('sql');
        $result = $this->sqlExecutor->executeSQL($sql, 'SELECT');

        if ($request->ajax()) {
            return response()->json($result);
        }

        return redirect()->route('admin.query.joins')
            ->with('result', $result)
            ->with('executed_sql', $sql);
    }

    /**
     * Show aggregate functions interface
     */
    public function aggregates()
    {
        $tables = $this->sqlExecutor->getTables();
        return view('admin.query.aggregates', compact('tables'));
    }

    /**
     * Execute aggregate query
     */
    public function executeAggregates(Request $request)
    {
        $request->validate([
            'sql' => 'required|string'
        ]);

        $sql = $request->input('sql');
        $result = $this->sqlExecutor->executeSQL($sql, 'SELECT');

        if ($request->ajax()) {
            return response()->json($result);
        }

        return redirect()->route('admin.query.aggregates')
            ->with('result', $result)
            ->with('executed_sql', $sql);
    }

    /**
     * Show subqueries interface
     */
    public function subqueries()
    {
        $tables = $this->sqlExecutor->getTables();
        return view('admin.query.subqueries', compact('tables'));
    }

    /**
     * Execute subquery
     */
    public function executeSubqueries(Request $request)
    {
        $request->validate([
            'sql' => 'required|string'
        ]);

        $sql = $request->input('sql');
        $result = $this->sqlExecutor->executeSQL($sql, 'SELECT');

        if ($request->ajax()) {
            return response()->json($result);
        }

        return redirect()->route('admin.query.subqueries')
            ->with('result', $result)
            ->with('executed_sql', $sql);
    }

    /**
     * Show views management interface
     */
    public function views()
    {
        $tables = $this->sqlExecutor->getTables();
        return view('admin.advanced.views', compact('tables'));
    }

    /**
     * Execute view operations
     */
    public function executeViews(Request $request)
    {
        $request->validate([
            'sql' => 'required|string'
        ]);

        $sql = $request->input('sql');
        $operationType = str_starts_with(strtoupper(trim($sql)), 'CREATE VIEW') ? 'CREATE' : 'SELECT';
        $result = $this->sqlExecutor->executeSQL($sql, $operationType);

        if ($request->ajax()) {
            return response()->json($result);
        }

        return redirect()->route('admin.advanced.views')
            ->with('result', $result)
            ->with('executed_sql', $sql);
    }

    /**
     * Show set operations interface
     */
    public function setOperations()
    {
        $tables = $this->sqlExecutor->getTables();
        return view('admin.advanced.set-operations', compact('tables'));
    }

    /**
     * Execute set operations query
     */
    public function executeSetOperations(Request $request)
    {
        $request->validate([
            'sql' => 'required|string'
        ]);

        $sql = $request->input('sql');
        $result = $this->sqlExecutor->executeSQL($sql, 'SELECT');

        if ($request->ajax()) {
            return response()->json($result);
        }

        return redirect()->route('admin.advanced.set-operations')
            ->with('result', $result)
            ->with('executed_sql', $sql);
    }

    /**
     * Get table columns via AJAX
     */
    public function getColumns($tableName)
    {
        $columns = $this->sqlExecutor->getTableStructure($tableName);

        return response()->json([
            'success' => true,
            'columns' => $columns
        ]);
    }
}
