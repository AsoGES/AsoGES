<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class usersController extends Controller
{
    public function __construct(){
        session_start();
        $_SESSION["logged_user"]="adanabad";
        if(!authController::isAuthenticated()){
            die("inice sesion");
        }
    }
    public function viewAll() {
        
        return view('users.all');
    }
}
