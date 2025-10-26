<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use App\Enums\TransactionType;

class BalanceService
{
    public function deposit(int $userId, float $amount, string $comment = null)
    {
        return DB::transaction(function () use ($userId, $amount, $comment) {
            $user = Auth::loginUsingId($userId);

            if (!$user) {
                throw new InvalidArgumentException("User not found", 404);
            }

            return Transaction::create([
                'user_id' => $userId,
                'type' => TransactionType::Deposit,
                'amount' => $amount,
                'comment' => $comment,
            ]);
        });
    }

    public function withdraw()
    {

    }

    public function transfer()
    {

    }

    public function balance(int $userId): float
    {
        /** @var User $user */
        $user = Auth::loginUsingId($userId);
        return $user->balance;
    }
}
