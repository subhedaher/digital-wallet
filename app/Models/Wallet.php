<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'wallet_id', 'id');
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class, 'from_wallet_id', 'id');
    }

    public function receivedTransfers()
    {
        return $this->hasMany(Transfer::class, 'to_wallet_id', 'id');
    }

    public function ledgers()
    {
        return $this->hasMany(Ledger::class, 'wallet_id', 'id');
    }

    public function deposit(float $amount)
    {
        $this->balance += $amount;
    }
}
