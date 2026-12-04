
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TourGuideController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/tour-guides', [TourGuideController::class, 'index'])
    ->name('guides.index');

Route::get('/tour-guides/{id}', [TourGuideController::class, 'show'])
    ->name('guides.show');

Route::get('/tour-guides/{guideId}/book', [BookingController::class, 'create'])
    ->name('bookings.create');

Route::post('/tour-guides/{guideId}/book', [BookingController::class, 'store'])
    ->name('bookings.store');

Route::get('/admin/dashboard', [AdminController::class, 'index'])
    ->name('admin.dashboard');

Route::get('/admin/tour-guides', [AdminController::class, 'tourGuides'])
    ->name('admin.tour-guides.index');

Route::get('/admin/tour-guides/create', [AdminController::class, 'createTourGuide'])
    ->name('admin.tour-guides.create');

Route::post('/admin/tour-guides', [AdminController::class, 'storeTourGuide'])
    ->name('admin.tour-guides.store');

Route::get('/admin/tour-guides/{id}/edit', [AdminController::class, 'editTourGuide'])
    ->name('admin.tour-guides.edit');

Route::put('/admin/tour-guides/{id}', [AdminController::class, 'updateTourGuide'])
    ->name('admin.tour-guides.update');

Route::patch('/admin/bookings/{id}/confirm', [AdminController::class, 'confirmBooking'])
    ->name('admin.bookings.confirm');

Route::patch('/admin/bookings/{id}/cancel', [AdminController::class, 'cancelBooking'])
    ->name('admin.bookings.cancel');

// Delete Tour Guide
Route::delete('/admin/tour-guides/{id}', [AdminController::class, 'deleteTourGuide'])
    ->name('admin.tour-guides.delete');