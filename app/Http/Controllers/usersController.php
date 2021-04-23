<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Users;

class usersController extends Controller {

    public function __construct() {
        session_start();
        $_SESSION["logged_user"] = "adanabad";
        if (!authController::isAuthenticated()) {
            return view('login')->with("error", "Debe iniciar sesión.");
        }
    }

    public static function viewAll() {
        $arreglo = Users::getAll($_SESSION["token"]);
        if (array_key_exists("result", $arreglo)) {
            return view("login", compact("redirect"));
        } else {
            return view('users.all')->with('arreglo', $arreglo);
        }
    }
    public static function search(Request $request) {
        return view('users.search')->with('arreglo', $arreglo);
    }
    public static function viewByUsername(Request $request) {
        $arreglo = Users::getByUsername($request->input("username"), $_SESSION["token"]);
        if (array_key_exists("result", $arreglo)) {
            return view("users.search") ->with('arreglo', $arreglo);
        } else {
            return view('users.search')->with('arreglo', $arreglo);
        }
    }
}
