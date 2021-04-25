<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Users;

class usersController extends Controller {
    private $usersRepository;
    public function __construct(\App\Repositories\UsersRepository $usersRepository) {
        session_start();
        if (!authController::isAuthenticated()) {
            return view('login')->with("error", "Debe iniciar sesión.");
        }
        $this->usersRepository=$usersRepository;
    }

    public static function viewAll() {
        if (!authController::isAuthenticated()) {
            return view('login')->with("error", "Debe iniciar sesión.");
        }
        $arreglo = Users::getAll($_SESSION["token"]);
        if (array_key_exists("result", $arreglo)) {
            return view("login", compact("redirect"));
        } else {
            return view('users.all')->with('arreglo', $arreglo);
        }
    }
    public static function search(Request $request) {
        if (!authController::isAuthenticated()) {
            return view('login')->with("error", "Debe iniciar sesión.");
        }
        return view('users.search')->with('arreglo', $arreglo);
    }
    public static function viewByUsername(Request $request) {
        if (!authController::isAuthenticated()) {
            return view('login')->with("error", "Debe iniciar sesión.");
        }
        $arreglo = Users::getByUsername($request->input("username"), $_SESSION["token"]);
        if (array_key_exists("result", $arreglo)) {
            return view("users.search") ->with('arreglo', $arreglo);
        } else {
            return view('users.search')->with('arreglo', $arreglo);
        }
    }
    public static function viewById($id) {
        $arreglo = Users::getById($id, $_SESSION["token"]);
        if (array_key_exists("result", $arreglo)) {
            return view("users.view") ->with('user_data ', $arreglo);
        } else {
            return view('users.view')->with('user_data ', $arreglo);
        }
    }
}
