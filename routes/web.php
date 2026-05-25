<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CostCenterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\FirstAccessController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuickExpenseController;
use App\Http\Controllers\TravelExpenseController;
use App\Http\Controllers\TravelRequestController;
use App\Http\Controllers\TravelerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/primeiro-acesso', [FirstAccessController::class, 'create'])->name('first-access.create');
    Route::get('/primeiro-acesso/cpf', [FirstAccessController::class, 'checkDocument'])->name('first-access.check-document');
    Route::post('/primeiro-acesso', [FirstAccessController::class, 'store'])->name('first-access.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/ajuda', HelpController::class)->name('help');
    Route::get('/despesas/nova', [QuickExpenseController::class, 'create'])->name('expenses.quick-create');
    Route::post('/despesas/nova', [QuickExpenseController::class, 'store'])->name('expenses.quick-store');
    Route::get('/despesas/qr-code', [QuickExpenseController::class, 'qr'])->name('expenses.qr-code');

    Route::resource('companies', CompanyController::class);
    Route::resource('cost-centers', CostCenterController::class);
    Route::resource('expense-categories', ExpenseCategoryController::class);
    Route::resource('travelers', TravelerController::class)->except(['show', 'destroy']);
    Route::post('travelers/{traveler}/approve', [TravelerController::class, 'approve'])->name('travelers.approve');
    Route::post('travelers/{traveler}/reject', [TravelerController::class, 'reject'])->name('travelers.reject');
    Route::resource('travels', TravelRequestController::class);

    Route::post('travels/{travel}/submit', [TravelRequestController::class, 'submit'])->name('travels.submit');
    Route::post('travels/{travel}/approve', [TravelRequestController::class, 'approve'])->name('travels.approve');
    Route::post('travels/{travel}/start-accounting', [TravelRequestController::class, 'startAccounting'])->name('travels.start-accounting');
    Route::post('travels/{travel}/finish', [TravelRequestController::class, 'finish'])->name('travels.finish');

    Route::get('travels/{travel}/expenses/create', [TravelExpenseController::class, 'create'])->name('travels.expenses.create');
    Route::post('travels/{travel}/expenses', [TravelExpenseController::class, 'store'])->name('travels.expenses.store');
    Route::get('travels/{travel}/expenses/{expense}/edit', [TravelExpenseController::class, 'edit'])->name('travels.expenses.edit');
    Route::put('travels/{travel}/expenses/{expense}', [TravelExpenseController::class, 'update'])->name('travels.expenses.update');
    Route::delete('travels/{travel}/expenses/{expense}', [TravelExpenseController::class, 'destroy'])->name('travels.expenses.destroy');
});

require __DIR__.'/auth.php';
