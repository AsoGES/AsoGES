<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    public static function getAll($token){
        $json = file_get_contents("http://nubezar.corp:8081/?resource=users&action=getAllByAssociationId&association_id=".$_SESSION["current_association_id"]."=&token=$token");
        return json_decode($json, "false");  
    }
    public static function getByUsername($username,$token){
        $data = json_decode(file_get_contents('http://nubezar.corp:8081/?resource=users&action=getByUsername&username'.$username."&token=$token"), true);
        if (empty($data['id'])) {
            echo "El id solicitado no corresponde a ningun usuario";
            exit();
        }
        return $data;
    }
    public static function getById($id){
        $data = json_decode(file_get_contents('http://nubezar.corp:8081/?resource=users&action=getById&uid='.$id), true);
        if (empty($data['id']) or !isset($data['id'])) {
            echo "El id solicitado no corresponde a ningun usuario";
            exit();
        }
        return $data;
    }
    public static function setStatus($user_id,$new_status) {
        $json = file_get_contents("http://nubezar.corp:8081/?resource=users&action=updateStatus&id=$user_id&new_status=$new_status");
        $data= json_decode($json, "false");
        if(isset($data["result"])){
            if($data["result"]=="succesfully"){
                return true;
            }else if($data["result"]=="failed"){
                return false;
            }
        }else{
            return false;
        }
    }
}
