<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;

use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| FRONTEND WEBSITE
|--------------------------------------------------------------------------
*/

// HOME
Route::get('/', function () {
    return view('home');
})->name('home');

// ABOUT
Route::get('/about', function () {
    return view('about');
})->name('about');

// GALLERY
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');

// ARTIST
Route::get('/artist', [ArtistController::class, 'index'])->name('artist');

// BOOKING
Route::get('/booking', function () {
    return view('booking');
})->name('booking');

Route::post('/booking', [BookingController::class, 'store'])
    ->name('booking.store');

// NEWS
Route::get('/news', [NewsController::class, 'index'])->name('news');

Route::get('/news/{id}', [NewsController::class, 'show'])
    ->name('news.detail');

// CONTACT
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // BOOKINGS
    Route::resource('bookings', BookingController::class);

    // ARTISTS
    Route::resource('artists', ArtistController::class);

    // GALLERY
    Route::resource('gallery', GalleryController::class);

    // NEWS
    Route::resource('news', NewsController::class);

    // MESSAGES
    Route::get('/messages', [ContactController::class, 'admin'])
        ->name('messages.index');

    Route::delete('/messages/{id}', [ContactController::class, 'destroy'])
        ->name('messages.destroy');

});


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/