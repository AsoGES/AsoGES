<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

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
                $_SESSION["logged_user"] = $event->username;
                $_SESSION["logged_user_id"] = $event->uid;
                $_SESSION["logged_user_rol_id"] = $event->rol_id;
                $_SESSION["logged_user_association_id"] = $event->association_id;
                $_SESSION["logged_user_association_name"] = $event->association_id;
                $_SESSION["token"] = $event->token;
                $_SESSION["logged"] = 1;
            } catch (Exception $ex) {
                die($ex);
            }
        }else if($event->event_type == "logout"){
            try {
                session_destroy();
                session_start();
                $_SESSION["logged"]=0;
            } catch (Exception $ex) {
                die($ex);
            }
        }
    }

}
