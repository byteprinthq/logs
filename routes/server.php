<?php

use Illuminate\Support\Facades\Route;
use Logs\LogsController;
use Logs\SharesController;
use Logs\Speak;

// /api/client/servers/{server}/extensions/logs. The panel lets every person of a server through: each action checks its own rights.
Route::middleware(Speak::class)->group(function (): void {
    Route::get('/', [LogsController::class, 'index']);
    Route::get('/read', [LogsController::class, 'read'])->middleware('throttle:120,1,logsx-read');
    Route::get('/find', [LogsController::class, 'find'])->middleware('throttle:40,1,logsx-find');
    Route::get('/check', [LogsController::class, 'check'])->middleware('throttle:40,1,logsx-check');
    Route::get('/shares', [SharesController::class, 'index']);
    Route::post('/shares', [SharesController::class, 'preview'])->middleware('throttle:30,1,logsx-preview');
    Route::post('/shares/{share}/open', [SharesController::class, 'open'])->whereNumber('share');
    Route::post('/shares/{share}/send', [SharesController::class, 'send'])->whereNumber('share')->middleware('throttle:6,1,logsx-send');
    Route::delete('/shares/{share}', [SharesController::class, 'withdraw'])->whereNumber('share')->middleware('throttle:30,1,logsx-withdraw');
});
