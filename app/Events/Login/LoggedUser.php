<?php

namespace App\Events\Login;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
class LoggedUser
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $username;
    public $uid;
    public $association_id;
    public $rol_id;
    public $token;
    public $event_type;
    public $event_type_name="A user has logged in.";
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($logged_user)
    {
        $this->username=$logged_user["username"];
        $this->uid=$logged_user["uid"];
        $this->rol_id=$logged_user["rol_id"];
        $this->token=$logged_user["token"];
        $this->association_id=$logged_user["association_id"];
        $this->event_type="login";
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
