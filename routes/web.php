<?php

use App\Http\Controllers\SqlController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebController::class, 'index']);
Route::get('/dashboard', [WebController::class, 'dashboard']);
Route::get('/repl', [WebController::class, 'repl']);

Route::prefix('api')->group(function () {
    Route::post('/sql/execute', [SqlController::class, 'execute']);
    Route::get('/tables', [SqlController::class, 'getTables']);
    Route::get('/table/{table}', [SqlController::class, 'getTableSchema']);
});