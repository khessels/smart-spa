<?php
use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['web', 'language', 'search.handler']], function () {
    Route::get('/', function () {
        return view('welcome');
    });
    //require __DIR__.'/auth.php';
    Route::get('/{page}', [RedirectController::class, 'page'])->name('page.redirect');    
});