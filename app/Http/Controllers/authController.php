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
            if($_sessions["user_status"]==1){
                die("el user esta deshabilitado");
            }
            event(new Login\LoggedUser(array("username" => $_sessions["logged_user"],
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
        if (isset($_SESSION["logged_user"])) {
            if (!empty($_SESSION["logged_user"])) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
}
