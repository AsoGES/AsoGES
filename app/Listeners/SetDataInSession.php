<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SetDataInSession {

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct() {
        
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event) {
        if ($event->event_type == "login") {
            try {       
                //$_SESSION["logged_user"] = $event->username;
                //$_SESSION["logged_user_id"] = $event->uid;
                //$_SESSION["logged_user_rol_id"] = $event->rol_id;
                //$_SESSION["logged_user_association_id"] = $event->association_id;
                //$_SESSION["logged_user_association_name"] = $event->association_id;
                $_SESSION["token"] = $event->token;
                
                $_SESSION["current_uid"] = $event->uid;
                $_SESSION["current_username"] = $event->username;
                $_SESSION["current_rol_id"] = $event->rol_id;
                $_SESSION["current_association_id"] = $event->association_id;
                $_SESSION["current_association_name"] = $event->association_id;
                $_SESSION["logged"] = 1;
                Log::debug($event->event_type_name, ["username" => $event->username,
                                              "user_id"=> $event->uid,
                                              "association_id"=>$event->uid,
                                              "user_rol_id"=> $event->rol_id,
                                              "session_token"=> $event->token]);
            } catch (Exception $ex) {
                die($ex);
            }
        }else if($event->event_type == "logout"){
            try {
                
                session_destroy();
                session_start();
                $_SESSION["logged"]=0;
                Log::debug($event->event_type_name, ["username" => $event->username,
                                              "user_id"=> $event->uid,
                                              "association_id"=>$event->uid,
                                              "user_rol_id"=> $event->rol_id,
                                              "session_token"=> $event->token]);
            } catch (Exception $ex) {
                die($ex);
            }
        }
    }

}
