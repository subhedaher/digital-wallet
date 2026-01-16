<?php

namespace App\Listeners;

use App\Events\WithdrawalEvent;
use App\Mail\WithdrawalSuccessfulMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendWithdrawalEmail implements ShouldQueue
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
    public function handle(WithdrawalEvent $event): void
    {
        Mail::to($event->wallet->user->email)
            ->send(new WithdrawalSuccessfulMail($event->wallet, $event->amount, $event->feeAmount));
    }
}
