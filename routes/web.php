<?php

declare(strict_types=1);

use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response('OK', 200);
});

Route::get('/up', function () {
    Event::dispatch(new DiagnosingHealth);

    return response()->json([
        'status' => 'ok',
    ], 200);
});
