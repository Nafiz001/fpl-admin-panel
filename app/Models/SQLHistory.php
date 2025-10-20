<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SQLHistory extends Model
{
    protected $table = 'sql_histories';

    protected $fillable = [
        'sql_command',
        'operation_type',
        'status',
        'result_message',
        'affected_rows',
        'execution_time',
        'query_result',
        'user_ip',
    ];

    protected $casts = [
        'query_result' => 'array',
        'execution_time' => 'decimal:4',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the operation type with proper formatting
     */
    public function getFormattedOperationTypeAttribute()
    {
        return strtoupper($this->operation_type);
    }

    /**
     * Get status with color coding
     */
    public function getStatusColorAttribute()
    {
        return $this->status === 'success' ? 'success' : 'danger';
    }

    /**
     * Scope for recent queries
     */
    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Scope for successful queries
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    /**
     * Scope for failed queries
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'error');
    }

    /**
     * Scope for specific operation types
     */
    public function scopeOperationType($query, $type)
    {
        return $query->where('operation_type', $type);
    }
}
