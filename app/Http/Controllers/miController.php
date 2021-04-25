<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class miController extends Controller
{
    public function __construct(){
        session_start();
    }
    public function welcome() {
        return view('welcome');
    }
    public function soporte() {
        
        return view('soporte.index');
    }
}
