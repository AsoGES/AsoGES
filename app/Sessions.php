<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers;
use Illuminate\Support\Facades\Log;

class Sessions extends Model
{
    public static function authUser($txtuser, $txtpassword) {
        $url = "http://nubezar.corp:8081/?resource=sessions&action=insert&username=$txtuser&password=$txtpassword&ip=" . Controllers\ToolsController::getUserIp();
        if(!$data = json_decode(file_get_contents($url), true)){
            Log::debug("Error al conectar con el authserver.");
            die("error al conectar con el servicor de auth.");
        }

        if ($data["result"] == "succesfully") {
            if ($data["session"]["user_status"] == "1") {
                return array("logged_user" => "$txtuser",
                    "logged_user_id" => $data["session"]["user_id"],
                    "logged_user_rol_id" => $data["session"]["user_rol_id"],
                    "token" => $data["session"]["token"],
                    "association_id"=>$data["session"]["association_id"],
                    "user_status"=>$data["session"]["user_status"]);  
            } else {
                Log::debug("Intento de inicio de sesión fallido. El usuario @$txtuser no está habilitado.");
               die("El usuario está deshabilitado.");
                
            }
        } else {
            Log::debug("Intento de inicio de sesión fallido. Credenciales incorrectas.");
            echo "Credenciales incorrectas.";
            exit();
        }
    }

    public static function destroyToken($token) {
        $url = "http://nubezar.corp:8081/?resource=sessions&action=destroyToken&token=$token";
        $data = json_decode(file_get_contents($url), true);
        if ($data["result"] == "succesfully") {
            return true;
        } else {
            return false;
        }
    }

    public static function validateToken($token) {
        $url = "http://nubezar.corp:8081/?resource=sessions&action=validateToken&token=$token";
        $data = json_decode(file_get_contents($url), true);
        if ($data["result"] == "succesfully") {
            return true;
        } else {
            return false;
        }
    }
    public static function getAllByUser($uid){
        $json = file_get_contents("http://nubezar.corp:8081/?resource=sessions&action=getAllByUser&uid=$uid");
        return json_decode($json, "false");  
    }

}
