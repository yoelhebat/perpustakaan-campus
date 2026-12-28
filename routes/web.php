<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\BookRequestController as AdminBookRequestController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookRequestController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', HomeController::class)->name('home');
Route::get('/katalog', [BookController::class, 'index'])->name('books.index');
Route::get('/katalog/{book}', [BookController::class, 'show'])->name('books.show');
Route::get('/usulan-buku', [BookRequestController::class, 'create'])->name('book-requests.create');
Route::post('/usulan-buku', [BookRequestController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('book-requests.store');

// Authentication routes (no public registration)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Admin routes (all protected by auth middleware)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::resource('buku', AdminBookController::class)
        ->parameters(['buku' => 'book'])
        ->names('books')
        ->except(['show']);

    Route::patch('usulan/{bookRequest}/status', [AdminBookRequestController::class, 'updateStatus'])
        ->name('book-requests.update-status');
    Route::resource('usulan', AdminBookRequestController::class)
        ->parameters(['usulan' => 'bookRequest'])
        ->names('book-requests')
        ->except(['show']);

    Route::resource('berita', AdminNewsController::class)
        ->parameters(['berita' => 'news'])
        ->names('news')
        ->except(['show']);

    Route::resource('pengumuman', AdminAnnouncementController::class)
        ->parameters(['pengumuman' => 'announcement'])
        ->names('announcements')
        ->except(['show']);

    Route::resource('program-studi', AdminStudyProgramController::class)
        ->parameters(['program-studi' => 'studyProgram'])
        ->names('study-programs')
        ->except(['show']);

    Route::resource('fasilitas', AdminFacilityController::class)
        ->parameters(['fasilitas' => 'facility'])
        ->names('facilities')
        ->except(['show']);

    Route::get('pengaturan', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');
});
