<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class QuotationController extends Controller
{
    
    public function createQuotation(Request $request){
        try{

        $validated = $request->validate([
            'project_id' => 'required|integer|min:1|exists:projects,project_id',
            'quotation_number' => 'required|string|max:50|unique:quotations,quotation_number',
//             'quotation_number' => [
//     'required',
//     'string',
//     'max:255',
//     Rule::unique('quotations', 'quotation_number')
//         ->ignore($quotation->quotation_id, 'quotation_id'),
// ],
            'estimate_id' => 'required|integer|min:1|exists:estimates,estimate_id',
            'labor_cost' => 'required|numeric|min:0|max:99999999.99|decimal:0,2',
            'material_cost' => 'required|numeric|min:0|max:99999999.99|decimal:0,2',
            'other_charges' => 'required|string',
            'total_amount' => 'required|numeric|min:0|max:99999999.99|decimal:0,2',
            'status' => ['required','string', Rule::in(['Pending', 'Accepted', 'Revised'])],
        ]);

        Quotation::create($validated);

        return response()->json([
                'status' => 200,
                'message' => 'Quotation created.',
                'data' => []
            ], 500);
        } catch(Throwable $err) {
            return response()->json([
                'status' => 500,
                'message' => $err->getMessage(),
                'data' => []
            ], 500);
        }
    }

    public function getQuotations($project_id){

    try{
        $quotations = Quotation::where('project_id', $project_id)->get();
         return response()->json([
        'status' => 200,
        'message' =>'OK', 
        'data' => $quotations
         ]);
    }catch (Throwable $err){
         return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
    }
    }

    public function updateQuotation(Request $request, $quotation_id){
        try{

        $quotation = Quotation::findOrFail($quotation_id);

         $validated = $request->validate([
            'project_id' => 'required|integer|min:1|exists:projects,project_id',
            // 'quotation_number' => 'required|string|max:50|unique:quotations,quotation_number',
            'quotation_number' => [
    'required',
    'string',
    'max:255',
    Rule::unique('quotations', 'quotation_number')
        ->ignore($quotation_id, 'quotation_id'),
],
            'estimate_id' => 'required|integer|min:1|exists:estimates,estimate_id',
            'labor_cost' => 'required|numeric|min:0|max:99999999.99|decimal:0,2',
            'material_cost' => 'required|numeric|min:0|max:99999999.99|decimal:0,2',
            'other_charges' => 'required|string',
            'total_amount' => 'required|numeric|min:0|max:99999999.99|decimal:0,2',
            'status' => ['required','string', Rule::in(['Pending', 'Accepted', 'Revised'])],
        ]);

        $quotation->update($validated);
          return response()->json([
        'status' => 200,
        'message' =>'OK', 
        'data' => $quotation
         ]);

        } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    }
    public function deleteQuotation($quotation_id){


    try{
        $quotation = Quotation::findOrFail($quotation_id);
        $quotation->delete();
      } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    }
}
