<?php

namespace App\Http\Controllers;

use App\Models\Estimate;
use Illuminate\Http\Request;

class EstimateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function estimate(Request $request){

    $validated = $request->validate([
        'materials_list' => 'required|string',
        'estimated_cost' => 'required|numeric|decimal:0,2',
    ]);

     try {

        $estimate = Estimate::create([
            'project_id' => $validated['project_id'],
            'materials_list' => $validated['materials_list'],
            'estimated_cost' => $validated['estimated_cost'],
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Estimate created successfully.',
            'estimate' => $estimate
        ], 201);

    } catch (\Throwable $e) {

        // Log::error('Estimate creation failed: ' . $e->getMessage());

        return response()->json([
            'status' => 404,
            'message' => 'Failed to create estimate.',
            'error' => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
    }

    public function getEstimation($project_id){

    $list = Estimate::where('project_id',$project_id)->get();

      return response()->json([
            'status' => 200,
            'message' => "Estimation saved.",
            'data' => $list
        ]);

    }
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
    public function show(Estimate $estimate)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Estimate $estimate)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Estimate $estimate)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Estimate $estimate)
    {
        //
    }
}
