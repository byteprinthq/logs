<?php

use Illuminate\Support\Facades\Route;
use Logs\AdminController;
use Logs\Speak;

// /api/admin/extensions/logs. Administrators only, that is what this area of the panel checks.
Route::middleware(Speak::class)->group(function (): void {
    Route::get('/', [AdminController::class, 'index']);
    Route::post('/{sent}', [AdminController::class, 'retry'])->whereNumber('sent')->middleware('throttle:20,1,logsx-retry');
});
