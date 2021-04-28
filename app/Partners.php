<?php
namespace App;
use Illuminate\Database\Eloquent\Model;

class Partners extends Model {
    public static function getAll($token) {
        $json = file_get_contents("http://nubezar.corp:8083/?resource=partners&action=getAllByAssociation&association_id=" . $_SESSION["current_association_id"] . "=&token=$token");
        return json_decode($json, "false");
    }

    public static function getById($id) {
        $json = file_get_contents("http://nubezar.corp:8083/?resource=partners&action=getById&partner_id=$id");
        return json_decode($json, "false");
    }
    public static function searchByDocument($surname,$document,$association_id) {
        $json = file_get_contents("http://nubezar.corp:8083/?resource=partners&action=getAllByDocument&document=$document&association_id=$association_id");
        return json_decode($json, "false");
    }

}
