<?php

namespace App\Http\Controllers;

use App\Services\BalanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BalanceController extends Controller
{
    public function __construct(private readonly BalanceService $balanceService)
    {

    }

    public function deposit(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|min:1',
            'amount' => 'required|numeric|min:0.01',
            'comment' => 'sometimes|string|max:500',
        ]);

        $transaction = $this->balanceService->deposit(
            $validated['user_id'],
            $validated['amount'],
            $validated['comment'] ?? null
        );

        return response()->json([
            'success' => true,
            'transaction_id' => $transaction->id,
            'new_balance' => $this->balanceService->balance($validated['user_id']),
        ]);
    }
}
