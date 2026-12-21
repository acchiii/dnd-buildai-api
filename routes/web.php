<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('api');
});
Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'message' => 'DND BuildAI API is running.'
    ]);
});