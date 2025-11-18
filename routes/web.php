<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// ===================================
// PUBLIC ROUTES (semua user bebas akses)
// ===================================
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');


// ===================================
// USER ROUTES (hanya user login & role user)
// ===================================
Route::middleware(['auth', 'isUser'])->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User apply job
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])
        ->name('apply.store');
});


// ===================================
// ADMIN ROUTES
// ===================================
Route::middleware(['auth', 'isAdmin'])->group(function () {

    // Dashboard admin
    Route::get('/admin', fn() => view('admin.dashboard'))->name('admin.dashboard');

    // Admin – Manage Jobs (CRUD penuh)
    Route::resource('admin/jobs', JobController::class);

    // Admin melihat pelamar
    Route::get('admin/jobs/{job}/applicants', [ApplicationController::class, 'index'])
        ->name('admin.applicants.index');

    // Import & Export
    Route::post('admin/jobs/import', [JobController::class, 'import'])->name('jobs.import');
    Route::get('admin/applications/export', [ApplicationController::class, 'export'])->name('applications.export');

    // Tambahkan route PUT bernama sesuai view (compatibilitas dengan nama route lama)
    Route::put('admin/applicants/{application}', [ApplicationController::class, 'update'])
        ->name('admin.applicants.update');

    // CRUD applications admin (resource tanpa index & show)
    Route::resource('admin/applications', ApplicationController::class)->except(['index', 'show']);
    Route::patch('/admin/applications/{application}/status', 
    [ApplicationController::class, 'updateStatus'])
    ->name('admin.applications.updateStatus');

});


// ===================================
// UMUM: user dapat melihat daftar dan detail applications miliknya
// ===================================
Route::resource('applications', ApplicationController::class)
    ->middleware(['auth'])
    ->only(['index', 'show']);


require __DIR__.'/auth.php';
