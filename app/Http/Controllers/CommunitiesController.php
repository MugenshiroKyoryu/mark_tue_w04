<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Communities;

class CommunitiesController extends Controller
{
    //
    public function index(){
        $Communities = Communities::all();
        return view('Communities.index',compact('Communities'));
    }
}
