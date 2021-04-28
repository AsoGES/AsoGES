<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Partners;
use App\Users;

class partnersController extends Controller {

    public function __construct() {
        session_start();
    }

    public static function viewAll() {
        $arreglo = Partners::getAll($_SESSION["token"]);
        if (array_key_exists("result", $arreglo)) {
            return view("login", compact("redirect"));
        } else {
            return view('partners.all')->with('arreglo', $arreglo);
        }
    }

    public static function searchByDocument(Request $request) {
        $arreglo = Partners::searchByDocument($request->input("txtsurname"),$request->input("txtdocument"),$_SESSION["current_association_id"]);
        if ($arreglo) {
            return view('partners.search')->with('arreglo', $arreglo);
        } else {
            die("no result");
        }
    }

    public static function view($id) {
        $arreglo = Partners::getById($id);
        if (!isset($arreglo["id"])or empty($arreglo["id"])) {
            die("error no respuesta del service api ");
        } else {
            $arreglo["username"] = Users::getById($arreglo["user_id"])["username"];
            return view('partners.info')->with('data', $arreglo);
        }
    }

    public static function create_form() {
        return view("partners.create");
    }
}
