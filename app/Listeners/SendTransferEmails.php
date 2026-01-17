<?php

namespace App\Listeners;

use App\Events\TransferEvent;
use App\Mail\TransferReceivedMail;
use App\Mail\TransferSentMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendTransferEmails implements ShouldQueue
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
    public function handle(TransferEvent $event): void
    {
        $fromUser = $event->fromWallet->user;
        $toUser = $event->toWallet->user;

        Mail::to($fromUser->email)->send(
            new TransferSentMail(
                $event->toWallet,
                $event->fromWallet,
                $event->transaction,
            )
        );

        Mail::to($toUser->email)->send(
            new TransferReceivedMail(
                $event->toWallet,
                $event->fromWallet,
                $event->transaction
            )
        );
    }
}
