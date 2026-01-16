<?php

namespace App\Listeners;

use App\Events\DepositEvent;
use App\Mail\DepositSuccessfulMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendDepositEmail implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(DepositEvent $event): void
    {
        Mail::to($event->wallet->user->email)
            ->send(new DepositSuccessfulMail($event->wallet, $event->amount));
    }
}
