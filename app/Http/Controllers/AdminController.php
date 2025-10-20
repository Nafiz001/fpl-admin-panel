<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\SQLExecutorService;

class AdminController extends Controller
{
    protected $sqlExecutor;

    public function __construct(SQLExecutorService $sqlExecutor)
    {
        $this->sqlExecutor = $sqlExecutor;
    }

    /**
     * Display the admin dashboard
     */
    public function dashboard()
    {
        $stats = $this->sqlExecutor->getDatabaseStats();
        $tables = $this->sqlExecutor->getTables();

        // Get statistics for each table
        $tablesWithStats = $tables->map(function ($table) {
            try {
                // Get row count
                $rowCount = DB::table($table['name'])->count();

                // Get table size information
                $tableSizeQuery = "
                    SELECT
                        ROUND((data_length + index_length) / 1024 / 1024, 2) as size_mb
                    FROM information_schema.tables
                    WHERE table_schema = DATABASE()
                    AND table_name = ?
                ";

                $sizeInfo = DB::select($tableSizeQuery, [$table['name']]);
                $sizeInfo = $sizeInfo[0] ?? null;
                $sizeKb = $sizeInfo ? round($sizeInfo->size_mb * 1024, 2) : 0;

                return array_merge($table, [
                    'rows' => $rowCount,
                    'size' => $sizeKb
                ]);
            } catch (\Exception $e) {
                return array_merge($table, [
                    'rows' => 0,
                    'size' => 0
                ]);
            }
        });

        $recentQueries = $this->sqlExecutor->getRecentHistory(5);

        return view('admin.dashboard', [
            'database_name' => $stats['database_name'],
            'table_count' => $stats['table_count'],
            'query_count' => $stats['query_count'],
            'database_size' => $stats['database_size'],
            'tables' => $tablesWithStats,
            'recent_queries' => $recentQueries
        ]);
    }

    /**
     * Display SQL execution history
     */
    public function history(Request $request)
    {
        $query = \App\Models\SQLHistory::query();

        // Filter by operation type
        if ($request->has('operation_type') && $request->operation_type !== '') {
            $query->where('operation_type', $request->operation_type);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search in SQL command
        if ($request->has('search') && $request->search !== '') {
            $query->where('sql_command', 'LIKE', '%' . $request->search . '%');
        }

        $histories = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get operation types for filter dropdown
        $operationTypes = \App\Models\SQLHistory::distinct()->pluck('operation_type');

        return view('admin.history', compact('histories', 'operationTypes'));
    }

    /**
     * Execute raw SQL command
     */
    public function executeSQL(Request $request)
    {
        $request->validate([
            'sql' => 'required|string'
        ]);

        $sql = $request->input('sql');
        $operationType = $request->input('operation_type', 'UNKNOWN');

        // Validate SQL
        $validation = $this->sqlExecutor->validateSQL($sql);
        if (!$validation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $validation['message']
            ]);
        }

        // Execute SQL
        $result = $this->sqlExecutor->executeSQL($sql, $operationType);

        return response()->json($result);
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

    /**
     * Get list of tables via AJAX
     */
    public function getTables()
    {
        $tables = $this->sqlExecutor->getTables();

        return response()->json([
            'success' => true,
            'data' => $tables
        ]);
    }

    /**
     * Get detailed history information via AJAX
     */
    public function getHistoryDetail($id)
    {
        $history = \App\Models\SQLHistory::find($id);

        if (!$history) {
            return response()->json([
                'success' => false,
                'message' => 'History record not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $history->id,
                'sql_command' => $history->sql_command,
                'operation_type' => $history->operation_type,
                'status' => $history->status,
                'result_message' => $history->result_message,
                'affected_rows' => $history->affected_rows,
                'execution_time' => $history->execution_time,
                'query_result' => $history->query_result,
                'user_ip' => $history->user_ip,
                'created_at' => $history->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $history->updated_at->format('Y-m-d H:i:s'),
            ]
        ]);
    }
}
