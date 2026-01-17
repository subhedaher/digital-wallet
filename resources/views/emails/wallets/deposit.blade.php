Hi {{ $wallet->user->name }},

Your deposit of {{ $amount }} EGP has been successfully added to your wallet.
Current balance: {{ number_format($wallet->balance, 2) }} EGP

Thank you for using our service!
