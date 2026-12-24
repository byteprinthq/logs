<?php

use Illuminate\Support\Facades\Route;
use Logs\GuestController;

// /extensions/logs/<address>. Open to everybody who knows the address. Nobody is signed in here and no cookies are set.
// A shortened or wrong address gets our own page, not the one of the panel.
Route::get('/{key}', [GuestController::class, 'show'])->where('key', '[^/]{1,300}')->withoutMiddleware('web')->middleware('throttle:60,1,logsx-guest');
Route::get('/{key}/raw', [GuestController::class, 'raw'])->where('key', '[^/]{1,300}')->withoutMiddleware('web')->middleware('throttle:60,1,logsx-guest');
