<?php

namespace App\Services;

use App\Models\SQLHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SQLExecutorService
{
    /**
     * Execute SQL command and log the result
     */
    public function executeSQL($sql, $operationType = 'UNKNOWN')
    {
        $startTime = microtime(true);
        $result = [
            'success' => false,
            'message' => '',
            'data' => null,
            'affected_rows' => 0,
            'execution_time' => 0,
            'sql' => trim($sql)
        ];

        try {
            // Clean up the SQL command
            $sql = trim($sql);
            if (empty($sql)) {
                throw new \Exception('SQL command cannot be empty');
            }

            // Determine operation type if not provided
            if ($operationType === 'UNKNOWN') {
                $operationType = $this->determineOperationType($sql);
            }

            // Execute the SQL based on operation type
            switch (strtoupper($operationType)) {
                case 'SELECT':
                case 'SHOW':
                case 'DESCRIBE':
                case 'DESC':
                    $data = DB::select($sql);
                    $result['data'] = $data;
                    $result['affected_rows'] = count($data);
                    break;

                case 'INSERT':
                case 'UPDATE':
                case 'DELETE':
                    $affectedRows = DB::affectingStatement($sql);
                    $result['affected_rows'] = $affectedRows;
                    $result['message'] = "Query executed successfully. Affected rows: {$affectedRows}";
                    break;

                case 'CREATE':
                case 'ALTER':
                case 'DROP':
                    DB::statement($sql);
                    $result['message'] = "DDL command executed successfully.";
                    break;

                default:
                    DB::statement($sql);
                    $result['message'] = "SQL command executed successfully.";
                    break;
            }

            $result['success'] = true;
            $result['execution_time'] = round((microtime(true) - $startTime), 4);

            // Log successful execution
            $this->logExecution($sql, $operationType, 'success', $result['message'], $result['affected_rows'], $result['execution_time'], $result['data']);

        } catch (\Exception $e) {
            $result['execution_time'] = round((microtime(true) - $startTime), 4);
            $result['message'] = 'Error: ' . $e->getMessage();

            // Log failed execution
            $this->logExecution($sql, $operationType, 'error', $result['message'], 0, $result['execution_time']);

            Log::error('SQL Execution Error', [
                'sql' => $sql,
                'error' => $e->getMessage(),
                'operation_type' => $operationType
            ]);
        }

        return $result;
    }

    /**
     * Get list of tables in the database
     */
    public function getTables()
    {
        try {
            $databaseName = config('database.connections.mysql.database');
            $tables = DB::select("
                SELECT
                    table_name as name,
                    engine
                FROM information_schema.tables
                WHERE table_schema = ?
                ORDER BY table_name
            ", [$databaseName]);

            return collect($tables)->map(function ($table) {
                return [
                    'name' => $table->name,
                    'rows' => 0, // We'll calculate this separately if needed
                    'size' => 0, // We'll calculate this separately if needed
                    'engine' => $table->engine ?? 'Unknown'
                ];
            });
        } catch (\Exception $e) {
            Log::error('Error fetching tables: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get database statistics
     */
    public function getDatabaseStats()
    {
        try {
            $databaseName = config('database.connections.mysql.database');

            // Get database size
            $sizeQuery = DB::select("
                SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb
                FROM information_schema.tables
                WHERE table_schema = ?
            ", [$databaseName]);

            $databaseSize = $sizeQuery[0]->size_mb ?? 0;

            // Get table count
            $tableCount = DB::select("
                SELECT COUNT(*) as count
                FROM information_schema.tables
                WHERE table_schema = ?
            ", [$databaseName]);

            $queryCount = SQLHistory::count();

            return [
                'database_name' => $databaseName,
                'table_count' => $tableCount[0]->count ?? 0,
                'query_count' => $queryCount,
                'database_size' => $databaseSize > 0 ? "{$databaseSize} MB" : "< 1 MB"
            ];
        } catch (\Exception $e) {
            Log::error('Error fetching database stats: ' . $e->getMessage());
            return [
                'database_name' => config('database.connections.mysql.database', 'Unknown'),
                'table_count' => 0,
                'query_count' => 0,
                'database_size' => 'Unknown'
            ];
        }
    }

    /**
     * Get table structure
     */
    public function getTableStructure($tableName)
    {
        try {
            return DB::select("DESCRIBE {$tableName}");
        } catch (\Exception $e) {
            Log::error("Error fetching table structure for {$tableName}: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get recent SQL history
     */
    public function getRecentHistory($limit = 10)
    {
        return SQLHistory::recent($limit)->get();
    }

    /**
     * Log SQL execution
     */
    private function logExecution($sql, $operationType, $status, $message, $affectedRows = 0, $executionTime = 0, $queryResult = null)
    {
        try {
            SQLHistory::create([
                'sql_command' => $sql,
                'operation_type' => strtoupper($operationType),
                'status' => $status,
                'result_message' => $message,
                'affected_rows' => $affectedRows,
                'execution_time' => $executionTime,
                'query_result' => $queryResult ? (count($queryResult) > 100 ? null : $queryResult) : null, // Limit storage for large results
                'user_ip' => request()->ip(),
            ]);
        } catch (\Exception $e) {
            Log::error('Error logging SQL execution: ' . $e->getMessage());
        }
    }

    /**
     * Determine operation type from SQL command
     */
    private function determineOperationType($sql)
    {
        $sql = strtoupper(trim($sql));

        if (str_starts_with($sql, 'SELECT')) return 'SELECT';
        if (str_starts_with($sql, 'INSERT')) return 'INSERT';
        if (str_starts_with($sql, 'UPDATE')) return 'UPDATE';
        if (str_starts_with($sql, 'DELETE')) return 'DELETE';
        if (str_starts_with($sql, 'CREATE')) return 'CREATE';
        if (str_starts_with($sql, 'ALTER')) return 'ALTER';
        if (str_starts_with($sql, 'DROP')) return 'DROP';
        if (str_starts_with($sql, 'SHOW')) return 'SHOW';
        if (str_starts_with($sql, 'DESCRIBE') || str_starts_with($sql, 'DESC')) return 'DESCRIBE';

        return 'OTHER';
    }

    /**
     * Validate SQL syntax (basic validation)
     */
    public function validateSQL($sql)
    {
        $sql = trim($sql);

        if (empty($sql)) {
            return ['valid' => false, 'message' => 'SQL command cannot be empty'];
        }

        // Basic syntax checks
        $dangerousPatterns = [
            '/\bDROP\s+DATABASE\b/i',
            '/\bTRUNCATE\s+/i',
        ];

        foreach ($dangerousPatterns as $pattern) {
            if (preg_match($pattern, $sql)) {
                return ['valid' => false, 'message' => 'Potentially dangerous SQL command detected'];
            }
        }

        return ['valid' => true, 'message' => 'SQL appears valid'];
    }

    /**
     * Format SQL for display
     */
    public function formatSQL($sql)
    {
        // Basic SQL formatting - you can enhance this with a proper SQL formatter
        $sql = trim($sql);
        $sql = preg_replace('/\s+/', ' ', $sql); // Remove extra whitespace

        // Add line breaks for better readability
        $keywords = ['SELECT', 'FROM', 'WHERE', 'JOIN', 'ORDER BY', 'GROUP BY', 'HAVING', 'LIMIT'];
        foreach ($keywords as $keyword) {
            $sql = preg_replace('/\b' . $keyword . '\b/i', "\n" . $keyword, $sql);
        }

        return trim($sql);
    }

    /**
     * Log a query to the SQL history
     */
    public function logQuery($sql, $operationType = 'FPL Operation')
    {
        try {
            SQLHistory::create([
                'sql_command' => trim($sql),
                'operation_type' => $operationType,
                'success' => true,
                'message' => 'Query logged from FPL operation',
                'execution_time' => 0,
                'affected_rows' => 0,
                'executed_at' => now()
            ]);
        } catch (\Exception $e) {
            Log::warning('Failed to log query: ' . $e->getMessage());
        }
    }
}
