Hi {{ $wallet->user->name }},

Your deposit of ${{ $amount }} has been successfully added to your wallet.
Current balance: ${{ number_format($wallet->balance, 2) }}

Thank you for using our service!
