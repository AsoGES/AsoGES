<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Partners;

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
    
    public static function view($id) {
        $arreglo = Partners::getById($id);
        if (!isset($arreglo["id"])or empty($arreglo["id"])) {
            die("error no respuesta del service api ");
        } else {
            return view('partners.info')->with('data', $arreglo);
        }
    }
    
    public static function create_form() {
        return view("partners.create");
    }
}
