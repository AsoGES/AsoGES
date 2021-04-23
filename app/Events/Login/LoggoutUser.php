<?php

namespace App\Events\Login;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LoggoutUser
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $event_type;
    public $username;
    public $user_id;
    public $uid;
    public $rol_id;
    public $association_id;
    public $token;
    public $event_type_name="A user has logged out.";
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct()
    {
        
        $this->event_type="logout";
        $this->username=$_SESSION["logged_user"];
        $this->uid=$_SESSION["logged_user_id"];
        $this->rol_id=$_SESSION["logged_user_rol_id"];
        $this->association_id=$_SESSION["logged_user_association_id"];
        $this->token=$_SESSION["token"];
        
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
