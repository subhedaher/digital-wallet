<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'type',
        'amount',
        'fee',
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id', 'id');
    }

    public function transfer()
    {
        return $this->hasOne(Transfer::class, 'transaction_id', 'id');
    }

    public function ledgers()
    {
        return $this->hasMany(Ledger::class, 'transaction_id', 'id');
    }
}
