<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RootAccountController;
use App\Http\Controllers\LinkedAccountController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\SearchController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Routes mapped from original React app navigation
*/

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Export/Import
Route::get('/export', [DashboardController::class, 'export'])->name('export');
Route::post('/import', [DashboardController::class, 'import'])->name('import');

// Search
Route::get('/search', [SearchController::class, 'search'])->name('search');

// Root Accounts CRUD
Route::resource('accounts', RootAccountController::class);

// Linked Accounts (nested under root accounts)
Route::post('/accounts/{account}/linked', [LinkedAccountController::class, 'store'])->name('linked.store');
Route::put('/linked/{linked}', [LinkedAccountController::class, 'update'])->name('linked.update');
Route::delete('/linked/{linked}', [LinkedAccountController::class, 'destroy'])->name('linked.destroy');

// Todos (nested under root accounts)
Route::post('/accounts/{account}/todos', [TodoController::class, 'store'])->name('todos.store');
Route::put('/todos/{todo}', [TodoController::class, 'update'])->name('todos.update');
Route::post('/todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');
