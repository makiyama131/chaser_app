<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// 認証済みユーザー向けのルートグループ
Route::middleware('auth')->group(function () {
    // ダッシュボード
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // プロフィール管理
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 顧客管理 (リソースルート)
    Route::resource('customers', CustomerController::class);

    // 顧客管理 (カスタムルート)
    Route::get('customers/kanban', [CustomerController::class, 'kanban'])->name('customers.kanban');

    // タスク管理
    Route::post('customers/{customer}/tasks', [TaskController::class, 'store'])->name('tasks.store');
});

require __DIR__ . '/auth.php';