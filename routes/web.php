<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\SetLocale;

/*
|--------------------------------------------------------------------------
| DEFAULT REDIRECT
|--------------------------------------------------------------------------
| Mtu akiingia root "/" → aende default language (en)
*/

Route::get('/', function () {
    return redirect('/en');
});


/*
|--------------------------------------------------------------------------
| LANGUAGE ROUTES (URL-BASED)
|--------------------------------------------------------------------------
*/
Route::group([
    'prefix' => '{locale}',
    'where' => ['locale' => 'en|sw'],
    'middleware' => [SetLocale::class],
], function () {

    // HOME
    Route::get('/', function () {
        return view('home');
    })->name('home');

    // PROGRAMS
    Route::get('/programs', function () {
        return view('programs');
    })->name('programs');

    // GALLERY
    Route::get('/gallery', function () {
        return view('gallery');
    })->name('gallery');
});