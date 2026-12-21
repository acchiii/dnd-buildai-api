
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\EstimateController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SupplierController;

Route::get('/', function(){
    return view('api');
});

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// Inquiry
Route::post('/inquiry', [InquiryController::class, 'submit']);
Route::get('/inquiry/{user_id}', [InquiryController::class, 'getInquiries']);


//Suppliers
Route::post('/supplier', [SupplierController::class, 'create']);
Route::get('/supplier', [SupplierController::class, 'getSuppliersList']);


//Materials
Route::post('/material', [MaterialController::class, 'create']);
Route::get('/material/{supplier_id}', [MaterialController::class, 'getMaterialsList']);


//estimations
Route::post('/estimate', [EstimateController::class, 'estimate']);
Route::get('/estimate/{project_id}', [EstimateController::class, 'getEstimation']);

//Projects
Route::post('/project', [ProjectController::class, 'create']);
Route::get('/project/{user_id}', [ProjectController::class, 'getProjectList']);





// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
});
