<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SQLExecutorService;
use Illuminate\Support\Facades\DB;

class TableStructureController extends Controller
{
    protected $sqlExecutor;

    public function __construct(SQLExecutorService $sqlExecutor)
    {
        $this->sqlExecutor = $sqlExecutor;
    }

    /**
     * Display a listing of all database tables
     */
    public function index()
    {
        $tables = $this->sqlExecutor->getTables();

        // Get statistics for each table
        $tablesWithStats = $tables->map(function ($table) {
            $stats = $this->getTableStatistics($table['name']);
            return array_merge($table, [
                'rows' => $stats['row_count'],
                'size_kb' => round($stats['size_mb'] * 1024, 2), // Convert MB to KB
                'collation' => $this->getTableCollation($table['name'])
            ]);
        });

        return view('admin.table-structure.index', compact('tablesWithStats'));
    }

    /**
     * Show specific table structure
     */
    public function show($tableName)
    {
        // Get table structure
        $structure = $this->sqlExecutor->getTableStructure($tableName);

        // Get table statistics
        $stats = $this->getTableStatistics($tableName);

        // Get sample data (first 5 rows)
        $sampleData = $this->getSampleData($tableName);

        return view('admin.table-structure.show', compact('tableName', 'structure', 'stats', 'sampleData'));
    }

    /**
     * Get table statistics
     */
    private function getTableStatistics($tableName)
    {
        try {
            // Get row count
            $rowCount = DB::table($tableName)->count();

            // Get table size information
            $tableSizeQuery = "
                SELECT
                    table_name,
                    ROUND((data_length + index_length) / 1024 / 1024, 2) as size_mb,
                    table_rows,
                    auto_increment
                FROM information_schema.tables
                WHERE table_schema = DATABASE()
                AND table_name = ?
            ";

            $sizeInfo = DB::select($tableSizeQuery, [$tableName]);
            $sizeInfo = $sizeInfo[0] ?? null;

            return [
                'row_count' => $rowCount,
                'size_mb' => $sizeInfo ? $sizeInfo->size_mb : 0,
                'auto_increment' => $sizeInfo ? $sizeInfo->auto_increment : null,
                'estimated_rows' => $sizeInfo ? $sizeInfo->table_rows : 0
            ];
        } catch (\Exception $e) {
            return [
                'row_count' => 0,
                'size_mb' => 0,
                'auto_increment' => null,
                'estimated_rows' => 0
            ];
        }
    }

    /**
     * Get sample data from table
     */
    private function getSampleData($tableName)
    {
        try {
            return DB::table($tableName)->limit(5)->get()->map(function ($item) {
                return (array) $item;
            });
        } catch (\Exception $e) {
            return collect();
        }
    }

    /**
     * Get table collation
     */
    private function getTableCollation($tableName)
    {
        try {
            $collationQuery = "
                SELECT table_collation
                FROM information_schema.tables
                WHERE table_schema = DATABASE()
                AND table_name = ?
            ";

            $result = DB::select($collationQuery, [$tableName]);
            return $result[0]->table_collation ?? 'Unknown';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }
}
