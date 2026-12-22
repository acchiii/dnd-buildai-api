<?php

namespace App\Http\Controllers;

use App\Models\Estimate;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Throwable;

class EstimateController extends Controller
{
    // CREATE
    public function createEstimation(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|integer|exists:projects,project_id',
            'materials_list' => 'required|string',
            'estimated_cost' => 'required|numeric|decimal:0,2',
        ]);

        try {
            $estimate = Estimate::create($validated);

            return response()->json([
                'status' => 200,
                'message' => 'Estimate created successfully.',
                'data' => $estimate
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'status' => 404,
                'message' => 'Failed to create estimate.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    // READ - GET ALL ESTIMATES BY PROJECT
    public function getEstimation($project_id)
    {
        try{
        $list = Estimate::where('project_id', $project_id)->get();

        return response()->json([
            'status' => 200,
            'message' => 'Estimates retrieved successfully.',
            'data' => $list
        ]);
        }catch(Throwable $err){
         return response()->json([
            'status'=> 404,
            'message'=> $err->getMessage(),
            'data'=> []
        ]);
    }
    }

    // UPDATE
    public function updateEstimation(Request $request, $estimate_id)
    {
        $validated = $request->validate([
            'materials_list' => 'sometimes|required|string',
            'estimated_cost' => 'sometimes|required|numeric|decimal:0,2',
        ]);

        try {
            $estimate = Estimate::findOrFail($estimate_id);

            $estimate->update($validated);

            return response()->json([
                'status' => 200,
                'message' => 'Estimate updated successfully.',
                'data' => $estimate
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 404,
                'message' => 'Estimate not found.'
            ], 404);

        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to update estimate.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    // DELETE
    public function deleteEstimation($estimate_id)
    {
        try {
            $estimate = Estimate::findOrFail($estimate_id);

            $estimate->delete();

            return response()->json([
                'status' => 200,
                'message' => 'Estimate deleted successfully.'
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 404,
                'message' => 'Estimate not found.'
            ], 404);

        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to delete estimate.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}
