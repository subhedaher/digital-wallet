<?php

namespace App\Exceptions;

use Exception;

class WalletNotActiveException extends Exception
{
    protected $message = 'Receiver wallet is not active';
}
