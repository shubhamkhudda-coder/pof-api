<?php

use Illuminate\Support\Facades\Route;

Route::get('/games', function () {
    return response()->json([
        [
            'id' => 1,
            'name' => 'SADAR BAZAR'
        ]
    ]);
});