<?php

namespace App\Services\Implementations;

use App\DTOs\DepositDTO;
use App\DTOs\TransactionFilterDTO;
use App\DTOs\TransferDTO;
use App\DTOs\WithdrawalDTO;
use App\Enums\TransactionTypeEnum;
use App\Events\DepositEvent;
use App\Events\TransferEvent;
use App\Events\WithdrawalEvent;
use App\Exceptions\InsufficientBalanceException;
use App\Exceptions\WalletNotActiveException;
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
            throw new RuntimeException('Deposit failed: '.$e->getMessage());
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
            throw new RuntimeException('Withdrawal failed: '.$e->getMessage());
        }
    }

    public function transfer(TransferDTO $dto)
    {
        $amount = $dto->amount;
        $phone = $dto->phone;
        $note = $dto->note;

        $fee = FeeCalculatorFactory::make(TransactionTypeEnum::TRANSFER);
        $feeAmount = $fee->calculate($amount);
        $total = $amount + $feeAmount;

        $fromWallet = $this->unitOfWork->wallets()->findByUserId(currentUserId());
        $toWallet = $this->unitOfWork->wallets()->findByUserPhone($phone);

        if ($fromWallet->balance < $total) {
            throw new InsufficientBalanceException;
        }

        if (! $toWallet->status) {
            throw new WalletNotActiveException;
        }

        $this->unitOfWork->beginTransaction();
        try {
            $fromWallet->balance -= $total;
            $fromWallet->save();
            $toWallet->balance += $amount;
            $toWallet->save();

            $transaction = $fromWallet->transactions()->create([
                'to_wallet_id' => $toWallet->id,
                'type' => TransactionTypeEnum::TRANSFER->value,
                'amount' => $amount,
                'fee' => $feeAmount,
                'note' => $note,
            ]);

            $transaction->ledgers()->create([
                'wallet_id' => $fromWallet->id,
                'debit' => $total,
                'balance_after' => $fromWallet->balance,
            ]);

            $transaction->ledgers()->create([
                'wallet_id' => $toWallet->id,
                'credit' => $amount,
                'balance_after' => $toWallet->balance,
            ]);

            $this->unitOfWork->commit();
            event(new TransferEvent($fromWallet, $toWallet, $transaction));
        } catch (\Throwable $e) {
            $this->unitOfWork->rollback();
            throw new RuntimeException('Transfer failed, please try again later: '.$e->getMessage());
        }
    }

    public function getTransactions(TransactionFilterDTO $dto)
    {
        $currentWalletId = currentUser()->wallet->id;

        return $this->unitOfWork->transactions()->paginateByWalletId($currentWalletId, $dto);
    }
}
