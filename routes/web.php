<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortfolioItemController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServiceRequestController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik TechCare (Pengunjung / Calon Pelanggan)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/layanan', [PublicSiteController::class, 'services'])->name('services.index');
Route::get('/layanan/{slug}', [PublicSiteController::class, 'serviceDetail'])->name('services.show');
Route::get('/harga', [PublicSiteController::class, 'pricing'])->name('pricing');
Route::get('/portofolio', [PublicSiteController::class, 'portfolio'])->name('portfolio.index');
Route::get('/portofolio/{slug}', [PublicSiteController::class, 'portfolioDetail'])->name('portfolio.show');
Route::get('/kontak', [PublicSiteController::class, 'contact'])->name('contact');
Route::get('/cari', [PublicSiteController::class, 'search'])->name('search');
Route::get('/cari/saran', [PublicSiteController::class, 'searchSuggestions'])->name('search.suggestions');

// Formulir Booking Servis & Pelacakan Status Booking
Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/konfirmasi/{bookingCode}', [BookingController::class, 'confirmation'])->name('booking.confirmation');
Route::get('/cek-booking', [BookingController::class, 'track'])->name('booking.track');

/*
|--------------------------------------------------------------------------
| Autentikasi & Panel Dashboard Admin TechCare
|--------------------------------------------------------------------------
*/
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    // Login & Logout Admin
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Area Terlindungi Middleware Autentikasi Admin
    Route::middleware(['admin.auth'])->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD Kategori Layanan
        Route::resource('categories', ServiceCategoryController::class)->except(['show']);

        // CRUD Layanan Servis
        Route::resource('services', ServiceController::class)->except(['show']);

        // CRUD Portofolio Pekerjaan
        Route::resource('portfolios', PortfolioItemController::class)->except(['show']);

        // Manajemen Permintaan Servis
        Route::get('/service-requests', [ServiceRequestController::class, 'index'])->name('service-requests.index');
        Route::get('/service-requests/{serviceRequest}', [ServiceRequestController::class, 'show'])->name('service-requests.show');
        Route::patch('/service-requests/{serviceRequest}/status', [ServiceRequestController::class, 'updateStatus'])->name('service-requests.update-status');
        Route::delete('/service-requests/{serviceRequest}', [ServiceRequestController::class, 'destroy'])->name('service-requests.destroy');
    });
});
