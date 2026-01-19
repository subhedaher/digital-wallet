<?php

namespace App\Http\Controllers;

use App\DTOs\DepositDTO;
use App\DTOs\PaginationMetaDTO;
use App\DTOs\TransactionFilterDTO;
use App\DTOs\TransferDTO;
use App\DTOs\WithdrawalDTO;
use App\Http\Requests\DepositRequest;
use App\Http\Requests\TransactionRequest;
use App\Http\Requests\TransferRequest;
use App\Http\Requests\WithdrawalRequest;
use App\Http\Resources\TransactionResource;
use App\Services\Implementations\WalletService;
use App\Traits\ApiResponse;

class WalletController extends Controller
{
    use ApiResponse;

    public function __construct(private WalletService $walletService) {}

    public function deposit(DepositRequest $request)
    {
        $dto = DepositDTO::fromRequest($request);

        $this->walletService->deposit($dto);

        return $this->success(message: 'Deposit completed successfully.');
    }

    public function withdrawal(WithdrawalRequest $request)
    {
        $dto = WithdrawalDTO::fromRequest($request);

        $this->walletService->withdrawal($dto);

        return $this->success(message: 'Withdrawal completed successfully.');
    }

    public function transfer(TransferRequest $request)
    {
        $dto = TransferDTO::fromRequest($request);

        $this->walletService->transfer($dto);

        return $this->success(message: 'Transfer completed successfully.');
    }

    public function transactions(TransactionRequest $request)
    {
        $dto = TransactionFilterDTO::fromRequest($request);

        $data = $this->walletService->getTransactions($dto);

        return $this->success(
            data: TransactionResource::collection($data->items()),
            meta: PaginationMetaDTO::fromCursorPaginator($data)->toArray()
        );
    }
}
