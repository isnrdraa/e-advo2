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

    Route::get('reports', [ReportController::class, 'index'])
        ->middleware('can:viewAny,App\\Models\\Report')
        ->name('reports.index');
    Route::get('reports/create', [ReportController::class, 'create'])
        ->middleware('can:create,App\\Models\\Report')
        ->name('reports.create');
    Route::post('reports', [ReportController::class, 'store'])
        ->middleware('can:create,App\\Models\\Report')
        ->name('reports.store');
    Route::get('reports/{report}', [ReportController::class, 'show'])
        ->middleware('can:view,report')
        ->name('reports.show');
    Route::post('reports/{report}/messages', [ReportController::class, 'storeMessage'])
        ->middleware('can:reply,report')
        ->name('reports.messages.store');
    Route::patch('reports/{report}/status', [ReportController::class, 'updateStatus'])
        ->middleware('can:updateStatus,report')
        ->name('reports.status.update');
    Route::patch('reports/{report}/assignment', [ReportController::class, 'updateAssignment'])
        ->middleware('can:assign,report')
        ->name('reports.assignment.update');
    Route::delete('reports/{report}/attachments/{attachment}', [ReportController::class, 'destroyAttachment'])
        ->middleware('can:view,report')
        ->name('reports.attachments.destroy');
    Route::delete('reports/{report}/message-attachments/{attachment}', [ReportController::class, 'destroyMessageAttachment'])
        ->middleware('can:view,report')
        ->name('reports.message-attachments.destroy');

    Route::get('committee-members', [CommitteeMemberController::class, 'index'])
        ->middleware('can:viewAny,App\\Models\\AdvocacyCommitteeMember')
        ->name('committee-members.index');
    Route::post('committee-members', [CommitteeMemberController::class, 'store'])
        ->middleware('can:create,App\\Models\\AdvocacyCommitteeMember')
        ->name('committee-members.store');
    Route::patch('committee-members/{committeeMember}', [CommitteeMemberController::class, 'update'])
        ->middleware('can:update,committeeMember')
        ->name('committee-members.update');

    Route::get('notifications', [NotificationController::class, 'index'])
        ->middleware('can:viewAny,App\\Models\\Notification')
        ->name('notifications.index');
});

require __DIR__.'/auth.php';
