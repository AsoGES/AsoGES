<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class resetPwdController extends Controller{
    public function reset_pwd_send_email() {
        return view("users.mailresetok");
    }
    public function reset_pwd_form($pwd_token) {
        if(isset($pwd_token)&!empty($pwd_token)){
            $user_data=array("user_id"=>"1",
                             "pwd_token"=>$pwd_token);
            return view("users.resetpassword")->with("data", $user_data);
        }else{
            return redirect("login");
        }
        
    }
}
