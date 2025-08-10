<?php

namespace App\Helpers;

use App\Models\User;

class BalanceHelper
{
    /**
     * Handle balance after game result.
     *
     * @param User $user
     * @param bool $isWinner
     * @param int $betAmount
     * @return void
     */
    public function updateBalance(User $user, bool $isWinner, int $betAmount)
    {
        if ($isWinner) {
            $user->increment('balance', $betAmount);
        } else {
            $user->decrement('balance', $betAmount);
        }
    }

    /**
     * Handle full refund if game canceled before second player joins.
     *
     * @param User $user
     * @param int $betAmount
     * @return void
     */
    public function refund(User $user, int $betAmount)
    {
        $user->increment('balance', $betAmount);
    }

    /**
     * Handle full winning payout when one player leaves.
     *
     * @param User $user
     * @param int $totalWinAmount
     * @return void
     */
    public function payWinner(User $user, int $totalWinAmount)
    {
        $user->increment('balance', $totalWinAmount);
    }
}
