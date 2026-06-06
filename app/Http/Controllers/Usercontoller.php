<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Usercontoller extends Controller
{
    function index($id, $name=null){
        return view('hello',['id'=>$id , 'name'=>$name]);
    }
}
