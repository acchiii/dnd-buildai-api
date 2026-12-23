<?php

namespace App\Http\Controllers;

use App\Models\ProgressLog;
use Illuminate\Http\Request;
use Throwable;

class ProgressLogController extends Controller
{

public function createProgress(Request $request){

try{
    $validate = $request->validate([
        'project_id' => 'required|integer|exists:projects,project_id',
        'progress_notes' => 'required|string',
        'percent_complete' => 'required|numeric|min:0|max:100',
        'photo_path' => 'sometimes|string',
    ]);

    $progress = ProgressLog::create($validate);

         return response()->json([
            'status'=> 200,
            'message'=> 'Log created.',
            'data'=> $progress
        ]);
  } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
}

public function updateProgress(Request $request, $progress_id){

try{
    $validate = $request->validate([
        // 'project_id' => 'required|numeric|exists:projects,project_id',
        'progress_notes' => 'required|string',
        'percent_complete' => 'required|numeric|min:0|max:100',
        'photo_path' => 'sometimes|string',
    ]);

    $progress = ProgressLog::findOrFail($progress_id);
    $progress->update($validate);

         return response()->json([
            'status'=> 200,
            'message'=> 'Log updated.',
            'data'=> $progress
        ]);
  } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
}

public function getProgress($project_id){

try{

$progress = ProgressLog::where('project_id',$project_id)->get();

     return response()->json([
            'status'=> 200,
            'message'=> 'Progress retrieved.',
            'data'=> $progress
        ]);
     } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
}
public function deleteProgress($progress_id){

try{

$progress = ProgressLog::findOrFail($progress_id);

$progress->delete();
     return response()->json([
            'status'=> 200,
            'message'=> 'Progress deleted.',
            'data'=> $progress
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
