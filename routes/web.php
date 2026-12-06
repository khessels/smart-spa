<?php
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['web', 'language']], function () {
    Route::get('/', function () {
        return view('welcome', ['page' => 'welcome']);
    })->name('welcome');

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->middleware('auth')
        ->name('logout');

    //Route::get('/{page}', [RedirectController::class, 'page'])->name('page.redirect');
});