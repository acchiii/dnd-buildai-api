
<?php

use App\Http\Controllers\AI\Image360Controller;
use App\Http\Controllers\Image\ImageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\EstimateController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProgressLogController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SupplierController;

Route::get('/', function(){
    return view('api');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'message' => 'DND BuildAI API is running.'
    ]);
});




// inquiry
Route::post('/inquiry', [InquiryController::class, 'createInquiry']);
Route::get('/inquiry/{user_id}', [InquiryController::class, 'getInquiry']);
Route::put('/inquiry/update', [InquiryController::class, 'updateInquiry']);
Route::delete('/inquiry/{inquiry_id}', [InquiryController::class, 'deleteInquiry']);


//Suppliers
Route::post('/supplier', [SupplierController::class, 'createSupplier']);
Route::get('/supplier', [SupplierController::class, 'getSupplier']);
Route::put('/supplier/update', [SupplierController::class, 'updateSupplier']);
Route::delete('/supplier/{supplier_id}', [SupplierController::class, 'deleteSupplier']);

//Mmaterials
Route::post('/material', [MaterialController::class, 'createMaterial']);
Route::get('/material/{supplier_id}', [MaterialController::class, 'getMaterials']);
Route::put('/material/update', [MaterialController::class, 'updateMaterial']);
Route::delete('/material/{material_id}', [MaterialController::class, 'deleteMaterial']);


//estimations
Route::post('/estimate', [EstimateController::class, 'createEstimation']);
Route::get('/estimate/{project_id}', [EstimateController::class, 'getEstimation']);
Route::put('/estimate/update', [EstimateController::class, 'updateEstimation']);
Route::delete('/estimate/{estimate_id}', [EstimateController::class, 'deleteEstimation']);

//Projects
Route::post('/project', [ProjectController::class, 'createProject']);
Route::get('/project/{user_id}', [ProjectController::class, 'getProjects']);
Route::put('/project/update', [ProjectController::class, 'updateProject']);
Route::delete('/project/{project_id}', [ProjectController::class, 'deleteProject']);

//Quotations
Route::post('/quotation', [QuotationController::class, 'createQuotation']);
Route::get('/quotation/{project_id}', [QuotationController::class, 'getQuotations']);
Route::put('/quotation/update', [QuotationController::class, 'updateQuotation']);
Route::delete('/quotation/{quotation_id}', [QuotationController::class, 'deleteQuotation']);

//contrata
Route::post('/contract', [ContractController::class, 'createContract']);
Route::get('/contract/{quotation_id}', [ContractController::class, 'getContract']);
Route::put('/contract/update', [ContractController::class, 'updateContract']);
Route::delete('/contract/{contract_id}', [ContractController::class, 'deleteContract']);

// Sched
Route::post('/schedule', [ScheduleController::class, 'createSchedule']);
Route::get('/schedule/{project_id}', [ScheduleController::class, 'getSchedule']);
Route::put('/schedule/update', [ScheduleController::class, 'updateSchedule']);
Route::delete('/schedule/{schedule_id}', [ScheduleController::class, 'deleteSchedule']);

// Sched
Route::post('/progress', [ProgressLogController::class, 'createProgress']);
Route::get('/progress/{project_id}', [ProgressLogController::class, 'getProgress']);
Route::put('/progress/update', [ProgressLogController::class, 'updateProgress']);
Route::delete('/progress/{progress_id}', [ProgressLogController::class, 'deleteProgress']);

// Notif
Route::post('/notification', [NotificationController::class, 'createNotification']);
Route::get('/notification/{user_id}', [NotificationController::class, 'getNotifications']);
Route::put('/notification/update', [NotificationController::class, 'updateNotification']);
Route::delete('/notification/{notification_id}', [NotificationController::class, 'deleteNotification']);

// Notif
Route::post('/feedback', [FeedbackController::class, 'createFeedback']);
Route::get('/feedback/{user_id}', [FeedbackController::class, 'getFeedbacks']);
Route::put('/feedback/update', [FeedbackController::class, 'updateFeedback']);
Route::delete('/feedback/{feedback_id}', [FeedbackController::class, 'deleteFeedback']);

// image
Route::post('/image', [ImageController::class, 'storeImage']);
Route::get('/image/base64', [ImageController::class, 'base64Image']);
Route::get('/image/load', [ImageController::class, 'loadImage']);
Route::delete('/image/delete', [ImageController::class, 'deleteImage']);

// generate 360 image  
Route::post('/ai/generate', [Image360Controller::class, 'generateImage']);

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
});
