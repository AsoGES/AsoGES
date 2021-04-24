<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Partners;

class partnersController extends Controller {

    public function __construct() {
        session_start();
        if (!authController::isAuthenticated()) {
            return view('login')->with("error", "Debe iniciar sesión.");
        }
    }

    public static function viewAll() {
        if (!authController::isAuthenticated()) {
            return view('login')->with("error", "Debe iniciar sesión.");
        }
        $arreglo = Partners::getAll($_SESSION["token"]);
        if (array_key_exists("result", $arreglo)) {
            return view("login", compact("redirect"));
        } else {
            return view('partners.all')->with('arreglo', $arreglo);
        }
    }

    public static function create_form() {
        if (!authController::isAuthenticated()) {
            return view('login')->with("error", "Debe iniciar sesión.");
        }
        return view("partners.create");
    }

}
