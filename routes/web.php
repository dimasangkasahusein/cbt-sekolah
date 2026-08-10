<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::resource('classes', ClassController::class)->except(['show']);
    Route::patch('classes/{class}/activate', [ClassController::class, 'activate'])->name('classes.activate');

    Route::resource('subjects', SubjectController::class)->except(['show']);
    Route::patch('subjects/{subject}/activate', [SubjectController::class, 'activate'])->name('subjects.activate');

    Route::resource('students', StudentController::class)->except(['show']);
    Route::patch('students/{student}/activate', [StudentController::class, 'activate'])->name('students.activate');

    Route::resource('teachers', TeacherController::class)->except(['show']);
    Route::patch('teachers/{teacher}/activate', [TeacherController::class, 'activate'])->name('teachers.activate');
});

Route::get('/dashboard/admin', function () {
    return view('dashboard.admin');
})->middleware(['auth', 'role:admin'])->name('dashboard.admin');

Route::get('/dashboard/guru', function () {
    return view('dashboard.guru');
})->middleware(['auth', 'role:guru'])->name('dashboard.guru');

Route::get('/dashboard/siswa', function () {
    return view('dashboard.siswa');
})->middleware(['auth', 'role:siswa'])->name('dashboard.siswa');

// Atau bisa juga buat satu controller DashboardController

require __DIR__.'/auth.php';
