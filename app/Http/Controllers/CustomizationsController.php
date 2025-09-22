<?php

namespace App\Http\Controllers;

use App\Models\Customizations;
use App\Http\Requests\StorecustomizationsRequest;
use App\Http\Requests\UpdatecustomizationsRequest;

class CustomizationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        {
            $Customizations = Customizations::included()
            ->filter();
       
            return response()->json($Customizations);
        }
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
    public function store(StorecustomizationsRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(customizations $customizations)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(customizations $customizations)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatecustomizationsRequest $request, customizations $customizations)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(customizations $customizations)
    {
        //
    }
}
