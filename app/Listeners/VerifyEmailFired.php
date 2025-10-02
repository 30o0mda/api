<?php

namespace App\Listeners;

use App\Events\VerifyEmail;
use App\Mail\SendActiveCode;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class VerifyEmailFired
{
    /**
     * Create the event listener.
     */
    public function __construct(public User $user)
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(VerifyEmail $event): void
    {
        // $user = $event->user;
        // Mail::to($user->email)->send(new SendActiveCode(__('main.active_account', [
        //     'type' => __('main.email')

        // ]), __('main.email_code_msg', ['code' => $user->email_code, 'name' => $user->name])));
        $user = $event->user;

        $subject = __('main.active_account', [
            'type' => __('main.email'),
        ]);

        $message = __('main.email_code_msg', [
            'code' => $user->email_code,
            'name' => $user->name,
        ]);

        Mail::to($user->email)->send(new SendActiveCode($subject, $message));
    }
}
