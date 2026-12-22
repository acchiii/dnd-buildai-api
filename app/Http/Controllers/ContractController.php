<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class ContractController extends Controller
{
    

    public function createContract(Request $request){
        try{

        $validated = $request->validate([
            'quotation_id' => 'required|numeric|exists:quotations,quotation_id',
            'contract_terms'=> 'required|string',
            'contract_status' => ['required', 'string', Rule::in(['Draft', 'Active', 'Completed'])],
            'date_signed' => 'sometimes|date',
        ]);

        $contract = Contract::create($validated);

        
        return response()->json([
                'status' => 200,
                'message' => 'Contract created successfully.',
                'data' => $contract
            ], 201);
         } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    }
    public function updateContract(Request $request, $contract_id){
        try{

        $validated = $request->validate([
            'quotation_id' => 'required|numeric|exists:quotations,quotation_id',
            'contract_terms'=> 'required|string',
            'contract_status' => ['required', 'string', Rule::in(['Draft', 'Active', 'Completed'])],
            'date_signed' => 'sometimes|date',
        ]);

        $contract = Contract::findOrFail($contract_id);
        $contract->update($validated);
        
        return response()->json([
                'status' => 200,
                'message' => 'Estimate created successfully.',
                'data' => $contract
            ], 201);
         } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    }

    public function getContract($quotation_id){


    try{
        $contract = Contract::where('quotation_id',$quotation_id)->get();

     return response()->json([
                'status' => 200,
                'message' => 'Estimate created successfully.',
                'data' => $contract
            ], 201);
         } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    }

    public function deleteContract($contract_id){


    try{
        $contract = Contract::findOrFail($contract_id);

        $contract->delete();

     return response()->json([
                'status' => 200,
                'message' => 'Estimate created successfully.',
                'data' => $contract
            ], 201);
         } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    }
}
