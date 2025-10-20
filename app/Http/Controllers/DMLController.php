<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SQLExecutorService;

class DMLController extends Controller
{
    protected $sqlExecutor;

    public function __construct(SQLExecutorService $sqlExecutor)
    {
        $this->sqlExecutor = $sqlExecutor;
    }

    /**
     * Show insert data form
     */
    public function insert()
    {
        $tables = $this->sqlExecutor->getTables();

        // Get columns for all tables
        $tableColumns = [];
        foreach ($tables as $table) {
            $tableColumns[$table['name']] = $this->sqlExecutor->getTableStructure($table['name']);
        }

        return view('admin.dml.insert', compact('tables', 'tableColumns'));
    }

    /**
     * Execute insert SQL
     */
    public function executeInsert(Request $request)
    {
        $request->validate([
            'sql' => 'required|string'
        ]);

        $sql = $request->input('sql');
        $result = $this->sqlExecutor->executeSQL($sql, 'INSERT');

        if ($request->ajax()) {
            return response()->json($result);
        }

        if ($result['success']) {
            return redirect()->route('admin.dml.insert')
                ->with('success', 'Data inserted successfully!');
        } else {
            return redirect()->route('admin.dml.insert')
                ->with('error', $result['message'])
                ->withInput();
        }
    }

    /**
     * Show update data form
     */
    public function update()
    {
        $tables = $this->sqlExecutor->getTables();

        // Get columns for all tables
        $tableColumns = [];
        foreach ($tables as $table) {
            $tableColumns[$table['name']] = $this->sqlExecutor->getTableStructure($table['name']);
        }

        return view('admin.dml.update', compact('tables', 'tableColumns'));
    }

    /**
     * Execute update SQL
     */
    public function executeUpdate(Request $request)
    {
        $request->validate([
            'sql' => 'required|string'
        ]);

        $sql = $request->input('sql');
        $result = $this->sqlExecutor->executeSQL($sql, 'UPDATE');

        if ($request->ajax()) {
            return response()->json($result);
        }

        if ($result['success']) {
            return redirect()->route('admin.dml.update')
                ->with('success', 'Data updated successfully!');
        } else {
            return redirect()->route('admin.dml.update')
                ->with('error', $result['message'])
                ->withInput();
        }
    }

    /**
     * Show delete data form
     */
    public function delete()
    {
        $tables = $this->sqlExecutor->getTables();

        // Get columns for all tables
        $tableColumns = [];
        foreach ($tables as $table) {
            $tableColumns[$table['name']] = $this->sqlExecutor->getTableStructure($table['name']);
        }

        return view('admin.dml.delete', compact('tables', 'tableColumns'));
    }

    /**
     * Execute delete SQL
     */
    public function executeDelete(Request $request)
    {
        $request->validate([
            'sql' => 'required|string'
        ]);

        $sql = $request->input('sql');
        $result = $this->sqlExecutor->executeSQL($sql, 'DELETE');

        if ($request->ajax()) {
            return response()->json($result);
        }

        if ($result['success']) {
            return redirect()->route('admin.dml.delete')
                ->with('success', 'Data deleted successfully!');
        } else {
            return redirect()->route('admin.dml.delete')
                ->with('error', $result['message'])
                ->withInput();
        }
    }
}
