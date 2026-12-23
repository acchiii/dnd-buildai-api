<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Throwable;

class NotificationController extends Controller
{
    
    public function createNotification(Request $request){

    
    try{

    $validated = $request->validate([
        'user_id' => 'nullable|integer|exists:users,user_id',
        'project_id' => 'nullable|integer|exists:projects,project_id',
        'notification_title' => 'required|string',
        'notification_message' => 'required|string',
        'notification_type' => 'required|string|max:50', // Category, such as inquiry status, quotation update, contract update, or schedule alert
        'is_read' => 'sometimes|boolean',

    ]);

    $notif = Notification::create($validated);

     return response()->json([
            'status'=> 200,
            'message'=> 'Notification created.',
            'data'=> $notif
        ]);
  } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    }
    public function updateNotification(Request $request, $notification_id){

    
    try{


    $validated = $request->validate([
        'user_id' => 'nullable|integer|exists:users,user_id',
        'project_id' => 'nullable|integer|exists:projects,project_id',
        'notification_title' => 'required|string',
        'notification_message' => 'required|string',
        'notification_type' => 'required|string|max:50', // Category, such as inquiry status, quotation update, contract update, or schedule alert
        'is_read' => 'sometimes|boolean',

    ]);

    $notif = Notification::findOrFail($notification_id);
    $notif->update($validated);

     return response()->json([
            'status'=> 200,
            'message'=> 'Notification created.',
            'data'=> $notif
        ]);
  } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    }

    public function getNotifications($user_id){

    try{
        $notif = Notification::where('user_id', $user_id)->get();
         return response()->json([
            'status'=> 200,
            'message'=> 'Notification created.',
            'data'=> $notif
        ]);
  } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    }
    public function deleteNotification($notification_id){

    try{
        $notif = Notification::findOrFail( $notification_id);
        $notif->delete();
         return response()->json([
            'status'=> 200,
            'message'=> 'Notification deleted.',
            'data'=> $notif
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
