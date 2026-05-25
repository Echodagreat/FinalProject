<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('members',   MemberController::class);
    Route::resource('payments',  PaymentController::class)->except(['edit', 'update']);
    Route::resource('trainers',  TrainerController::class);
    Route::resource('schedules', ScheduleController::class)->except(['show']);
    Route::resource('equipment', EquipmentController::class)->except(['show']);
    Route::get('/reports',       [ReportController::class, 'index'])->name('reports.index');
    Route::post('/trainers/{trainer}/assign', [TrainerController::class, 'assignMember'])
         ->name('trainers.assign');
    // admin pages only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
