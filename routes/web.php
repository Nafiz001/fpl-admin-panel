<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DDLController;
use App\Http\Controllers\DMLController;
use App\Http\Controllers\QueryController;
use App\Http\Controllers\FPLController;
use App\Http\Controllers\DataSeederController;
use App\Http\Controllers\TableStructureController;

// Redirect root to FPL dashboard
Route::get('/', function () {
    return redirect()->route('fpl.dashboard');
});

// FPL Routes (Main functionality)
Route::prefix('fpl')->name('fpl.')->group(function () {
    Route::get('/dashboard', [FPLController::class, 'dashboard'])->name('dashboard');
    Route::get('/players', [FPLController::class, 'players'])->name('players');
    Route::get('/player/{id}', [FPLController::class, 'playerDetail'])->name('player.detail');
    Route::get('/teams', [FPLController::class, 'teams'])->name('teams');
    Route::get('/team/{id}', [FPLController::class, 'teamDetail'])->name('team.detail');
    Route::get('/my-team', [FPLController::class, 'myTeam'])->name('my-team');
    Route::post('/save-team', [FPLController::class, 'saveTeam'])->name('save-team');
    Route::get('/fixtures', [FPLController::class, 'fixtures'])->name('fixtures');
    Route::get('/matches', [FPLController::class, 'matches'])->name('matches');
    Route::get('/points', [FPLController::class, 'points'])->name('points');
});

// Data seeding route
Route::post('/seed-database', [DataSeederController::class, 'seedDatabase'])->name('seed-database');

// Admin routes (Database operations)
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/history', [AdminController::class, 'history'])->name('history');

    // AJAX routes
    Route::post('/execute-sql', [AdminController::class, 'executeSQL'])->name('execute-sql');
    Route::get('/table-structure-ajax/{table}', [AdminController::class, 'getTableStructure'])->name('table-structure.ajax');
    Route::get('/tables', [AdminController::class, 'getTables'])->name('tables');
    Route::get('/history/{id}/detail', [AdminController::class, 'getHistoryDetail'])->name('history.detail');

    // Table Structure routes
    Route::prefix('table-structure')->name('table-structure.')->group(function () {
        Route::get('/', [TableStructureController::class, 'index'])->name('index');
        Route::get('/{tableName}', [TableStructureController::class, 'show'])->name('show');
    });

    // DDL Operations (Data Definition Language)
    Route::prefix('ddl')->name('ddl.')->group(function () {
        Route::get('/create-table', [DDLController::class, 'createTable'])->name('create-table');
        Route::post('/create-table', [DDLController::class, 'executeCreateTable'])->name('create-table.execute');

        Route::get('/alter-table', [DDLController::class, 'alterTable'])->name('alter-table');
        Route::post('/alter-table', [DDLController::class, 'executeAlterTable'])->name('alter-table.execute');

        Route::get('/drop-table', [DDLController::class, 'dropTable'])->name('drop-table');
        Route::post('/drop-table', [DDLController::class, 'executeDropTable'])->name('drop-table.execute');

        Route::get('/constraints', [DDLController::class, 'constraints'])->name('constraints');
        Route::post('/constraints', [DDLController::class, 'executeConstraints'])->name('constraints.execute');
    });

    // DML Operations (Data Manipulation Language)
    Route::prefix('dml')->name('dml.')->group(function () {
        Route::get('/insert', [DMLController::class, 'insert'])->name('insert');
        Route::post('/insert', [DMLController::class, 'executeInsert'])->name('insert.execute');

        Route::get('/update', [DMLController::class, 'update'])->name('update');
        Route::post('/update', [DMLController::class, 'executeUpdate'])->name('update.execute');

        Route::get('/delete', [DMLController::class, 'delete'])->name('delete');
        Route::post('/delete', [DMLController::class, 'executeDelete'])->name('delete.execute');
    });

    // Query Operations
    Route::prefix('query')->name('query.')->group(function () {
        Route::get('/select', [QueryController::class, 'select'])->name('select');
        Route::post('/select', [QueryController::class, 'executeSelect'])->name('select.execute');

        Route::get('/joins', [QueryController::class, 'joins'])->name('joins');
        Route::post('/joins', [QueryController::class, 'executeJoins'])->name('joins.execute');

        Route::get('/aggregates', [QueryController::class, 'aggregates'])->name('aggregates');
        Route::post('/aggregates', [QueryController::class, 'executeAggregates'])->name('aggregates.execute');

        Route::get('/subqueries', [QueryController::class, 'subqueries'])->name('subqueries');
        Route::post('/subqueries', [QueryController::class, 'executeSubqueries'])->name('subqueries.execute');

        Route::get('/columns/{tableName}', [QueryController::class, 'getColumns'])->name('columns');
    });

    // Advanced Operations
    Route::prefix('advanced')->name('advanced.')->group(function () {
        Route::get('/views', [QueryController::class, 'views'])->name('views');
        Route::post('/views', [QueryController::class, 'executeViews'])->name('views.execute');

        Route::get('/set-operations', [QueryController::class, 'setOperations'])->name('set-operations');
        Route::post('/set-operations', [QueryController::class, 'executeSetOperations'])->name('set-operations.execute');
    });
});
