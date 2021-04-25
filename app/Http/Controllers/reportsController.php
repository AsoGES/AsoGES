<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Reports;
use App\Users;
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
            $report_data= Reports::getByToken($doc_token);
            $doc_data=array("doc_token"=>$doc_token,
                            "doc_type"=>$report_data["doc_type"],
                            "doc_owner"=>$report_data["doc_owner"],
                            "doc_created_at"=>$report_data["doc_created_at"]);
            return view("reports.verify")->with('doc_data', $doc_data);
        }
    }
    public function create() {
        if($doc_token=Reports::create(array("uid"=>"22",
                                            "owner"=>"Asociacion Juvenil ALLAGESNLP",
                                            "username"=>"@adanabad",
                                            "partner_id"=>"99",
                                            "rol_name"=>"Junta Directiva"))){
            //return $doc_token;
            return redirect('/doc_verify/'.$doc_token.'?_token='.$doc_token);
        }
    }
    public function create_info_user($uid) {
        
        $user_data= Users::getById($uid);
        if($doc_token=Reports::create_info_user(array("uid"=>$uid,
                                            "owner"=>"Asociacion Juvenil ALLAGESNLP",
                                            "username"=>$user_data["username"],
                                            "partner_id"=>$user_data["partner_id"],
                                            "rol_name"=>$user_data["type_name"],
                                            "created_at"=>$user_data["created_at"],
                                            "last_change_date"=>$user_data["last_change_date"]))){ 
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
