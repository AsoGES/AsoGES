<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App;
use App\Events\Login;

class authController extends Controller {

    public function __construct() {
        session_start();
    }

    public function login_page() {
        if (self::isAuthenticated()) {
            return view('welcome');
        }
        return view('login');
    }

    public function login(Request $request) {
        if ($request->input("txtuser") & $request->input("txtpassword")) {
            $_sessions = App\Sessions::authUser($request->input("txtuser"), $request->input("txtpassword"));
            event(new Login\LoggedUser(array("username" => $request->input("txtuser"),
                                                         "uid" => $_sessions["logged_user_id"],
                                                         "rol_id" => $_sessions["logged_user_rol_id"],
                                                         "association_id" => $_sessions["association_id"],
                                                         "token" => $_sessions["token"])));
            return view("welcome");
        } else {
            return view('login')->with("error", "Campos vacios");
        }
    }

    public function logout() {
        event(new Login\LoggoutUser());
        return view("welcome");
    }

    public static function isAuthenticated() {
        if (isset($_SESSION["current_uid"])) {
            if (!empty($_SESSION["current_uid"])) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public static function isAuthenticatedOrRedirect() {
        if (!self::isAuthenticated()) {
            return view('login')->with("error", "Debe iniciar sesión.");
        }
    }
}
