<?php

namespace App\Repositories\Implementations;

use App\DTOs\TransactionFilterDTO;
use App\Models\Transaction;
use App\Repositories\Interfaces\TransactionRepositoryInterface;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function paginateByWalletId(int $walletId, TransactionFilterDTO $filters)
    {
        $query = Transaction::query()->with('toWallet.user')->where(function ($q) use ($walletId) {
            $q->where('wallet_id', $walletId)
                ->orWhere('to_wallet_id', $walletId);
        })->select(['id', 'wallet_id', 'to_wallet_id', 'type', 'amount', 'fee', 'reference_number', 'note', 'created_at']);

        if ($filters->type) {
            $query->where('type', $filters->type);
        }

        if ($filters->from) {
            $query->where('created_at', '>=', $filters->from);
        }

        if ($filters->to) {
            $query->where('created_at', '<=', $filters->to);
        }

        return $query->latest()->cursorPaginate(
            perPage: $filters->perPage
        );
    }
}
