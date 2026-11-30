<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use App\Models\User;
use App\Models\Redemption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RedeemController extends Controller
{
    /**
     * Attempt to redeem a reward.
     *
     * Steps (all inside a DB transaction):
     *   1. lock the user row (FOR UPDATE)
     *   2. lock the reward row (FOR UPDATE)
     *   3. verify user balance >= reward.points_cost
     *   4. verify reward.stock > 0
     *   5. decrement stock
     *   6. insert ledger entry (negative delta, reason "redeem")
     *   7. create a redemption record with status "pending"
     */
    public function store(Request $request, Reward $reward)
    {
        $user = $request->user();

        // Check conditions BEFORE the transaction so we can redirect with errors cleanly.
        // Re-read with fresh data inside the transaction for the actual atomic operation.
        $freshUser   = User::where('id', $user->id)->first();
        $freshReward = Reward::where('id', $reward->id)->first();

        if ($freshUser->balance() < $freshReward->points_cost) {
            return back()->withErrors(['redeem' => 'Insufficient points to redeem this reward.']);
        }

        if ($freshReward->stock <= 0) {
            return back()->withErrors(['redeem' => 'Reward is out of stock.']);
        }

        DB::transaction(function () use ($user, $reward) {
            // Lock both rows inside the transaction to prevent race conditions.
            $user   = User::where('id', $user->id)->lockForUpdate()->first();
            $reward = Reward::where('id', $reward->id)->lockForUpdate()->first();

            // Re-check inside the transaction (another request may have beaten us to it).
            if ($user->balance() < $reward->points_cost || $reward->stock <= 0) {
                // Throwing here rolls back the transaction automatically.
                throw new \RuntimeException('Conditions changed during transaction.');
            }

            // Decrement stock
            $reward->decrement('stock');

            // Ledger entry (negative delta)
            DB::table('ledger')->insert([
                'user_id'    => $user->id,
                'delta'      => -$reward->points_cost,
                'reason'     => 'redeem',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Create redemption record
            Redemption::create([
                'user_id'   => $user->id,
                'reward_id' => $reward->id,
                'status'    => 'pending',
            ]);
        });

        return back()->with('status', "Reward '{$reward->name}' redeemed successfully. Pending fulfillment.");
    }
}
