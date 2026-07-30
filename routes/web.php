<?php

use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', fn () => view('pages.home'))->name('home');
Route::get('/login', fn () => view('pages.login'))->name('login');
Route::view('/gallery', 'pages.home')->name('pages');
Route::get('/booking', fn () => view('pages.booking'))->name('booking');
Route::get('/account', fn () => view('pages.account'))->name('account');

// Admin pages (auth checked client-side via JS)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => view('admin.dashboard'))->name('dashboard');
    Route::get('/bookings', fn () => view('admin.bookings'))->name('bookings');
    Route::get('/event-types', fn () => view('admin.event-types'))->name('event-types');
    Route::get('/decorations', fn () => view('admin.decorations'))->name('decorations');
    Route::get('/day-availability', fn () => view('admin.day-availability'))->name('day-availability');
    Route::get('/wilayas', fn () => view('admin.wilayas'))->name('wilayas');
    Route::get('/daily-limits', fn () => view('admin.daily-limits'))->name('daily-limits');
    Route::get('/pages', fn () => view('admin.pages'))->name('pages');
    Route::get('/header-footer', fn () => view('admin.header-footer'))->name('header-footer');
    Route::get('/home-sections', fn () => view('admin.home-sections'))->name('home-sections');
});

// Language switch
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'fr', 'en'])) {
        session(['lang' => $locale]);
    }
    return back();
})->name('lang.switch');

// Logout
Route::post('/logout', function () {
    session()->invalidate();
    return redirect('/');
})->name('logout');
