<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegistryController;

// Registry Sync (dari Sistem 2)
Route::post('/registry/sync', [RegistryController::class, 'sync']);
Route::get('/registry/check/{nina}', [RegistryController::class, 'check']);

// Verify NINA (dari Sistem 1)
Route::post('/verify/nina', [RegistryController::class, 'verifyNina']);

// Revoke NINA (dari Sistem 2)
Route::post('/registry/revoke/{nina}', [RegistryController::class, 'revoke']);
