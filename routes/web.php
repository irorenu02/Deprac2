
<?php

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Protected application pages
Route::middleware('auth')->group(function () {

    // Equipment CRUD
    Route::resource('equipment', EquipmentController::class);

    // Equipment Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    // PDF Export
    Route::get('/reports/pdf', [ReportController::class, 'pdf'])
        ->name('reports.pdf');

    // Excel Export
    Route::get('/reports/excel', [ReportController::class, 'excel'])
        ->name('reports.excel');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
