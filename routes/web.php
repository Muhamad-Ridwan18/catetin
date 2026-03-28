<?php

use App\Http\Controllers\ContributionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\GoalMemberController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
});

Route::get('/partner/join/{token}', [PartnerController::class, 'join'])->name('partner.join');

Route::middleware('auth')->group(function () {
    Route::post('/partner/join/{token}/accept', [PartnerController::class, 'joinAccept'])->name('partner.join.accept');

    Route::prefix('partner')->name('partner.')->group(function () {
        Route::get('/', [PartnerController::class, 'edit'])->name('edit');
        Route::post('/invite', [PartnerController::class, 'store'])->name('invite.store');
        Route::delete('/invite', [PartnerController::class, 'destroyOutgoing'])->name('invite.cancel');
        Route::post('/invites/{partnerInvite}/accept', [PartnerController::class, 'accept'])->name('invites.accept');
        Route::post('/invites/{partnerInvite}/reject', [PartnerController::class, 'reject'])->name('invites.reject');
    });
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/summary', [DashboardController::class, 'summary'])->name('dashboard.summary');

    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

    Route::get('/goals', [GoalController::class, 'index'])->name('goals.index');
    Route::post('/goals', [GoalController::class, 'store'])->name('goals.store');
    Route::get('/goals/{goal}', [GoalController::class, 'show'])->name('goals.show');
    Route::get('/goals/{goal}/data', [GoalController::class, 'data'])->name('goals.data');

    Route::post('/goal-members/{goalMember}/accept', [GoalMemberController::class, 'accept'])->name('goal-members.accept');
    Route::post('/goal-members/{goalMember}/reject', [GoalMemberController::class, 'reject'])->name('goal-members.reject');

    Route::post('/goals/{goal}/contributions', [ContributionController::class, 'store'])->name('goals.contributions.store');
    Route::post('/goals/{goal}/expenses', [ExpenseController::class, 'store'])->name('goals.expenses.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
