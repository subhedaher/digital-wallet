<?php

namespace App\Observers;

use App\Models\Transaction;
use Illuminate\Support\Str;

class TransactionObserver
{
    /**
     * Handle the Transaction "created" event.
     */
    public function creating(Transaction $transaction)
    {
        do {
            $reference = 'TX-'.strtoupper(Str::random(10));
        } while (Transaction::where('reference_number', $reference)->exists());

        $transaction->reference_number = $reference;
    }
}
