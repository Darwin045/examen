<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Publication;
use App\Http\Requests\StoreRolRequest;
use App\Http\Requests\UpdateRolRequest;
use Illuminate\Http\Request;


class UserController extends Controller

{
    public function index()
    {
        $User = User::included()
        ->filter();
   
        return response()->json($User);
    }



}