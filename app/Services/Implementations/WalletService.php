<?php

namespace App\Services\Implementations;

use App\DTOs\DepositDTO;
use App\DTOs\WithdrawalDTO;
use App\Enums\TransactionTypeEnum;
use App\Events\DepositEvent;
use App\Events\WithdrawalEvent;
use App\Exceptions\InsufficientBalanceException;
use App\Repositories\UnitOfWork\UnitOfWorkInterface;
use RuntimeException;

class WalletService
{
    public function __construct(private UnitOfWorkInterface $unitOfWork) {}

    public function deposit(DepositDTO $dto)
    {
        $amount = $dto->amount;
        $wallet = $this->unitOfWork->wallets()->findByUserId(currentUserId());
        $this->unitOfWork->beginTransaction();
        try {
            $wallet->balance += $dto->amount;
            $wallet->save();
            $transaction = $wallet->transactions()->create([
                'type' => TransactionTypeEnum::DEPOSIT->value,
                'amount' => $amount,
            ]);

            $transaction->ledgers()->create([
                'wallet_id' => $wallet->id,
                'credit' => $amount,
                'balance_after' => $wallet->balance,
            ]);

            $this->unitOfWork->commit();
            event(new DepositEvent($wallet, $amount));
        } catch (\Throwable $e) {
            $this->unitOfWork->rollback();
            throw new RuntimeException('Deposit failed');
        }
    }

    public function withdrawal(WithdrawalDTO $dto)
    {
        $amount = $dto->amount;
        $fee = FeeCalculatorFactory::make(TransactionTypeEnum::WITHDRAWAL);
        $feeAmount = $fee->calculate($amount);
        $total = $amount + $feeAmount;
        $wallet = $this->unitOfWork->wallets()->findByUserId(currentUserId());

        if ($wallet->balance < $total) {
            throw new InsufficientBalanceException;
        }
        $this->unitOfWork->beginTransaction();
        try {
            $wallet->balance -= $total;
            $wallet->save();
            $transaction = $wallet->transactions()->create([
                'type' => TransactionTypeEnum::WITHDRAWAL->value,
                'amount' => $amount,
                'fee' => $feeAmount,
            ]);

            $transaction->ledgers()->create([
                'wallet_id' => $wallet->id,
                'debit' => $total,
                'balance_after' => $wallet->balance,
            ]);

            $this->unitOfWork->commit();
            event(new WithdrawalEvent($wallet, $amount, $feeAmount));
        } catch (\Throwable $e) {
            $this->unitOfWork->rollback();
            throw new RuntimeException('Withdrawal failed');
        }
    }
}
