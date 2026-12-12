<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\BillLineItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemDescriptionController;
use App\Http\Controllers\ManualBillController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/bills/create', [BillController::class, 'create'])->name('bills.create');
    Route::post('/bills', [BillController::class, 'store'])->name('bills.store');
    Route::get('/bills/{bill}/edit', [BillController::class, 'edit'])->name('bills.edit');
    Route::get('/bills/{bill}/print', [BillController::class, 'print'])->name('bills.print');
    Route::get('/bills/{bill}/pdf', [BillController::class, 'pdf'])->name('bills.pdf');
    Route::get('/bills/{bill}/lookup', [BillController::class, 'lookup'])->name('bills.lookup');

    Route::post('/bills/{bill}/lines', [BillLineItemController::class, 'store'])->name('bills.lines.store');
    Route::delete('/bills/{bill}/lines/{lineItem}', [BillLineItemController::class, 'destroy'])
        ->scopeBindings()
        ->name('bills.lines.destroy');

    Route::get('/api/item-descriptions/autocomplete', [ItemDescriptionController::class, 'autocomplete'])
        ->name('item-descriptions.autocomplete');

    Route::get('/manual-bill', [ManualBillController::class, 'show'])->name('manual-bill.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/item-descriptions', [ItemDescriptionController::class, 'index'])->name('item-descriptions.index');
    Route::get('/item-descriptions/data', [ItemDescriptionController::class, 'data'])->name('item-descriptions.data');
    Route::get('/item-descriptions/create', [ItemDescriptionController::class, 'create'])->name('item-descriptions.create');
    Route::post('/item-descriptions', [ItemDescriptionController::class, 'store'])->name('item-descriptions.store');
    Route::get('/item-descriptions/{itemNo}/edit', [ItemDescriptionController::class, 'edit'])->name('item-descriptions.edit');
    Route::put('/item-descriptions/{itemNo}', [ItemDescriptionController::class, 'update'])->name('item-descriptions.update');

    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
});

require __DIR__.'/auth.php';