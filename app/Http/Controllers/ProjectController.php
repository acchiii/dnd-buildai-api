<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class ProjectController extends Controller
{
  
    public function getProjects($user_id){

    try{

    $projects = Project::where('user_id', $user_id)->get();

    return response()->json([
        'status' => $projects->isNotEmpty() ? 200:404,
        'message' => $projects->isNotEmpty() ? 'OK':'Empty', 
        'data' => $projects
    ]);

    }catch(Throwable $err){
        return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
    ]);
    }
    }

    
    
public function createProject(Request $request)
{
    try {
        $validated = $request->validate([
            'inquiry_id' => 'required|integer|exists:inquiries,inquiry_id',
            'user_id' => 'required|integer|exists:users,user_id',
            'details' => 'required|string',
            'visualization_path' => 'required|string',
            'project_status' => ['required','string', Rule::in(['Ongoing',
                'Completed',
                'Cancelled',
                ])],
            'date_started' => 'nullable|date'
        ]);

        $project = Project::create($validated);

        return response()->json([
            'status' => 200,
            'message' => 'Project created successfully.',
            'data' => $project
        ], 201);

    } catch (Throwable $e) {
        return response()->json([
            'status' => 404,
            'message' => config('app.debug') ? $e->getMessage() : null,
            // 'error' => config('app.debug') ? $e->getMessage() : null,
            'data' => []
        ], 500);
    }
}



    
    public function updateProject(Request $request,  $project_id)
    {
         try{
         $validated = $request->validate([
            'details' => 'required|string',
            'visualization_path' => 'required|string',
            'project_status' => 'required|string',
            'date_started' => 'nullable|date'
        ]);

        $update = Project::findOrFail($project_id);
        $update->update($validated);
        return response()->json([
            'status'=> 200,
            'message' => 'Project info updated.',
            'data' => $update
        ]);
        
        }catch(Throwable $err){
             return response()->json([
            'status'=> 404,
            'message' => $err->getMessage(),
            'data' => ['Err']
        ]);
        
        }
    }

    
    public function deleteProject($project_id)
    {
        
    try{

    $project = Project::findOrFail($project_id);

    $project->delete();

     return response()->json([
            'status'=> 200,
            'message' => 'Supplier deleted.',
            'data' => $project
        ]);
        
        }catch(Throwable $err){
             return response()->json([
            'status'=> 404,
            'message' => $err->getMessage(),
            'data' => ['Err']
        ]);
        }
    }
}
