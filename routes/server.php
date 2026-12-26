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
    Route::post('/inspect', [LogsController::class, 'inspect'])->middleware('throttle:20,1,logsx-inspect');
    Route::post('/repairs', [LogsController::class, 'repair'])->middleware('throttle:20,1,logsx-repair');
    Route::post('/repairs/{repair}/back', [LogsController::class, 'back'])->where('repair', '[0-9]{1,18}')->middleware('throttle:20,1,logsx-back');
    Route::get('/shares', [SharesController::class, 'index']);
    Route::post('/shares', [SharesController::class, 'preview'])->middleware('throttle:30,1,logsx-preview');
    Route::post('/shares/{share}/open', [SharesController::class, 'open'])->where('share', '[0-9]{1,18}');
    Route::post('/shares/{share}/send', [SharesController::class, 'send'])->where('share', '[0-9]{1,18}')->middleware('throttle:6,1,logsx-send');
    Route::delete('/shares/{share}', [SharesController::class, 'withdraw'])->where('share', '[0-9]{1,18}')->middleware('throttle:30,1,logsx-withdraw');
});
