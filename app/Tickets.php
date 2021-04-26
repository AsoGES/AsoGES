<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Tickets extends Model
{
    public static function getAllByUserId($user_id){
        $json = file_get_contents("http://nubezar.corp:8086/?resource=tickets&action=getAllByUserId&user_id=$user_id");
        return json_decode($json, "false");  
    }
}
