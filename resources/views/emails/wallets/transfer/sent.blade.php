Hello {{ $fromWallet->user->name }},

Your transfer has been successfully sent.

Amount Sent: {{ number_format($transaction->amount, 2) }} EGP
Transfer Fee: {{ number_format($transaction->fee, 2) }} EGP
Total Deducted: {{ number_format($transaction->amount + $transaction->fee, 2) }} EGP

Transferred To Wallet Number: {{ $toWallet->user->phone }}
Current Wallet Balance: {{ number_format($fromWallet->balance, 2) }} EGP

Date: {{ $transaction->created_at }}
Reference Number: {{ $transaction->reference_number }}

Thank you for using our wallet service.
