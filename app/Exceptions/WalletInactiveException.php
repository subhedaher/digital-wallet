<?php

namespace App\Exceptions;

use Exception;

class WalletInactiveException extends Exception
{
    protected $message = 'Wallet is not active.';
}
