<?php

namespace App\Http\Controllers;


use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller

{
    public function index()
    {
        $Status = UStatus::included()
        ->filter();
   
        return response()->json($Status);
    }



}