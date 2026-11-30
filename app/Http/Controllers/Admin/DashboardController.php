<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Code;
use App\Models\Reward;
use App\Models\Redemption;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard with key metrics.
     */
    public function index()
    {
        $totalCodes      = Code::count();
        $totalClaimed    = Code::whereNotNull('claimed_by')->count();
        $claimRate       = $totalCodes ? round(($totalClaimed / $totalCodes) * 100, 2) : 0;

        // Sum directly on the ledger table (table is named 'ledger', not 'ledgers')
        $pointsIssued    = DB::table('ledger')->where('delta', '>', 0)->sum('delta');
        $pointsRedeemed  = DB::table('ledger')->where('delta', '<', 0)->sum('delta');

        $customersCount  = User::where('is_admin', false)->count();

        // Top 5 customers by sum of positive ledger deltas (points earned from claims)
        $topCustomers = User::where('is_admin', false)
            ->leftJoin('ledger', function ($join) {
                $join->on('ledger.user_id', '=', 'users.id')
                     ->where('ledger.delta', '>', 0);
            })
            ->select('users.id', 'users.name', 'users.email',
                     DB::raw('COALESCE(SUM(ledger.delta), 0) as points_claimed'))
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('points_claimed')
            ->limit(5)
            ->get();

        $pendingRedemptions = Redemption::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalCodes', 'totalClaimed', 'claimRate',
            'pointsIssued', 'pointsRedeemed', 'customersCount',
            'topCustomers', 'pendingRedemptions'
        ));
    }
}
