<?php

use App\Http\Controllers\Api\TicketTierController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('ticket-tiers', TicketTierController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);

    Route::post('ticket-tiers/{ticketTier}/publish', [TicketTierController::class, 'publish'])
        ->name('ticket-tiers.publish');
});
