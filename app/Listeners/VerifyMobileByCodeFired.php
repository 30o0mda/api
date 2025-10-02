<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Twilio\Rest\Client;

class VerifyMobileByCodeFired
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $user = $event->user;
        $client = new client(getenv("TWILIO_SID"),getenv("TWILIO_AUTH_TOKEN"));
        $client->$client->messages->create('+20'.$user->mobile,['form'=>getenv("TWILIO_NUMBER"),'body'=>__('main.code_to_active_mobile',['code'=>$user->mobile_code])]);
    }
}
