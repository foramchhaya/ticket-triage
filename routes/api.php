<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::prefix('api')->group(function () {
    Route::get('/tickets', [TicketController::class, 'index']);
    Route::post('/tickets', [TicketController::class, 'store']);
    Route::get('/tickets/{ticket}', [TicketController::class, 'show']);
    Route::patch('/tickets/{ticket}', [TicketController::class, 'update']);

    // Rate-limited AI classification endpoint
    Route::post('/tickets/{ticket}/classify', [TicketController::class, 'classify'])
        ->middleware('throttle:ai');

    Route::get('/stats', [TicketController::class, 'stats']);
});
