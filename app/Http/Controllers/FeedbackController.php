<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Throwable;

class FeedbackController extends Controller
{
    //
    public function createFeedback(Request $request){

    try{

    $validated = $request->validate([
        'inquiry_id' => 'nullable|integer|exists:inquiries,inquiry_id',
        'project_id' => 'nullable|integer|exists:projects,project_id',
        'user_id' => 'required|integer|exists:users,user_id',
        'quotation_id' => 'nullable|integer|exists:quotations,quotation_id',
        'feedback_type' => 'required|string|max:50',
        'feedback_message' => 'required|string',

    ]);

    $feedback = Feedback::create($validated);
          return response()->json([
            'status'=> 200,
            'message'=> 'Feedback created.',
            'data'=> $feedback

        ]);
  } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    
    }
    public function updateFeedback(Request $request, $feedback_id){

    try{

    $validated = $request->validate([
        // 'inquiry_id' => 'nullable|numeric|exists:inquiries,inquiry_id',
        // 'project_id' => 'nullable|numeric|exists:projects,project_id',
        // 'user_id' => 'nullable|numeric|exists:users,user_id',
        'quotation_id' => 'nullable|integer|exists:quotations,quotation_id',
        'feedback_type' => 'required|string|max:50',
        'feedback_message' => 'required|string',

    ]);

    $feedback = Feedback::findOrFail($feedback_id);
    $feedback->update($validated);

          return response()->json([
            'status'=> 200,
            'message'=> 'Feedback created.',
            'data'=> $feedback

        ]);
  } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    
    }

    public function getFeedbacks($user_id){

    try{

    $feedbacks = Feedback::where('user_id', $user_id)->orderBy('date_created','desc')->get();

       return response()->json([
            'status'=> 200,
            'message'=> 'Feedback created.',
            'data'=> $feedbacks

        ]);
  } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    
    }
    public function deleteFeedback($feedback_id){

    try{

    $feedbacks = Feedback::findOrFail($feedback_id);
    $feedbacks->delete();
       return response()->json([
            'status'=> 200,
            'message'=> 'Feedback created.',
            'data'=> $feedbacks

        ]);
  } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    
    }
}
