<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Client\ClientDashboardController;
use App\Http\Controllers\Freelancer\FreelancerDashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/freelancer/{user}/portfolio', function (\App\Models\User $user) {
    $portfolios = $user->portfolios()->latest()->get();
    return view('public.freelancer-profile', compact('user', 'portfolios'));
})->name('freelancer.public-profile');

// Generic dashboard
Route::get('/dashboard', function () {
    return match(auth()->user()->role) {
        'admin'      => redirect()->route('admin.dashboard'),
        'client'     => redirect()->route('client.dashboard'),
        'freelancer' => redirect()->route('freelancer.dashboard'),
        default      => redirect('/'),
    };
})->middleware(['auth'])->name('dashboard');

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::get('/users',              [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}',       [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit',  [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}',       [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}',    [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Jobs
    Route::get('/jobs',               [\App\Http\Controllers\Admin\JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job}',         [\App\Http\Controllers\Admin\JobController::class, 'show'])->name('jobs.show');
    Route::delete('/jobs/{job}',      [\App\Http\Controllers\Admin\JobController::class, 'destroy'])->name('jobs.destroy');

    // Reports
    Route::get('/reports',            [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports');
    Route::get('/reports/pdf',        [\App\Http\Controllers\PdfController::class, 'adminReport'])->name('reports.pdf');
});

// Client routes
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');
    Route::resource('jobs', \App\Http\Controllers\Client\JobController::class);
    Route::post('jobs/{job}/applications/{application}/accept', [\App\Http\Controllers\Client\JobController::class, 'acceptApplication'])->name('jobs.accept');
    Route::post('jobs/{job}/applications/{application}/reject', [\App\Http\Controllers\Client\JobController::class, 'rejectApplication'])->name('jobs.reject');
    Route::get('jobs/{job}/contract', [\App\Http\Controllers\PdfController::class, 'jobContract'])->name('jobs.contract');
    Route::get('freelancers', [\App\Http\Controllers\Client\FreelancerController::class, 'index'])->name('freelancers.index');
});

// Freelancer routes
Route::middleware(['auth', 'role:freelancer'])->prefix('freelancer')->name('freelancer.')->group(function () {
    Route::get('/dashboard', [FreelancerDashboardController::class, 'index'])->name('dashboard');
    Route::get('jobs',             [\App\Http\Controllers\Freelancer\JobController::class, 'index'])->name('jobs.index');
    Route::get('jobs/{job}',       [\App\Http\Controllers\Freelancer\JobController::class, 'show'])->name('jobs.show');
    Route::post('jobs/{job}/apply', [\App\Http\Controllers\Freelancer\ApplicationController::class, 'store'])->name('jobs.apply');
    Route::get('my-applications',  [\App\Http\Controllers\Freelancer\ApplicationController::class, 'index'])->name('applications.index');
    Route::resource('portfolio', \App\Http\Controllers\Freelancer\PortfolioController::class);
    Route::get('resume', [\App\Http\Controllers\PdfController::class, 'freelancerResume'])->name('resume');
    Route::get('applications/{application}/summary', [\App\Http\Controllers\PdfController::class, 'applicationSummary'])->name('applications.summary');
    Route::get('profile/edit',  [\App\Http\Controllers\Freelancer\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile',       [\App\Http\Controllers\Freelancer\ProfileController::class, 'update'])->name('profile.update');

});

// Profile routes 
Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';