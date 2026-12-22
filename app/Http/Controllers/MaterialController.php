<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
Use Throwable;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function getMaterials($supplier_id){
        try{
        $materials = Material::where('supplier_id', $supplier_id)->get();
        return response()->json([
        'status' => $materials->isNotEmpty() ? 200:404,
        'message' => $materials->isNotEmpty() ? 'OK':'Empty', 
        'data' => $materials
    ]);
    }catch(Throwable $err){
         return response()->json([
            'status'=> 404,
            'message'=> $err->getMessage(),
            'data'=> []
        ]);
    }
    }
    
    public function createMaterial(Request $request)
    {
        //

    try{
        $validated = $request->validate([
            'supplier_id' => 'required|numeric',
            'material_name' => [
            'required',
            'string',
            Rule::unique('materials', 'material_name')->where('supplier_id', $request->supplier_id)
            ],
            'category' => 'required|string|max:50',
            'description' => 'nullable|string',
            'specification' => 'nullable|string',
            'unit' => 'required|string|max:20',
            'unit_price' => 'required|numeric|decimal:10,2|min:0|max:99999999.99',
            'availability' => ['required','string', Rule::in(['Available', 
                'Limited', 
                'Unavailable'])],
            [
                'material_name.unique' => 'The material already exist in selected supplier.'
            ]
        ]);

        $material = Material::create([
            'supplier_id' => $validated['supplier_id'],
            'material_name' => $validated['material_name'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'specification' => $validated['specification'],
            'unit' => $validated['unit'],
            'unit_price' => $validated['unit_price'],
            'availability' => $validated['availability'],
        ]);

        return response()->json([
            'status'=> 200,
            'message'=> 'Material added.',
            'data'=> $material
        ]);

         } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }

    }


    public function updateMaterial(Request $request, $material_id)
    {
        
    try{
    $validated = $request->validate([
            'supplier_id' => 'required|numeric',
            'material_name' => [
            'required',
            'string',
            Rule::unique('materials', 'material_name')->where('supplier_id', $request->supplier_id)
            ],
            'category' => 'required|string|max:50',
            'description' => 'nullable|string',
            'specification' => 'nullable|string',
            'unit' => 'required|string|max:20',
            'unit_price' => 'required|numeric|decimal:10,2|min:0|max:99999999.99',
            'availability' => 'required|string',
            [
                'material_name.unique' => 'The material already exist in selected supplier.'
            ]
    ]);

    $update = Material::findOrFail($material_id);

    $update->update();
     return response()->json([
            'status' => 404,
            'message' => "Material updated.",
            'data' => $update
        ]);
    
     } catch (Throwable $err){
        return response()->json([
            'status' => 404,
            'message' => $err->getMessage(),
            'data' => ['Error']
        ]);
    }
    }

  
    public function deleteMaterial($material_id)
    {

    try{
        $material = Material::findOrFail($material_id);
        $delete = $material->delete();

         return response()->json([
            'status'=> 200,
            'message'=> 'Material added.',
            'data'=> $material
        ]);

    }catch(Throwable $err){
         return response()->json([
            'status'=> 404,
            'message'=> $err->getMessage(),
            'data'=> $material
        ]);
    }

    }
}
