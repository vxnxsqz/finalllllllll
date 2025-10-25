<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class exhibitionController extends Controller
{
    public function index(){
        $exhibitions = DB::table('exhibitions')->get();
        return view('exhibition',compact('exhibitions'));
    }
}
