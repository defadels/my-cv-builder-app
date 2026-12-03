<?php

use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [ResumeController::class, 'edit'])->name('dashboard');
    Route::post('dashboard/resume', [ResumeController::class, 'update'])->name('resume.update');
    Route::get('dashboard/resume/photo', [ResumeController::class, 'photo'])->name('resume.photo');
});

require __DIR__.'/settings.php';
