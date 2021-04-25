<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Reports extends Model {

    public static function create(array $data) {
        $url = "http://nubezar.corp:8084/pdf_creator/?info_user&owner=" . urlencode($data["owner"]) . "&partner_id=" . urlencode($data["partner_id"]) . "&username=" . urlencode($data["username"]) . "&rol_name=" . urlencode($data["rol_name"]) . "&status_name=" . urlencode($data["status_name"]) . "&last_change_date=20-01-2021";
        $response = json_decode(file_get_contents($url), "false");
        /*
        $fields = array('owner' => 'ALLAGESNLP', 'username' => urlencode('valor 2'));
        $fields_string = http_build_query($fields);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://url-de-la-web/test");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
        $data = curl_exec($ch);
        curl_close($ch);*/
        if (isset($response["doc_token"])) {
            return $response["doc_token"];
        } else {
            return 0;
        }
    }
    public static function create_info_user(array $data) {
        $url = "http://nubezar.corp:8084/pdf_creator/?info_user&uid=" . urlencode($data["uid"]) . "&owner=" . urlencode($data["owner"]) . "&partner_id=" . urlencode($data["partner_id"]) . "&username=" . urlencode($data["username"]) . "&rol_name=" . urlencode($data["rol_name"]) . "&status_name=Habilitado&created_at=" . urlencode($data["created_at"]) ;
        $response = json_decode(file_get_contents($url), "false");
        if (isset($response["doc_token"])) {
            return $response["doc_token"];
        } else {
            return 0;
        }
    }

    public static function getByToken($doc_token) {
        $url = "http://nubezar.corp:8084/?resource=reports&action=getByToken&token=$doc_token";
        $json = file_get_contents($url);
        $response = json_decode($json, "false");

        if (isset($response["doc_token"]) & !empty($response["doc_token"])) {
            return $response;
        } else {
            return 0;
        }
    }

}
