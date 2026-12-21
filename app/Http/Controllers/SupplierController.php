<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function getSuppliersList(){

    $list = Supplier::all();
        return response()->json([
        'status' => $list->isNotEmpty() ? 200:404,
        'message' => $list->isNotEmpty() ? 'OK':'Empty', 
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
    public function create(Request $request)
    {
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
    public function show(Supplier $supplier)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        //
    }
}
