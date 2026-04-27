// routes/web.php
<?php

use App\Http\Controllers\Client\PageController;
use App\Http\Controllers\Client\BookingController as ClientBookingController;
use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

// Routes publiques

// routes/web.php
use App\Http\Controllers\Client\ClientPageController;  // Mettez à jour

Route::get('/', [ClientPageController::class, 'home'])->name('home');
Route::get('/cars', [PageController::class, 'cars'])->name('cars.index');
Route::get('/cars/{car}', [PageController::class, 'show'])->name('cars.show');

// Routes protégées (authentification requise)
Route::middleware(['auth'])->group(function () {
    // Profil utilisateur
    Route::get('/profile', [PageController::class, 'profile'])->name('profile');
    
    // Réservations
    Route::get('/bookings', [ClientBookingController::class, 'myBookings'])->name('bookings.index');
    Route::get('/cars/{car}/book', [ClientBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [ClientBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}/confirmation', [ClientBookingController::class, 'confirmation'])->name('bookings.confirmation');
    Route::patch('/bookings/{booking}/cancel', [ClientBookingController::class, 'cancel'])->name('bookings.cancel');
    
    // Routes Admin
        Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('cars', CarController::class);
    });
});

// Routes d'authentification (générées automatiquement par Jetstream)
