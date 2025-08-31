<?php

use Illuminate\Support\Facades\Route;

// Manually include API routes
require base_path('routes/api.php');

Route::get('/{any}', function () {
    return view('app');
})->where('any', '^(?!api).*$');