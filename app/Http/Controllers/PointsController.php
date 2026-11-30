<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PointsController extends Controller
{
    /**
     * Show the logged‑in user's point balance and ledger history.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $balance = $user->balance();
        $entries = $user->ledgerEntries()
                       ->orderByDesc('created_at')
                       ->get(['created_at', 'reason', 'delta']);

        return view('points.index', compact('balance', 'entries'));
    }
}
