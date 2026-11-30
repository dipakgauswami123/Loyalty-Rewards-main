<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Redirect;

class ClaimController extends Controller
{
    /**
     * Store a code claim.
     * Implements atomic claim with rate limiting as described.
     */
    public function store(Request $request, CodeService $codeService)
    {
        $user = $request->user();
        $ip   = $request->ip();
        $key  = "claim:{$user->id}:{$ip}";

        // If the user already exceeded failures, deny instantly.
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['code' => 'Too many failed attempts. Please try again later.']);
        }

        $validated = $request->validate([
            'code' => 'required|string',
        ]);

        // Hash the normalized code using the service's helper.
        $hash = $codeService->hash($validated['code']);
        $earnedPoints = null;

        DB::transaction(function () use ($hash, $user, &$earnedPoints) {
            // Attempt the atomic update. The sub‑query ensures the batch is not voided.
            $updated = DB::table('codes')
                ->where('code_hash', $hash)
                ->whereNull('claimed_by')
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                          ->from('batches')
                          ->whereColumn('batches.id', 'codes.batch_id')
                          ->where('voided', false);
                })
                ->update([
                    'claimed_by' => $user->id,
                    'claimed_at' => now(),
                ]);

            if ($updated === 1) {
                // Retrieve points per code from the batch (joined on the same row).
                $earnedPoints = DB::table('codes')
                    ->join('batches', 'codes.batch_id', '=', 'batches.id')
                    ->where('codes.code_hash', $hash)
                    ->value('batches.points_per_code');

                // Insert ledger entry.
                DB::table('ledger')->insert([
                    'user_id'   => $user->id,
                    'delta'     => $earnedPoints,
                    'reason'    => 'claim',
                    'created_at'=> now(),
                    'updated_at'=> now(),
                ]);
            }
        });

        if ($earnedPoints !== null) {
            // Successful claim – reset any failed counters for this key.
            RateLimiter::clear($key);
            return back()->with('status', "Success! You earned {$earnedPoints} points.");
        }

        // Claim failed – count a failure and keep the user on a generic error.
        RateLimiter::hit($key, 600); // 600 seconds = 10 minutes block after reaching the limit
        return back()->withErrors(['code' => 'Invalid or already used code.']);
    }
}
