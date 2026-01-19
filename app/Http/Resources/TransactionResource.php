<?php

namespace App\Http\Resources;

use App\Enums\TransactionDirectionEnum;
use App\Enums\TransactionTypeEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $userWalletId = currentUser()->wallet->id;

        $direction = $this->getDirection($userWalletId);
        $counterparty = $this->getCounterparty($direction);
        $fee = $this->getFee($direction);

        return [
            'type' => $this->type,
            'direction' => $direction->value,
            'counterparty' => $counterparty,
            'amount' => $this->amount,
            'fee' => $fee,
            'reference_number' => $this->reference_number,
            'note' => $this->note,
            'created_at' => format_date($this->created_at, 'Y-m-d h:i a'),
        ];
    }

    private function getDirection(int $userWalletId): TransactionDirectionEnum
    {
        return match ($this->type) {
            TransactionTypeEnum::DEPOSIT => TransactionDirectionEnum::IN,
            TransactionTypeEnum::WITHDRAWAL => TransactionDirectionEnum::OUT,
            TransactionTypeEnum::TRANSFER => $this->wallet_id == $userWalletId
                ? TransactionDirectionEnum::OUT
                : TransactionDirectionEnum::IN,
        };
    }

    private function getCounterparty(TransactionDirectionEnum $direction): ?array
    {
        return match ($this->type) {
            TransactionTypeEnum::TRANSFER => $direction === TransactionDirectionEnum::OUT
                ? ['to' => $this->toWallet?->user?->phone, 'name' => $this->toWallet?->user?->name]
                : ['from' => $this->wallet?->user?->phone, 'name' => $this->wallet?->user?->name],
            default => null,
        };
    }

    private function getFee(TransactionDirectionEnum $direction): ?string
    {
        return $this->type === TransactionTypeEnum::TRANSFER && $direction === TransactionDirectionEnum::IN
            ? null
            : $this->fee;
    }
}
