Hello {{ $toWallet->user->name }},

You have received a new transfer.

Amount Received: {{ number_format($transaction->amount, 2) }} EGP
Sender Wallet Phone: {{ $fromWallet->user->phone }}

Date: {{ $transaction->created_at }}
Reference Number: {{ $transaction->reference_number }}

Thank you for using our wallet service.
