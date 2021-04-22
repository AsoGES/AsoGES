<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class miController extends Controller
{
    public function __construct(){
        session_start();
        $_SESSION["logged_user"]="adan";
    }
    public function welcome() {
        
        return view('welcome');
    }
    public function soporte() {
        
        return view('soporte.index');
    }
}
