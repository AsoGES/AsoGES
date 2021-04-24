<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Reports extends Model
{
    public static function create(array $data) {
        $url="http://nubezar.corp:8084/pdf_creator/?info_user&owner=ALLAGESNLP&id=1&username=adanabad&rol_id=1&status_name=Habilitado&last_change_date=20-01-2021";
        $json = file_get_contents($url);
        $response=json_decode($json, "false"); 
        
        if(isset($response["doc_token"])){
            return $response["doc_token"];
        }else{
            return 0;
        }
    }
    public static function getLast(){
        
    }
}
