<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function getProjectList($user_id){

    $projects = Project::where('user_id', $user_id)->get();

    return response()->json([
        'status' => $projects->isNotEmpty() ? 200:404,
        'message' => $projects->isNotEmpty() ? 'OK':'Empty', 
        'projects' => $projects
    ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'details' => 'required|string',
            'visualization_path' => 'required|string',
            'project_status' => 'required|string',
            'date_started' => 'nullable|date'
        ]);

        $project = Project::create([
            'inquiry_id' => $request->inquiry_id,
            'details' => $validated['details'],
            'visualization_path' => $validated['visualization_path'],
            'project_status' => $validated['project_status'],
            'date_started' => $validated['date_started']

        ]);

        return response()->json([
            'status'=> 200,
            'message'=> 'Project created.',
            'project' => $project
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        //
    }
}
