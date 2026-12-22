<?php

namespace App\Http\Controllers;

use App\Models\Estimate;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class InquiryController extends Controller
{

public function getInquiry($user_id){
    $inquiry = Inquiry::where('user_id', $user_id)->get();

    return response()->json([
        'status' => $inquiry->isNotEmpty() ? 200:404,
        'message' => $inquiry->isNotEmpty() ? 'OK':'Empty', 
        'data' => $inquiry
    ]);
}
    
    public function createInquiry(Request $request){

    try{
        $validated = $request->validate([
            'user_id' => 'required|numeric|exists:users,user_id',
            'project_type' => 'required|string|max:100',
            'description' => 'nullable|string',
            'preferred_location' => 'required|string|max:100',
            'room_photo_path' => 'required|string|max:255',
            'status' => ['required','string', Rule::in(['Pending',
                'Approved',
                'Declined'])],
            'room_height' => 'nullable|numeric|min:0|max:999.99',
            'room_width' => 'nullable|numeric|min:0|max:999.99',
            // 'room_width' => '',
        ]);

        $inquiry = Inquiry::create([
            'user_id' => $validated['user_id'],
            'project_type' => $validated['project_type'],
            'description' => $validated['description'],
            'preferred_location' => $validated['preferred_location'],
            'room_photo_path' => $validated['room_photo_path'],
            'status' => $validated['status'],
            'room_height' => $validated['room_height'],
            'room_width' => $validated['room_width']
        ]);
        
        return response()->json([
            'status' => 200,
            'message' => "Inquiry Submitted",
            'data' => $inquiry
        ]);

           }catch(Throwable $err){
         return response()->json([
            'status'=> 404,
            'message'=> $err->getMessage(),
            'data'=> []
        ]);
    }
    }

    public function deleteInquiry($inquiry_id){


    try{
        $inquiry = Inquiry::findOrFail($inquiry_id);
        $inquiry->delete();
        return response()->json([
            'status' => 200,
            'message' => "Inquiry with ID: " . $inquiry_id . " is deleted.",
            'data' => $inquiry
        ]);
    } catch (Throwable $err){
        return response()->json([
            'status' => 404,
            'message' => $err->getMessage(),
            'data' => '[\'Error\']'
        ]);
    }

    }
    public function updateInquiry(Request $request, $estimate_id){

    try{
    $validated = $request->validate([
            'project_type' => 'required|string|max:100',
            'description' => 'nullable|string',
            'preferred_location' => 'required|string|max:100',
            'room_photo_path' => 'required|string|max:255',
            'status' => 'required|string',
            'room_height' => 'nullable|numeric|min:0|max:999.99',
            'room_width' => 'nullable|numeric|min:0|max:999.99',
    ]);

    $update = Inquiry::findOrFail($estimate_id);

    $update->update();
     return response()->json([
            'status' => 404,
            'message' => "Inquiry updated.",
            'data' => $update
        ]);
    
     } catch (Throwable $err){
        return response()->json([
            'status' => 404,
            'message' => $err->getMessage(),
            'data' => '[\'Error\']'
        ]);
    }

    }
}
