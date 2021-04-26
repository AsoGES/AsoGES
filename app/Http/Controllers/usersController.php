<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Users;

class usersController extends Controller {
    private $usersRepository;
    public function __construct(\App\Repositories\UsersRepository $usersRepository) {
        session_start();
        $this->usersRepository=$usersRepository;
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
    public static function viewById($id) {
        $arreglo = Users::getById($id);
        if (array_key_exists("result", $arreglo)) {
            return view("users.view") ->with('user_data ', $arreglo);
        } else {
            return view('users.view')->with('user_data ', $arreglo);
        }
    }
    public static function setStatusTo($user_id, $new_status){
        if(Users::setStatus($user_id, $new_status)){
            return redirect("/users");
        }else{
            die("new status err");
            return false;
        }
    }
}
