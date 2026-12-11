<?php

use App\Http\Controllers\Artist\PortfolioController;
use App\Http\Controllers\Artist\ServiceController as ArtistServiceController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderFileController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReviewController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

// ---------- publik
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/explore', [PublicController::class, 'explore'])->name('explore');
Route::get('/services/{service}', [PublicController::class, 'service'])->name('services.show');
Route::get('/artists/{user:username}', [PublicController::class, 'artist'])->name('artists.show');

// webhook Midtrans (tanpa login & tanpa CSRF)
Route::post('/midtrans/webhook', [PaymentController::class, 'webhook'])
    ->withoutMiddleware([ValidateCsrfToken::class])->name('midtrans.webhook');

// ---------- wajib login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // order / komisi
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/services/{service}/order', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/services/{service}/order', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/files', [OrderFileController::class, 'store'])->middleware('throttle:20,1')->name('orders.files.store');
    Route::post('/orders/{order}/review', [ReviewController::class, 'store'])->middleware('throttle:10,1')->name('orders.review');
    Route::post('/orders/{order}/{action}', [OrderController::class, 'transition'])
        ->whereIn('action', ['accept', 'reject', 'cancel', 'revision', 'complete', 'refund'])
        ->name('orders.transition');

    // pembayaran (Midtrans)
    Route::post('/orders/{order}/pay', [PaymentController::class, 'start'])->middleware('throttle:10,1')->name('orders.pay');
    Route::get('/orders/{order}/payment/return', [PaymentController::class, 'return'])->name('payments.return');

    // notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::get('/notifications/{id}', [NotificationController::class, 'open'])->name('notifications.open');

    // chat bubble (JSON)
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/start/{user}', [ChatController::class, 'start'])->middleware('throttle:20,1')->name('chat.start');
    Route::get('/chat/{conversation}/messages', [ChatController::class, 'messages'])->name('chat.messages');
    Route::post('/chat/{conversation}/messages', [ChatController::class, 'send'])->middleware('throttle:30,1')->name('chat.send');

    // khusus artist: kelola layanan / paket komisi
    Route::middleware(EnsureRole::class . ':artist')->prefix('artist')->name('artist.')->group(function () {
        Route::resource('services', ArtistServiceController::class)->except('show');

        // portofolio (galeri karya)
        Route::get('portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
        Route::post('portfolio', [PortfolioController::class, 'store'])->middleware('throttle:20,1')->name('portfolio.store');
        Route::delete('portfolio/{portfolio}', [PortfolioController::class, 'destroy'])->name('portfolio.destroy');
    });
});

require __DIR__ . '/auth.php';
