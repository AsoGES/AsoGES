<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Reports;
class reportsController extends Controller
{
    public function __construct() {
        session_start();
        if (!authController::isAuthenticated()) {
            return view('login')->with("error", "Debe iniciar sesión.");
        }
    }
    public function verify($doc_token) {
        //$this->verifySesion();
        if (!authController::isAuthenticated()) {
            return view('login')->with("error", "Debe iniciar sesión.");
        }
        if(!empty($doc_token)){
            $doc_data=array("doc_token"=>$doc_token,
                            "doc_type"=>"Informe",
                            "doc_owner"=>"ALLAGESNLP",
                            "doc_created_at"=>"12/12/2021 16:00");
            return view("reports.verify")->with('doc_data', $doc_data);
        }
    }
    public function create() {
        if($doc_token=Reports::create(array("aa"=>""))){
            //return $doc_token;
            return redirect('/doc_verify/'.$doc_token.'?_token='.$doc_token);
        }
    }
    private function verifySesion() {
        if (!authController::isAuthenticated()) {
            return view('login')->with("error", "Debe iniciar sesión.");
        }
    }
}
