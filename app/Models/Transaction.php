<?php

namespace App\Models;

use App\Enums\TransactionTypeEnum;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'to_wallet_id',
        'type',
        'amount',
        'fee',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'type' => TransactionTypeEnum::class,
        ];
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id', 'id');
    }

    public function toWallet()
    {
        return $this->belongsTo(Wallet::class, 'to_wallet_id', 'id');
    }

    public function ledgers()
    {
        return $this->hasMany(Ledger::class, 'transaction_id', 'id');
    }
}
