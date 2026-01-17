Hi {{ $wallet->user->name }},

Your withdrawal of {{ number_format($amount, 2) }} EGP has been successfully processed.
Fee applied: {{ number_format($feeAmount, 2) }} EGP
Current balance: {{ number_format($wallet->balance, 2) }} EGP

Thank you for using our service!
