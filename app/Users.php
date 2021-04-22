<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    public static function getAll($token){
        $json = file_get_contents("http://nubezar.corp:8081/?resource=users&action=getAllByAssociationId&association_id=".$_SESSION["logged_user_association_id"]."=&token=$token");
        return json_decode($json, "false");  
    }
}
