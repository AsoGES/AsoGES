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
    public function createticket(Request $request) {
        return view("soporte.create");
    }
    public function info_ticket_form() {
        return view("soporte.no_logged");
    }
}
