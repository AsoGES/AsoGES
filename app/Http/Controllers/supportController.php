<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Tickets;
class supportController extends Controller
{
    public function __construct() {
        session_start();
    }
    public function supportPage() {
        if(!isset(Tickets::getAllByUserId($_SESSION["current_uid"])["result"])){
            return view("soporte.index")->with("data", Tickets::getAllByUserId($_SESSION["current_uid"]));
        }else{
            $data=array();
            return view("soporte.index")->with("data", $data);
        }
        
    }
    public function create() {
        return view("soporte.create");
    }
    public function info_ticket_form() {
        $_SESSION["current_rol_id"]=0;
        $_SESSION["current_username"]=" ";
        $_SESSION["current_uid"]=" ";
        $_SESSION["current_association_id"]=" ";
        $_SESSION["current_association_name"]=" ";
 
        return view("soporte.no_logged");
    }
}
