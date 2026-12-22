<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function getSuppliers(){

    $list = Supplier::all();
        return response()->json([
        'status' => $list->isNotEmpty() ? 200:404,
        'message' => $list->isNotEmpty() ? 'OK':'Empty', 
        'data' => $list
    ]);
    }
   
    public function createSupplier(Request $request)
    {
        $validated = $request->validate([
            'supplier_name' => [
                'required',
                'string',
                Rule::unique('suppliers', 'supplier_name')
            ],
            'contact_number' => 'required|string|max:15',
            'address' => 'required|string|max:150',

            ['supplier_name.unique' => 'Supplier Already Exist!']
        ]);


        $supplier = Supplier::create([
            'supplier_name' => $validated['supplier_name'],
            'contact_number' => $validated['contact_number'],
            'address' => $validated['address']
        ]);

        return response()->json([
            'status'=> 200,
            'message'=> "Supplier added.",
            'data' => $supplier

        ]);
        
    }
      public function updateSupplier(Request $request, $supplier_id)
    {
        try{
         $validated = $request->validate([
            'supplier_name' => [
                'required',
                'string',
                Rule::unique('suppliers', 'supplier_name')
            ],
            'contact_number' => 'required|string',
            'address' => 'required|string|max:150',

            ['supplier_name.unique' => 'Supplier Already Exist!']
        ]);

        $update = Supplier::findOrFail($supplier_id);
        $update->update();
        return response()->json([
            'status'=> 200,
            'message' => 'Supplier info updated.',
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

   
    public function deleteSupplier( $supplier_id)
    {

    try{

    $supplier = Supplier::findOrFail($supplier_id);

    $supplier->delete();

     return response()->json([
            'status'=> 200,
            'message' => 'Supplier deleted.',
            'data' => $supplier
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
