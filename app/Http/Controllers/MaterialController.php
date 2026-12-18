<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
        $validated = $request->validate([
            'supplier_id' => 'required|numeric',
            'material_name' => 'required|string',
            'category' => 'required|string|max:50',
            'description' => 'nullable|string',
            'specification' => 'nullable|string',
            'unit' => 'required|string|max:20',
            'unit_price' => 'required|numeric|decimal:0,2|min:0|max:99999999.99',
            'availability' => 'required|string',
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
            'material'=> $material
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
    public function show(Material $material)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Material $material)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Material $material)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Material $material)
    {
        //
    }
}
