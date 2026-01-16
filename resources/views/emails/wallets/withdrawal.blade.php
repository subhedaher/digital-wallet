Hi {{ $wallet->user->name }},

Your withdrawal of ${{ number_format($amount, 2) }} has been successfully processed.
Fee applied: ${{ number_format($feeAmount, 2) }}
Current balance: ${{ number_format($wallet->balance, 2) }}

Thank you for using our service!
