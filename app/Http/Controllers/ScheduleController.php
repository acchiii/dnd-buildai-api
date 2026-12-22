<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Throwable;

class ScheduleController extends Controller
{
    public function createSchedule(Request $request){
        try{

        $validated = $request->validate([
        'project_id' => 'required|numeric|exists:projects,project_id',
        'milestone' => 'required|string|max:150',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        $schedule = Schedule::create($validated);

         return response()->json([
            'status'=> 200,
            'message' => 'Schedule added.',
            'data' => $schedule
        ]);
        
        }catch(Throwable $err){
             return response()->json([
            'status'=> 404,
            'message' => $err->getMessage(),
            'data' => ['Err']
        ]);
    }
}
    public function updateSchedule(Request $request, $project_id){
        try{

        $validated = $request->validate([
        // 'project_id' => 'required|numeric|exists:projects,project_id',
        'milestone' => 'required|string|max:150',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        $schedule = Schedule::findOrFail($project_id);
        $schedule->update($validated);

         return response()->json([
            'status'=> 200,
            'message' => 'Schedule updated.',
            'data' => $schedule
        ]);
        
        }catch(Throwable $err){
             return response()->json([
            'status'=> 404,
            'message' => $err->getMessage(),
            'data' => ['Err']
        ]);
    }
}

public function deleteSchedule($schedule_id){

try {

$schedule = Schedule::findOrFail($schedule_id);

$schedule->delete();

return response()->json([
            'status'=> 200,
            'message' => 'Schedule deleted.',
            'data' => $schedule
        ]);
      } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
}


public function getSchedule($project_id){
    try{

    $schedule = Schedule::where('project_id', $project_id)->get();

return response()->json([
            'status'=> 200,
            'message' => 'Schedule retrieved.',
            'data' => $schedule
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