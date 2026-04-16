<?php

use App\Http\Controllers\CommitteeMemberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('reports', ReportController::class)
        ->only(['index', 'create', 'store', 'show']);
    Route::post('reports/{report}/messages', [ReportController::class, 'storeMessage'])->name('reports.messages.store');
    Route::patch('reports/{report}/status', [ReportController::class, 'updateStatus'])->name('reports.status.update');
    Route::patch('reports/{report}/assignment', [ReportController::class, 'updateAssignment'])->name('reports.assignment.update');

    Route::get('committee-members', [CommitteeMemberController::class, 'index'])->name('committee-members.index');
    Route::post('committee-members', [CommitteeMemberController::class, 'store'])->name('committee-members.store');
    Route::patch('committee-members/{committeeMember}', [CommitteeMemberController::class, 'update'])->name('committee-members.update');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
});

require __DIR__.'/auth.php';
