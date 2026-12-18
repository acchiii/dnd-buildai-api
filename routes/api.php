
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ProjectController;

Route::get('/', function(){
    return view('api');
});

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// Inquiry
Route::post('/inquiry', [InquiryController::class, 'submit']);

//Projects
Route::post('/project', [ProjectController::class, 'create']);



// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
});
